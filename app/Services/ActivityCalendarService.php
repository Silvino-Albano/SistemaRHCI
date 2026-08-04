<?php

namespace App\Services;

use App\Models\DailyActivity;
use App\Models\PublicHoliday;
use Carbon\Carbon;

/**
 * Fatin ÚNIKU atu jera "kalendáriu servisu" (loron servisu Seg-Sex ba fulan
 * ida, ho indikador loron ne'ebé LAIHA rejistu atividade). Uzadu husi
 * DailyActivityController::monthly()/exportPdf() NO husi
 * EmployeeController::tabContent() (tab "Atividade Diária" iha perfil
 * funsionáriu) — atu lójika kalendáriu KONSISTENTE iha fatin hotu-hotu.
 */
class ActivityCalendarService
{
    public function build(int $employeeId, string $year, string $monthNum): array
    {
        $activitiesByDate = DailyActivity::where('employee_id', $employeeId)
            ->whereYear('activity_date', $year)
            ->whereMonth('activity_date', $monthNum)
            ->orderBy('activity_date')
            ->orderBy('start_time')
            ->get()
            ->groupBy(fn ($a) => $a->activity_date->format('Y-m-d'));

        $start = Carbon::createFromDate((int) $year, (int) $monthNum, 1);
        $end = $start->copy()->endOfMonth();
        $workdays = config('daily_activity.workdays');

        $calendar = [];
        for ($day = $start->copy(); $day->lte($end); $day->addDay()) {
            if (! in_array($day->dayOfWeekIso, $workdays)) {
                continue; // salta sábadu/domingu
            }

            $key = $day->format('Y-m-d');
            $holidayName = PublicHoliday::nameForDate($day);

            $calendar[] = [
                'date'         => $day->copy(),
                'activities'   => $activitiesByDate->get($key, collect()),
                'has_entry'    => $activitiesByDate->has($key),
                'is_future'    => $day->isFuture(),
                'holiday_name' => $holidayName,
                'is_holiday'   => $holidayName !== null,
            ];
        }

        return $calendar;
    }
}
