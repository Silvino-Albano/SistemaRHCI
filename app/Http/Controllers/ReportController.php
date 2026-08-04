<?php

namespace App\Http\Controllers;

use App\Exports\PresencaLisensaExport;
use App\Models\Departamento;
use App\Models\Direcao;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Services\PresenceLeaveReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->month ?? now()->format('Y-m');
        [$year, $monthNum] = explode('-', $month);
        $start = \Carbon\Carbon::createFromDate((int) $year, (int) $monthNum, 1)->startOfMonth();
        $end = $start->copy()->endOfMonth();

        $data = $this->buildExecutiveData($start, $end, (int) $year);
        $data['month'] = $month;

        return view('reports.index', $data);
    }

    /**
     * Kompila hotu-hotu dadus ba Relatóriu Ezekutivu — SEIN saláriu (dadus
     * finanseiru la inklui, tuir pedidu). Uzadu husi index() (pájina web)
     * NO husi exportExcel()/exportPdf() (mesmu dadus, sein duplika lójika).
     */
    protected function buildExecutiveData($start, $end, int $year): array
    {
        // ===== A) REZUMU FUNSIONÁRIU (snapshot atuál) =====
        $overview = [
            'total_ativu'     => Employee::where('status', 'ativu')->count(),
            'total_lisensa'   => Employee::where('status', 'lisensa')->count(),
            'total_folga'     => Employee::where('status', 'folga')->count(),
            'total_inativu'   => Employee::where('status', 'inativu')->count(),
            'total_terminadu' => Employee::where('status', 'terminadu')->count(),
        ];

        $byEmploymentType = Employee::where('status', 'ativu')
            ->selectRaw('employment_type, count(*) as total')
            ->groupBy('employment_type')->pluck('total', 'employment_type');

        $byGender = Employee::where('status', 'ativu')
            ->selectRaw('gender, count(*) as total')
            ->groupBy('gender')->pluck('total', 'gender');

        $byDirecao = Employee::where('status', 'ativu')
            ->selectRaw('direcao_id, count(*) as total')
            ->whereNotNull('direcao_id')
            ->groupBy('direcao_id')->with('direcao')->get();

        $byGrade = Employee::where('status', 'ativu')
            ->whereNotNull('grade_code')
            ->selectRaw('grade_code, count(*) as total')
            ->groupBy('grade_code')->orderBy('grade_code')->get();

        // ===== B) LISENSA (períodu selecionadu) =====
        $leaveBase = LeaveRequest::whereBetween('submitted_at', [$start, $end]);
        $leaveStats = [
            'total_submetidu' => (clone $leaveBase)->count(),
            'total_aprovadu'  => (clone $leaveBase)->where('status', 'aprovadu')->count(),
            'total_rejeitadu' => (clone $leaveBase)->where('status', 'rejeitadu')->count(),
            'total_pendente'  => (clone $leaveBase)->whereIn('status', ['pendente_diretor', 'pendente_prezidente', 'pendente_drh'])->count(),
        ];
        $byLeaveType = LeaveRequest::whereBetween('leave_requests.submitted_at', [$start, $end])
            ->join('leave_types', 'leave_types.id', '=', 'leave_requests.leave_type_id')
            ->selectRaw('leave_types.name as name, count(*) as total')
            ->groupBy('leave_types.name')->orderByDesc('total')->get();

        // ===== C) PREZENSA (períodu) — proteje se tabela/kolona seidauk instaladu =====
        $attendanceStats = ['total_scan' => 0, 'total_atrasadu' => 0, 'total_sai_sedu' => 0, 'total_oras_extra' => 0];
        if (Schema::hasTable('attendance_logs') && Schema::hasColumn('attendance_logs', 'is_late')) {
            $attBase = DB::table('attendance_logs')->whereBetween('scanned_at', [$start, $end]);
            $attendanceStats = [
                'total_scan'       => (clone $attBase)->count(),
                'total_atrasadu'   => (clone $attBase)->where('is_late', true)->count(),
                'total_sai_sedu'   => (clone $attBase)->where('is_early_leave', true)->count(),
                'total_oras_extra' => (clone $attBase)->where('is_overtime', true)->count(),
            ];
        }

        // ===== D) ATIVIDADE DIÁRIA (períodu) =====
        $activityRate = app(\App\Services\ActivityStatsService::class)->orgWideCompletionForMonth($start->copy());

        // ===== E) PROSESU DISIPLINÁR (períodu) — proteje se módulu seidauk instaladu =====
        $discStats = ['total_kazu' => 0, 'total_decidida' => 0, 'total_arquivada' => 0, 'total_aberta' => 0];
        $bySanction = collect();
        if (Schema::hasTable('disciplinary_cases')) {
            $discBase = DB::table('disciplinary_cases')->whereBetween('created_at', [$start, $end]);
            $discStats = [
                'total_kazu'      => (clone $discBase)->count(),
                'total_decidida'  => (clone $discBase)->where('status', 'decidida')->count(),
                'total_arquivada' => (clone $discBase)->where('status', 'arquivada')->count(),
                'total_aberta'    => (clone $discBase)->whereIn('status', ['aberta', 'em_investigacao', 'defesa_apresentada', 'parecer_drh'])->count(),
            ];
            $bySanction = DB::table('disciplinary_cases')
                ->whereBetween('created_at', [$start, $end])
                ->whereNotNull('final_sanction')
                ->selectRaw('final_sanction, count(*) as total')
                ->groupBy('final_sanction')->get();
        }

        // ===== F) KRESIMENTU ORGANIZASAUN (tinan selecionadu) =====
        $hiredThisYear = Employee::whereYear('hired_at', $year)->count();
        $terminatedThisYear = Employee::where('status', 'terminadu')
            ->whereYear('updated_at', $year)->count();

        return compact(
            'overview', 'byEmploymentType', 'byGender', 'byDirecao', 'byGrade',
            'leaveStats', 'byLeaveType', 'attendanceStats', 'activityRate',
            'discStats', 'bySanction', 'hiredThisYear', 'terminatedThisYear', 'year'
        );
    }

    public function exportExcel(Request $request)
    {
        $month = $request->month ?? now()->format('Y-m');
        [$year, $monthNum] = explode('-', $month);
        $start = \Carbon\Carbon::createFromDate((int) $year, (int) $monthNum, 1)->startOfMonth();
        $end = $start->copy()->endOfMonth();

        $data = $this->buildExecutiveData($start, $end, (int) $year);

        return Excel::download(new \App\Exports\ExecutiveReportExport($data, $month), 'relatoriu_ezekutivu_' . $month . '.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $month = $request->month ?? now()->format('Y-m');
        [$year, $monthNum] = explode('-', $month);
        $start = \Carbon\Carbon::createFromDate((int) $year, (int) $monthNum, 1)->startOfMonth();
        $end = $start->copy()->endOfMonth();

        $data = $this->buildExecutiveData($start, $end, (int) $year);
        $data['month'] = $month;

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.relatorio-executivo', $data)
            ->setPaper('a4', 'portrait');

        return $pdf->stream('relatoriu_ezekutivu_' . $month . '.pdf');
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
