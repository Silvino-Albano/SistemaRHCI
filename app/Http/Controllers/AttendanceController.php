<?php

namespace App\Http\Controllers;

use App\Exports\AttendanceMonthlyExport;
use App\Models\AttendanceLog;
use App\Models\Employee;
use App\Models\IdCard;
use App\Models\PublicHoliday;
use App\Services\AttendanceClassifierService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $date = $request->date ?? today()->toDateString();

        $query = AttendanceLog::with('employee')
            ->whereDate('scanned_at', $date);

        // Funsionáriu komún só haree rekordu sira-nia rasik.
        // Xefe/Diretór/Prezidente/Konsellu/Admin haree rekordu hotu-hotu.
        if ($user->isFuncionario()) {
            $query->where('employee_id', $user->employee_id);
        }

        $attendances = $query->orderByDesc('scanned_at')->paginate(20);

        return view('attendance.index', compact('attendances', 'date'));
    }

    /**
     * Check-in/check-out manuál (bainhira seidauk iha scanner físiku).
     * Iha produsaun, rekordu ida-ne'e normalmente kria husi ekipamentu
     * scan_devices liu husi API separadu — método ida-ne'e mak fallback.
     *
     * Uza AttendanceClassifierService hanesan kiosk QR — atu session_label/
     * atrasu/sai-sedu/oras-extra KONSISTENTE, la importa kanal kaptura.
     */
    public function checkIn(Request $request, AttendanceClassifierService $classifier)
    {
        $employee = $request->user()->employee;

        $idCard = IdCard::where('employee_id', $employee->id)
            ->where('status', 'ativu')
            ->first();

        $now = Carbon::now();
        $todayScans = AttendanceLog::where('employee_id', $employee->id)
            ->whereDate('scanned_at', $now->toDateString())
            ->count();

        $result = $classifier->classify($now, $todayScans, forcedScanType: 'tama');

        AttendanceLog::create([
            'employee_id'    => $employee->id,
            'id_card_id'     => $idCard?->id,
            'scan_type'      => 'tama',
            'session_label'  => $result['session_label'],
            'is_late'        => $result['is_late'],
            'is_early_leave' => $result['is_early_leave'],
            'is_overtime'    => $result['is_overtime'],
            'scanned_at'     => $now,
        ]);

        $statusNote = $result['is_late'] ? ' (⚠ atrasadu)' : ($result['is_overtime'] ? ' (oras extra)' : '');

        return back()->with('status', 'Check-in rejistu ho susesu' . $statusNote . '.');
    }

    public function checkOut(Request $request, AttendanceClassifierService $classifier)
    {
        $employee = $request->user()->employee;

        $idCard = IdCard::where('employee_id', $employee->id)
            ->where('status', 'ativu')
            ->first();

        $now = Carbon::now();
        $todayScans = AttendanceLog::where('employee_id', $employee->id)
            ->whereDate('scanned_at', $now->toDateString())
            ->count();

        $result = $classifier->classify($now, $todayScans, forcedScanType: 'sai');

        AttendanceLog::create([
            'employee_id'    => $employee->id,
            'id_card_id'     => $idCard?->id,
            'scan_type'      => 'sai',
            'session_label'  => $result['session_label'],
            'is_late'        => $result['is_late'],
            'is_early_leave' => $result['is_early_leave'],
            'is_overtime'    => $result['is_overtime'],
            'scanned_at'     => $now,
        ]);

        $statusNote = $result['is_early_leave'] ? ' (⚠ sai sedu)' : ($result['is_overtime'] ? ' (oras extra)' : '');

        return back()->with('status', 'Check-out rejistu ho susesu' . $statusNote . '.');
    }

    /**
     * Relatóriu mensál compiladu — mirror padrão DailyActivityController::monthly().
     * Hatudu kalendáriu loron servisu (Seg-Sex) + loron weekend ne'ebé IHA
     * rejistu (oras extra), ho indikador atrasu/sai-sedu/oras servisu total.
     */
    public function monthly(Request $request)
    {
        $user = $request->user();
        $viewerEmployee = $user->employee;

        $month = $request->month ?? now()->format('Y-m');
        [$year, $monthNum] = explode('-', $month);

        $targetEmployeeId = $request->employee_id ?? $viewerEmployee->id;
        $targetEmployee = Employee::findOrFail($targetEmployeeId);

        $this->authorizeViewing($user, $viewerEmployee, $targetEmployee);

        $logs = AttendanceLog::where('employee_id', $targetEmployee->id)
            ->whereYear('scanned_at', $year)
            ->whereMonth('scanned_at', $monthNum)
            ->orderBy('scanned_at')
            ->get()
            ->groupBy(fn ($l) => $l->scanned_at->format('Y-m-d'));

        $calendar = $this->buildAttendanceCalendar($year, $monthNum, $logs);
        $subordinates = $this->subordinateOptions($user, $viewerEmployee);

        $summary = [
            'total_late'           => collect($calendar)->where('is_late', true)->count(),
            'total_early_leave'    => collect($calendar)->where('is_early_leave', true)->count(),
            'total_absent'         => collect($calendar)->filter(fn ($d) => ! $d['is_weekend'] && ! $d['is_holiday'] && ! ($d['is_future'] ?? false) && ! $d['has_entry'])->count(),
            'total_hours'          => round(collect($calendar)->where('is_weekend', false)->sum('hours_worked'), 2),
            'total_overtime_hours' => round(collect($calendar)->where('is_weekend', true)->sum('hours_worked'), 2),
        ];

        return view('attendance.monthly', compact('calendar', 'targetEmployee', 'month', 'subordinates', 'summary'));
    }

    public function exportExcel(Request $request)
    {
        $user = $request->user();
        $viewerEmployee = $user->employee;

        $month = $request->month ?? now()->format('Y-m');
        [$year, $monthNum] = explode('-', $month);
        $targetEmployee = Employee::findOrFail($request->employee_id ?? $viewerEmployee->id);
        $this->authorizeViewing($user, $viewerEmployee, $targetEmployee);

        $query = AttendanceLog::where('employee_id', $targetEmployee->id)
            ->whereYear('scanned_at', $year)
            ->whereMonth('scanned_at', $monthNum)
            ->orderBy('scanned_at');

        $filename = 'prezensa_' . $targetEmployee->employee_code . '_' . $month . '.xlsx';

        return Excel::download(new AttendanceMonthlyExport($query), $filename);
    }

    public function exportPdf(Request $request)
    {
        $user = $request->user();
        $viewerEmployee = $user->employee;

        $month = $request->month ?? now()->format('Y-m');
        [$year, $monthNum] = explode('-', $month);
        $targetEmployee = Employee::with(['department', 'direcao'])->findOrFail($request->employee_id ?? $viewerEmployee->id);
        $this->authorizeViewing($user, $viewerEmployee, $targetEmployee);

        $logs = AttendanceLog::where('employee_id', $targetEmployee->id)
            ->whereYear('scanned_at', $year)
            ->whereMonth('scanned_at', $monthNum)
            ->orderBy('scanned_at')
            ->get()
            ->groupBy(fn ($l) => $l->scanned_at->format('Y-m-d'));

        $calendar = $this->buildAttendanceCalendar($year, $monthNum, $logs);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.attendance-monthly', [
            'calendar'       => $calendar,
            'targetEmployee' => $targetEmployee,
            'month'          => $month,
        ])->setPaper('a4', 'landscape');

        return $pdf->stream('prezensa_' . $targetEmployee->employee_code . '_' . $month . '.pdf');
    }

    /* ============================================================= */
    /* Helper privadu                                                 */
    /* ============================================================= */

    protected function authorizeViewing($user, $viewerEmployee, $targetEmployee): void
    {
        if ($targetEmployee->id === $viewerEmployee->id) {
            return;
        }
        if ($user->isXefeDepartamento() && $targetEmployee->department_id === $viewerEmployee->department_id) {
            return;
        }
        if ($user->isDiretor() && $targetEmployee->direcao_id === $viewerEmployee->direcao_id) {
            return;
        }
        if ($user->isManagement() && ($user->isTopLevel() || $user->isAdmin())) {
            return;
        }

        abort(403, 'Ita la iha permisaun atu haree prezensa funsionáriu ida-ne\'e.');
    }

    protected function subordinateOptions($user, $viewerEmployee)
    {
        if ($user->isXefeDepartamento()) {
            return Employee::where('department_id', $viewerEmployee->department_id)->orderBy('full_name')->get();
        }
        if ($user->isDiretor()) {
            return Employee::where('direcao_id', $viewerEmployee->direcao_id)->orderBy('full_name')->get();
        }
        if ($user->isManagement() && ($user->isTopLevel() || $user->isAdmin())) {
            return Employee::where('status', 'ativu')->orderBy('full_name')->get();
        }

        return collect([$viewerEmployee]);
    }

    /**
     * Jera kalendáriu prezensa fulan ida: loron servisu (Seg-Sex) SEMPRE
     * inklui (marka "falta" se laiha rejistu); loron weekend MESAK inklui
     * se iha rejistu (oras extra) — la konsidera "falta" se weekend mamuk.
     */
    protected function buildAttendanceCalendar(string $year, string $monthNum, $logsByDate): array
    {
        $start = Carbon::createFromDate((int) $year, (int) $monthNum, 1);
        $end = $start->copy()->endOfMonth();
        $workdays = config('attendance.workdays');

        $calendar = [];

        for ($day = $start->copy(); $day->lte($end); $day->addDay()) {
            $key = $day->format('Y-m-d');
            $dayLogs = $logsByDate->get($key, collect())->sortBy('scanned_at')->values();
            $isWeekend = ! in_array($day->dayOfWeekIso, $workdays);
            $holidayName = $isWeekend ? null : PublicHoliday::nameForDate($day);

            if ($isWeekend && $dayLogs->isEmpty()) {
                continue; // salta weekend sein rejistu (la relevante ba relatóriu)
            }

            $calendar[] = [
                'date'          => $day->copy(),
                'is_weekend'    => $isWeekend,
                'is_holiday'    => $holidayName !== null,
                'holiday_name'  => $holidayName,
                'logs'          => $dayLogs,
                'has_entry'     => $dayLogs->isNotEmpty(),
                'is_late'       => $dayLogs->contains(fn ($l) => $l->is_late),
                'is_early_leave'=> $dayLogs->contains(fn ($l) => $l->is_early_leave),
                'hours_worked'  => $this->calculateHoursWorked($dayLogs),
                'is_future'     => $day->isFuture(),
            ];
        }

        return $calendar;
    }

    /** Kombina par tama→sai (sekuensiál) atu kalkula total oras servisu loron ida */
    protected function calculateHoursWorked($dayLogs): float
    {
        $total = 0.0;
        $pendingTama = null;

        foreach ($dayLogs as $log) {
            if ($log->scan_type === 'tama') {
                $pendingTama = $log->scanned_at;
            } elseif ($log->scan_type === 'sai' && $pendingTama) {
                $total += $pendingTama->diffInMinutes($log->scanned_at) / 60;
                $pendingTama = null;
            }
        }

        return round($total, 2);
    }
}
