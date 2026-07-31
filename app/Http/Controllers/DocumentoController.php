<?php

namespace App\Http\Controllers;

use App\Models\Documento;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DocumentoController extends Controller
{
    protected function canManage(Employee $employee): bool
    {
        $user = auth()->user();

        return $employee->id === $user->employee_id || $user->isManagement() || $user->isFuncionarioExperiente();
    }

    public function upload(Request $request, Employee $employee)
    {
        abort_unless($this->canManage($employee), 403);

        $validated = $request->validate([
            'document_type' => 'required|in:bi,eleitoral,passaporte,certificado_habilitacao',
            'file'          => 'required|file|mimes:pdf|max:10240', // 10MB
        ]);

        $file = $validated['file'] = $request->file('file');
        $base64 = base64_encode(file_get_contents($file->getRealPath()));

        DB::statement("
            INSERT INTO documentos (employee_id, document_type, file_name, mime_type, file_data, uploaded_at, uploaded_by)
            VALUES (?, ?, ?, ?, decode(?, 'base64'), now(), ?)
            ON CONFLICT (employee_id, document_type) DO UPDATE
            SET file_name = EXCLUDED.file_name, mime_type = EXCLUDED.mime_type,
                file_data = EXCLUDED.file_data, uploaded_at = now(), uploaded_by = EXCLUDED.uploaded_by
        ", [
            $employee->id,
            $request->document_type,
            $file->getClientOriginalName(),
            $file->getMimeType() ?: 'application/pdf',
            $base64,
            auth()->user()->employee_id,
        ]);

        return redirect(route('employees.show', $employee) . '?tab=documentos')->with('status', Documento::typeLabel($request->document_type) . ' upload ho susesu.');
    }

    /** Hatudu PDF diretu iha browser (inline — la download automátiku) */
    public function view(Employee $employee, string $type)
    {
        abort_unless($this->canManage($employee), 403);

        $row = DB::selectOne(
            "SELECT encode(file_data, 'base64') AS data, mime_type, file_name
             FROM documentos WHERE employee_id = ? AND document_type = ?",
            [$employee->id, $type]
        );

        abort_unless($row, 404, 'Dokumentu seidauk upload.');

        $binary = base64_decode($row->data);

        return response($binary, 200)
            ->header('Content-Type', $row->mime_type)
            ->header('Content-Disposition', 'inline; filename="' . $row->file_name . '"');
    }

    public function destroy(Employee $employee, string $type)
    {
        abort_unless($this->canManage($employee), 403);

        DB::table('documentos')->where('employee_id', $employee->id)->where('document_type', $type)->delete();

        return redirect(route('employees.show', $employee) . '?tab=documentos')->with('status', Documento::typeLabel($type) . ' hasai ona.');
    }
}
