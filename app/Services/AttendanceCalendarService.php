<?php

namespace App\Services;

use App\Models\AttendanceLog;
use App\Models\PublicHoliday;
use Carbon\Carbon;

/**
 * Fatin ÚNIKU atu jera "kalendáriu prezensa" fulan ida ba funsionáriu ida.
 * Uzadu husi AttendanceController::monthly() (relatóriu standalone) NO
 * EmployeeController::tabContent() (tab "Prezensa" iha perfil funsionáriu).
 */
class AttendanceCalendarService
{
    public function build(int $employeeId, string $year, string $monthNum): array
    {
        $start = Carbon::createFromDate((int) $year, (int) $monthNum, 1);
        $end = $start->copy()->endOfMonth();
        $workdays = config('attendance.workdays', [1, 2, 3, 4, 5]);

        $logsByDate = AttendanceLog::where('employee_id', $employeeId)
            ->whereBetween('scanned_at', [$start->copy()->startOfDay(), $end->copy()->endOfDay()])
            ->orderBy('scanned_at')
            ->get()
            ->groupBy(fn ($l) => $l->scanned_at->format('Y-m-d'));

        $calendar = [];

        for ($day = $start->copy(); $day->lte($end); $day->addDay()) {
            $key = $day->format('Y-m-d');
            $dayLogs = $logsByDate->get($key, collect())->sortBy('scanned_at')->values();
            $isWeekend = ! in_array($day->dayOfWeekIso, $workdays);
            $holidayName = $isWeekend ? null : PublicHoliday::nameForDate($day);

            if ($isWeekend && $dayLogs->isEmpty()) {
                continue; // salta weekend sein rejistu
            }

            $calendar[] = [
                'date'           => $day->copy(),
                'is_weekend'     => $isWeekend,
                'is_holiday'     => $holidayName !== null,
                'holiday_name'   => $holidayName,
                'logs'           => $dayLogs,
                'has_entry'      => $dayLogs->isNotEmpty(),
                'is_late'        => $dayLogs->contains(fn ($l) => $l->is_late),
                'is_early_leave' => $dayLogs->contains(fn ($l) => $l->is_early_leave),
                'hours_worked'   => $this->calculateHoursWorked($dayLogs),
                'is_future'      => $day->isFuture(),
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

    /** Rating jerál (presença %) ba X fulan ikus liu — ba gráfiku tendénsia individuál */
    public function monthlyRateTrend(int $employeeId, int $monthsBack = 6): array
    {
        $results = [];

        for ($i = $monthsBack - 1; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $calendar = $this->build($employeeId, (string) $month->year, (string) $month->month);

            $workdays = collect($calendar)->filter(fn ($d) => ! $d['is_weekend'] && ! $d['is_holiday'] && ! $d['is_future'])->count();
            $present = collect($calendar)->filter(fn ($d) => ! $d['is_weekend'] && $d['has_entry'])->count();

            $results[] = [
                'label' => $month->translatedFormat('M Y'),
                'rate'  => $workdays > 0 ? round(($present / $workdays) * 100) : 0,
            ];
        }

        return $results;
    }
}
