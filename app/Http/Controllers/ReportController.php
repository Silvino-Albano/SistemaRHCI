<?php

namespace App\Http\Controllers;

use App\Exports\PresencaLisensaExport;
use App\Models\Departamento;
use App\Models\Direcao;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Services\PresenceLeaveReportService;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index()
    {
        $summary = [
            'total_employees'   => Employee::where('status', 'ativu')->count(),
            'total_salary'      => Employee::where('status', 'ativu')->sum('monthly_salary'),
            'pending_leaves'    => LeaveRequest::whereIn('status', ['pendente_diretor', 'pendente_prezidente'])->count(),
            'approved_leaves'   => LeaveRequest::where('status', 'aprovadu')->count(),
        ];

        $byDirecao = Employee::selectRaw('direcao_id, count(*) as total')
            ->whereNotNull('direcao_id')
            ->groupBy('direcao_id')
            ->with('direcao')
            ->get();

        return view('reports.index', compact('summary', 'byDirecao'));
    }

    /**
     * Scope funsionáriu tuir role user login nian — xefe/diretor mesak
     * haree ekipa sira-nian, top-level haree hotu-hotu.
     */
    protected function scopedEmployees(Request $request)
    {
        $user = $request->user();
        $employee = $user->employee;

        $query = Employee::where('status', 'ativu')->with(['department', 'direcao']);

        if ($user->isXefeDepartamento()) {
            $query->where('department_id', $employee->headedDepartmentId());
        } elseif ($user->isDiretor()) {
            $query->where('direcao_id', $employee->headedDirecaoId());
        }
        // presidente/conselheiro/fiskal_unico/diretor_rh/diretor_executivo/admin/funcionario_experiente → hotu-hotu

        // Filtru adisionál (dropdown, se top-level hili departamentu espesífiku)
        $query->when($request->filled('department_id'), fn ($q) => $q->where('department_id', $request->department_id));
        $query->when($request->filled('direcao_id'), fn ($q) => $q->where('direcao_id', $request->direcao_id));

        return $query->orderBy('full_name')->get();
    }

    public function presencaLisensa(Request $request)
    {
        $month = $request->month ?? now()->format('Y-m');
        $employees = $this->scopedEmployees($request);

        $report = app(PresenceLeaveReportService::class)->monthlyReport($employees, $month);

        $departamentos = Departamento::orderBy('name')->get();
        $direcoes = Direcao::orderBy('name')->get();

        return view('reports.presenca-lisensa', compact('report', 'month', 'departamentos', 'direcoes'));
    }

    public function presencaLisensaExportExcel(Request $request)
    {
        $month = $request->month ?? now()->format('Y-m');
        $employees = $this->scopedEmployees($request);
        $report = app(PresenceLeaveReportService::class)->monthlyReport($employees, $month);

        return Excel::download(new PresencaLisensaExport($report, $month), 'prezensa_lisensa_' . $month . '.xlsx');
    }

    public function presencaLisensaExportPdf(Request $request)
    {
        $month = $request->month ?? now()->format('Y-m');
        $employees = $this->scopedEmployees($request);
        $report = app(PresenceLeaveReportService::class)->monthlyReport($employees, $month);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.presenca-lisensa-mensal', compact('report', 'month'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream('prezensa_lisensa_' . $month . '.pdf');
    }
}
