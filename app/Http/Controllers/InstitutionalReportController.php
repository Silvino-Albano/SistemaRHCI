<?php

namespace App\Http\Controllers;

use App\Models\Direcao;
use App\Models\InstitutionalReport;
use App\Services\DocumentConversionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use PDO;

class InstitutionalReportController extends Controller
{
    protected array $validTypes = ['mensal', 'trimestral', 'anual'];

    public function hub()
    {
        $counts = [];
        foreach ($this->validTypes as $type) {
            $counts[$type] = [
                'total'    => InstitutionalReport::where('report_type', $type)->count(),
                'pendente' => InstitutionalReport::where('report_type', $type)->where('status', 'pendente')->count(),
            ];
        }

        return view('institutional-reports.hub', compact('counts'));
    }

    public function folder(Request $request, string $type)
    {
        abort_unless(in_array($type, $this->validTypes), 404);

        $query = InstitutionalReport::with(['direcao', 'submittedBy', 'reviewedBy'])
            ->where('report_type', $type);

        if ($request->direcao_id) {
            $query->where('direcao_id', $request->direcao_id);
        }
        if ($request->year) {
            $query->where('year', $request->year);
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }

        $reports = $query->orderByDesc('year')->orderByDesc('month')->orderByDesc('quarter')->orderByDesc('submitted_at')->get();

        $direcoes = Direcao::orderBy('name')->get();
        $years = InstitutionalReport::where('report_type', $type)->selectRaw('DISTINCT year')->orderByDesc('year')->pluck('year');

        return view('institutional-reports.folder', [
            'type'       => $type,
            'reports'    => $reports,
            'direcoes'   => $direcoes,
            'years'      => $years,
            'canApprove' => $request->user()->hasRole('diretor_executivo', 'admin'),
        ]);
    }

    /**
     * ⚠️ FIX KRITÍKU: kria rejistu UNA (sein `file_data`), depois insere
     * binário liu PDO::PARAM_LOB EXPLISITU (método `writeBinaryColumn()`)
     * — evita PHP/PDO "mangle" byte binário (kauza real file korrupidu
     * bainhira loke iha Word/Excel).
     */
    public function store(Request $request, string $type)
    {
        abort_unless(in_array($type, $this->validTypes), 404);

        $user = $request->user();
        abort_if($user->isFuncionario(), 403, 'Ita la iha permisaun atu submete relatóriu.');

        $rules = [
            'direcao_id'  => 'required|exists:direcoes,id',
            'year'        => 'required|integer|min:2000|max:2100',
            'title'       => 'nullable|string|max:200',
            'description' => 'nullable|string|max:2000',
            'file'        => 'required|file|mimes:pdf,doc,docx,xls,xlsx|max:15360',
        ];
        if ($type === 'mensal') {
            $rules['month'] = 'required|integer|min:1|max:12';
        }
        if ($type === 'trimestral') {
            $rules['quarter'] = 'required|integer|min:1|max:4';
        }

        $validated = $request->validate($rules);
        $file = $request->file('file');
        $binary = file_get_contents($file->getRealPath());

        $report = InstitutionalReport::create([
            'direcao_id'   => $validated['direcao_id'],
            'submitted_by' => $user->employee_id,
            'report_type'  => $type,
            'year'         => $validated['year'],
            'month'        => $validated['month'] ?? null,
            'quarter'      => $validated['quarter'] ?? null,
            'title'        => $validated['title'] ?? null,
            'description'  => $validated['description'] ?? null,
            'file_name'    => $file->getClientOriginalName(),
            'file_mime'    => $file->getClientMimeType(),
            'file_size'    => $file->getSize(),
            'file_data'    => '', // placeholder — insere loos okos liu LOB binding
            'status'       => 'pendente',
            'submitted_at' => now(),
        ]);

        $this->writeBinaryColumn('institutional_reports', $report->id, 'file_data', $binary);

        return back()->with('status', 'Relatóriu submete ho susesu — hein aprovasaun Diretor Ezekutivu.');
    }

    public function approve(Request $request, InstitutionalReport $report, DocumentConversionService $converter)
    {
        abort_unless($request->user()->hasRole('diretor_executivo', 'admin'), 403);

        $updates = [
            'status'         => 'aprovadu',
            'reviewed_by'    => $request->user()->employee_id,
            'reviewed_at'    => now(),
            'review_comment' => $request->comment,
        ];

        $converted = false;
        $pdfBinary = null;

        if ($report->file_mime !== 'application/pdf') {
            $binary = $this->readBinary($report->id);
            $extension = pathinfo($report->file_name, PATHINFO_EXTENSION);
            $pdfBinary = $converter->convertToPdf($binary, $extension);

            if ($pdfBinary) {
                $updates['original_file_name'] = $report->file_name;
                $updates['original_file_mime'] = $report->file_mime;
                $updates['file_name']          = pathinfo($report->file_name, PATHINFO_FILENAME) . '.pdf';
                $updates['file_mime']          = 'application/pdf';
                $updates['file_size']          = strlen($pdfBinary);
                $updates['converted_to_pdf']   = true;
                $converted = true;
            }
        }

        $report->update($updates);

        // ⚠️ Se convertidu, atualiza file_data liu LOB binding (la'ós Eloquent normál)
        if ($converted && $pdfBinary) {
            $this->writeBinaryColumn('institutional_reports', $report->id, 'file_data', $pdfBinary);
        }

        $msg = 'Relatóriu aprovadu ona — asinatura Diretor Ezekutivu rejistadu.';
        if ($converted) {
            $msg .= ' 📄 Dokumentu konvertidu automátiku ba PDF.';
        }

        return back()->with('status', $msg);
    }

    public function reject(Request $request, InstitutionalReport $report)
    {
        abort_unless($request->user()->hasRole('diretor_executivo', 'admin'), 403);

        $validated = $request->validate(['comment' => 'required|string|max:1000']);

        $report->update([
            'status'         => 'rejeitadu',
            'reviewed_by'    => $request->user()->employee_id,
            'reviewed_at'    => now(),
            'review_comment' => $validated['comment'],
        ]);

        return back()->with('status', 'Relatóriu rejeitadu — motivu haruka fila-fali ba diresaun.');
    }

    public function download(InstitutionalReport $report)
    {
        $binary = $this->readBinary($report->id);

        return Response::make($binary, 200, [
            'Content-Type'        => $report->file_mime,
            'Content-Disposition' => 'inline; filename="' . $report->file_name . '"',
            'Content-Length'      => strlen($binary),
        ]);
    }

    /**
     * ⚠️ ESKREVE binário SEGURU — uza PDO::PARAM_LOB explisitu, evita
     * Eloquent/query builder "mangle" byte binário (kauza real problema).
     */
    protected function writeBinaryColumn(string $table, int $id, string $column, string $binary): void
    {
        $pdo = DB::connection()->getPdo();
        $stmt = $pdo->prepare("UPDATE {$table} SET {$column} = :data WHERE id = :id");
        $stmt->bindParam(':data', $binary, PDO::PARAM_LOB);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
    }

    /** Le binário fila-fali husi database — trata hotu-hotu formatu retornu PDO possível */
    protected function readBinary(int $reportId): string
    {
        $data = DB::table('institutional_reports')->where('id', $reportId)->value('file_data');

        if ($data === null) {
            return '';
        }
        if (is_resource($data)) {
            return stream_get_contents($data);
        }
        if (is_string($data) && str_starts_with($data, '\x')) {
            return hex2bin(substr($data, 2)) ?: $data;
        }

        return $data;
    }

    public function destroy(Request $request, InstitutionalReport $report)
    {
        $user = $request->user();
        abort_unless(
            $user->hasRole('admin') || ($report->submitted_by === $user->employee_id && $report->status === 'pendente'),
            403,
            'Mesak relatóriu "Hein Aprovasaun" bele hasai, husi ema ne\'ebé submete rasik ka Admin.'
        );

        $report->delete();

        return back()->with('status', 'Relatóriu hasai ona.');
    }
}
