<?php

namespace App\Http\Controllers;

use App\Models\Direcao;
use App\Models\InstitutionalReport;
use App\Services\ApprovalStampService;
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
     * Submete relatóriu — SUPORTA 2 modu:
     *  1. "content" (RECOMENDADU) — Diretor copy-paste testu husi Word,
     *     PDF jera diretu DomPDF, SEIN LibreOffice/FPDI nunka (100% fiável).
     *  2. "file" (legado) — upload file Word/Excel/PDF (presiza LibreOffice
     *     ba convert, ne'ebé bele iha problema tuir sistema operativu).
     */
    public function store(Request $request, string $type)
    {
        abort_unless(in_array($type, $this->validTypes), 404);

        $user = $request->user();
        abort_if($user->isFuncionario(), 403, 'Ita la iha permisaun atu submete relatóriu.');

        $mode = $request->input('submit_mode', 'content');

        $rules = [
            'direcao_id'  => 'required|exists:direcoes,id',
            'year'        => 'required|integer|min:2000|max:2100',
            'title'       => 'nullable|string|max:200',
            'description' => 'nullable|string|max:2000',
        ];
        if ($type === 'mensal') {
            $rules['month'] = 'required|integer|min:1|max:12';
        }
        if ($type === 'trimestral') {
            $rules['quarter'] = 'required|integer|min:1|max:4';
        }

        if ($mode === 'file') {
            $rules['file'] = 'required|file|mimes:pdf,doc,docx,xls,xlsx|max:15360';
        } else {
            $rules['content'] = 'required|string|min:10';
        }

        $validated = $request->validate($rules);

        $data = [
            'direcao_id'   => $validated['direcao_id'],
            'submitted_by' => $user->employee_id,
            'report_type'  => $type,
            'year'         => $validated['year'],
            'month'        => $validated['month'] ?? null,
            'quarter'      => $validated['quarter'] ?? null,
            'title'        => $validated['title'] ?? null,
            'description'  => $validated['description'] ?? null,
            'status'       => 'pendente',
            'submitted_at' => now(),
        ];

        if ($mode === 'file') {
            $file = $request->file('file');
            $data['file_name'] = $file->getClientOriginalName();
            $data['file_mime'] = $file->getClientMimeType();
            $data['file_size'] = $file->getSize();
            $data['file_data'] = '';
            $binary = file_get_contents($file->getRealPath());
        } else {
            $data['content'] = $this->sanitizeHtml($validated['content']);
        }

        $report = InstitutionalReport::create($data);

        if ($mode === 'file') {
            $this->writeBinaryColumn('institutional_reports', $report->id, 'file_data', $binary);
        }

        return back()->with('status', 'Relatóriu submete ho susesu — hein aprovasaun Diretor Ezekutivu.');
    }

    public function approve(Request $request, InstitutionalReport $report, DocumentConversionService $converter, ApprovalStampService $stamper)
    {
        $approver = $request->user()->employee;
        abort_unless($request->user()->hasRole('diretor_executivo', 'admin'), 403);

        $updates = [
            'status'         => 'aprovadu',
            'reviewed_by'    => $request->user()->employee_id,
            'reviewed_at'    => now(),
            'review_comment' => $request->comment,
        ];

        $msg = 'Relatóriu aprovadu ona.';

        // Relatóriu CONTENT-BASED — PDF jera on-the-fly bainhira download,
        // reflete automátiku asinatura DE (la presiza convert/stamp file).
        if ($report->isContentBased()) {
            $report->update($updates);

            return back()->with('status', $msg . ' ✍️ Asinatura Diretor Ezekutivu sei aparese automátiku iha PDF.');
        }

        // Relatóriu FILE-BASED (legado) — tenta convert+stamp (bele falha
        // se LibreOffice/FPDI la disponivel, sein impede aprovasaun)
        $binary = $this->readBinary($report->id);
        $converted = false;

        if ($report->file_mime !== 'application/pdf') {
            $extension = pathinfo($report->file_name, PATHINFO_EXTENSION);
            $pdfBinary = $converter->convertToPdf($binary, $extension);

            if ($pdfBinary) {
                $binary = $pdfBinary;
                $updates['original_file_name'] = $report->file_name;
                $updates['original_file_mime'] = $report->file_mime;
                $updates['file_name']          = pathinfo($report->file_name, PATHINFO_FILENAME) . '.pdf';
                $updates['file_mime']          = 'application/pdf';
                $updates['converted_to_pdf']   = true;
                $converted = true;
            }
        }

        $stamped = false;
        $currentMime = $updates['file_mime'] ?? $report->file_mime;
        if ($currentMime === 'application/pdf' && $report->submittedBy && $approver) {
            $stampedBinary = $stamper->appendApprovalStamp($binary, $report->submittedBy, $approver, $report->direcao->name ?? '—');
            if ($stampedBinary !== $binary) {
                $binary = $stampedBinary;
                $stamped = true;
            }
        }

        $updates['file_size'] = strlen($binary);
        $report->update($updates);
        $this->writeBinaryColumn('institutional_reports', $report->id, 'file_data', $binary);

        if ($converted) {
            $msg .= ' 📄 Konvertidu automátiku ba PDF.';
        }
        if ($stamped) {
            $msg .= ' ✍️ Asinatura Diretor Ezekutivu anexa.';
        } elseif (! $converted && $report->file_mime !== 'application/pdf') {
            $msg .= ' ⚠️ La konsege convert/stamp automátiku (verifika LibreOffice/FPDI) — file hela iha formatu orijinál.';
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

    /** Download — content-based jera PDF ON-THE-FLY; file-based serve binário rai */
    public function download(InstitutionalReport $report)
    {
        if ($report->isContentBased()) {
            $months = [1=>'Janeiru',2=>'Fevereiru',3=>'Marsu',4=>'Abríl',5=>'Maiu',6=>'Junhu',
                       7=>'Jullu',8=>'Agustu',9=>'Setembru',10=>'Outubru',11=>'Novembru',12=>'Dezembru'];

            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.institutional-report-content', [
                'report'           => $report->load(['submittedBy', 'reviewedBy', 'direcao']),
                'sanitizedContent' => $report->content,
                'monthName'        => $months[$report->submitted_at->month],
            ])->setPaper('a4', 'portrait');

            return $pdf->stream(($report->file_name ?: 'relatoriu_' . $report->id) . '.pdf');
        }

        $binary = $this->readBinary($report->id);

        return Response::make($binary, 200, [
            'Content-Type'        => $report->file_mime,
            'Content-Disposition' => 'inline; filename="' . $report->file_name . '"',
            'Content-Length'      => strlen($binary),
        ]);
    }

    /** Sanitiza HTML pasteadu (hasai script/onXXX/iframe — proteje XSS) */
    protected function sanitizeHtml(string $html): string
    {
        $html = preg_replace('/<script\b[^>]*>.*?<\/script>/is', '', $html);
        $html = preg_replace('/<style\b[^>]*>.*?<\/style>/is', '', $html);
        $html = preg_replace('/<iframe\b[^>]*>.*?<\/iframe>/is', '', $html);
        $html = preg_replace('/\son\w+\s*=\s*(["\']).*?\1/is', '', $html);
        $html = preg_replace('/javascript:/i', '', $html);

        return $html;
    }

    protected function writeBinaryColumn(string $table, int $id, string $column, string $binary): void
    {
        $pdo = DB::connection()->getPdo();
        $stmt = $pdo->prepare("UPDATE {$table} SET {$column} = :data WHERE id = :id");
        $stmt->bindParam(':data', $binary, PDO::PARAM_LOB);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
    }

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
