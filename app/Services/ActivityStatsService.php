<?php

namespace App\Services;

use App\Models\DailyActivity;
use App\Models\Employee;
use App\Models\PublicHoliday;
use Carbon\Carbon;

/**
 * Kalkula "rating" atividade diária — porsentu loron servisu ne'ebé
 * funsionáriu rejista atividade, kada fulan.
 */
class ActivityStatsService
{
    /** Rating funsionáriu ida-ida, X fulan ikus liu (default 6) */
    public function monthlyCompletionForEmployee(Employee $employee, int $monthsBack = 6): array
    {
        $results = [];

        for ($i = $monthsBack - 1; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $results[] = $this->completionForMonth($employee->id, $month);
        }

        return $results;
    }

    /** Rating jerál organizasaun tomak (média hotu-hotu funsionáriu ativu), X fulan ikus liu */
    public function monthlyCompletionOrgWide(int $monthsBack = 6): array
    {
        $employeeIds = Employee::where('status', 'ativu')->pluck('id');
        $results = [];

        for ($i = $monthsBack - 1; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $rates = $employeeIds->map(fn ($id) => $this->completionForMonth($id, $month)['rate']);

            $results[] = [
                'label' => $month->translatedFormat('M Y'),
                'rate'  => $rates->count() ? round($rates->avg()) : 0,
            ];
        }

        return $results;
    }

    /** Rating jerál organizasaun tomak ba 1 fulan espesífiku (arbitráriu, la'ós relativu ba "ohin") */
    public function orgWideCompletionForMonth(Carbon $month): array
    {
        $employeeIds = Employee::where('status', 'ativu')->pluck('id');
        $rates = $employeeIds->map(fn ($id) => $this->completionForMonth($id, $month)['rate']);

        return [
            'label' => $month->translatedFormat('M Y'),
            'rate'  => $rates->count() ? round($rates->avg()) : 0,
        ];
    }

    protected function completionForMonth(int $employeeId, Carbon $month): array
    {
        $start = $month->copy()->startOfMonth();
        $end = $month->copy()->endOfMonth();
        $today = Carbon::today();

        $filledDates = DailyActivity::where('employee_id', $employeeId)
            ->whereBetween('activity_date', [$start->toDateString(), $end->toDateString()])
            ->distinct()
            ->pluck('activity_date')
            ->map(fn ($d) => $d->format('Y-m-d'))
            ->toArray();

        $totalWorkdays = 0;
        $filledWorkdays = 0;

        for ($day = $start->copy(); $day->lte($end); $day->addDay()) {
            if (! in_array($day->dayOfWeekIso, config('daily_activity.workdays'))) {
                continue;
            }
            if (PublicHoliday::nameForDate($day) !== null) {
                continue;
            }
            if ($day->gt($today)) {
                continue; // seidauk to'o — la konta
            }

            $totalWorkdays++;
            if (in_array($day->format('Y-m-d'), $filledDates)) {
                $filledWorkdays++;
            }
        }

        return [
            'label' => $month->translatedFormat('M Y'),
            'rate'  => $totalWorkdays > 0 ? round(($filledWorkdays / $totalWorkdays) * 100) : 0,
            'filled' => $filledWorkdays,
            'total'  => $totalWorkdays,
        ];
    }
}
