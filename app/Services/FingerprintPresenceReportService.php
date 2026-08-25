<?php

namespace App\Services;

use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Relatóriu prezensa bazeia DEIT iha `fingerprint_raw_records` (dadus
 * import Excel) — AUTOSUFICIENTE, sein depende `attendance_logs` (módulu
 * Prezensa kiosk/manuál, seidauk kompletu — evita entrelaçamentu).
 */
class FingerprintPresenceReportService
{
    /**
     * Rezumu mensál kada funsionáriu (mesak funsionáriu ho `fingerprint_id`
     * hatama, tanba sira deit mak "rastreável" liu import fingerprint).
     */
    public function monthlyReport(string $year, string $monthNum, ?int $departmentId = null, ?int $direcaoId = null): array
    {
        $start = Carbon::createFromDate((int) $year, (int) $monthNum, 1)->startOfMonth();
        $end = $start->copy()->endOfMonth();
        $workdays = $this->countWorkdays($start, $end);

        $query = Employee::whereNotNull('fingerprint_id')->where('status', 'ativu');
        if ($departmentId) {
            $query->where('department_id', $departmentId);
        }
        if ($direcaoId) {
            $query->where('direcao_id', $direcaoId);
        }
        $employees = $query->orderBy('full_name')->get();

        $report = [];

        foreach ($employees as $employee) {
            $rows = DB::table('fingerprint_raw_records')
                ->where('employee_id', $employee->id)
                ->whereBetween('record_date', [$start->toDateString(), $end->toDateString()])
                ->get();

            $daysWithData = $rows->pluck('record_date')->unique()->count();
            $presentDates = $rows->where('is_absent', false)->pluck('record_date')->unique();
            $absentDates = $rows->where('is_absent', true)->pluck('record_date')->unique()->diff($presentDates);
            $lateDates = $rows->where('is_late', true)->pluck('record_date')->unique();
            $earlyDates = $rows->where('is_early_leave', true)->pluck('record_date')->unique();

            $report[] = [
                'employee'      => $employee,
                'workdays'      => $workdays,
                'days_with_data'=> $daysWithData,
                'present_days'  => $presentDates->count(),
                'absent_days'   => $absentDates->count(),
                'late_days'     => $lateDates->count(),
                'early_days'    => $earlyDates->count(),
            ];
        }

        return $report;
    }

    /** Lista diáriu kompletu ba 1 funsionáriu (ba pájina detallu/export) */
    public function dailyDetail(int $employeeId, string $year, string $monthNum): array
    {
        $start = Carbon::createFromDate((int) $year, (int) $monthNum, 1)->startOfMonth();
        $end = $start->copy()->endOfMonth();

        $rows = DB::table('fingerprint_raw_records')
            ->where('employee_id', $employeeId)
            ->whereBetween('record_date', [$start->toDateString(), $end->toDateString()])
            ->orderBy('record_date')
            ->orderBy('timetable')
            ->get()
            ->groupBy(fn ($r) => $r->record_date);

        $calendar = [];
        $workdaysConfig = config('attendance.workdays', [1, 2, 3, 4, 5]);

        for ($day = $start->copy(); $day->lte($end); $day->addDay()) {
            $key = $day->format('Y-m-d');
            $isWeekend = ! in_array($day->dayOfWeekIso, $workdaysConfig);
            $dayRows = $rows->get($key, collect());

            $calendar[] = [
                'date'       => $day->copy(),
                'is_weekend' => $isWeekend,
                'rows'       => $dayRows,
                'has_data'   => $dayRows->isNotEmpty(),
                'is_absent'  => $dayRows->isNotEmpty() && $dayRows->every(fn ($r) => $r->is_absent),
                'is_late'    => $dayRows->contains(fn ($r) => $r->is_late),
                'is_early'   => $dayRows->contains(fn ($r) => $r->is_early_leave),
                'is_future'  => $day->isFuture(),
            ];
        }

        return $calendar;
    }

    protected function countWorkdays(Carbon $start, Carbon $end): int
    {
        $workdaysConfig = config('attendance.workdays', [1, 2, 3, 4, 5]);
        $count = 0;

        for ($day = $start->copy(); $day->lte($end); $day->addDay()) {
            if (in_array($day->dayOfWeekIso, $workdaysConfig)) {
                $count++;
            }
        }

        return $count;
    }
}
