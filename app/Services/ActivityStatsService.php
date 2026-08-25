<?php

namespace App\Services;

use App\Models\DailyActivity;
use App\Models\Employee;
use App\Models\PublicHoliday;
use Carbon\Carbon;
use Illuminate\Support\Collection;

/**
 * Kalkula "rating" atividade diária — porsentu loron servisu ne'ebé
 * funsionáriu rejista atividade, kada fulan.
 *
 * OTIMIZASAUN IMPORTANTE (fix performance): versaun antes halo ~3,000 query
 * database (6 fulan × N funsionáriu × ~26 loron, kada loron chama
 * `PublicHoliday::nameForDate()` = 1 query DB) — kauza Dashboard hala'o
 * 5+ segundu. Versaun ida-ne'e karega feriadu + atividade DALA IDA deit
 * (batch query), depois kalkula hotu-hotu iha memória PHP — reduz ba
 * **3 query total**, la importa kuantu funsionáriu/fulan.
 */
class ActivityStatsService
{
    protected ?Collection $holidayCache = null;

    /** Karega hotu-hotu feriadu DALA IDA deit (tabela ki'ik, seguru cache) */
    protected function holidays(): Collection
    {
        if ($this->holidayCache === null) {
            $this->holidayCache = PublicHoliday::all(['holiday_date', 'is_recurring']);
        }

        return $this->holidayCache;
    }

    protected function isHoliday(Carbon $date, Collection $holidays): bool
    {
        foreach ($holidays as $h) {
            if ($h->is_recurring) {
                if ((int) $h->holiday_date->format('n') === $date->month && (int) $h->holiday_date->format('j') === $date->day) {
                    return true;
                }
            } elseif ($h->holiday_date->isSameDay($date)) {
                return true;
            }
        }

        return false;
    }

    /** Konta loron servisu (la'ós weekend/feriadu/futuru) iha ranju data */
    protected function workdayDates(Carbon $start, Carbon $end, Collection $holidays): array
    {
        $today = Carbon::today();
        $workdays = config('daily_activity.workdays');
        $dates = [];

        for ($day = $start->copy(); $day->lte($end) && $day->lte($today); $day->addDay()) {
            if (! in_array($day->dayOfWeekIso, $workdays)) {
                continue;
            }
            if ($this->isHoliday($day, $holidays)) {
                continue;
            }
            $dates[] = $day->format('Y-m-d');
        }

        return $dates;
    }

    /**
     * Batch-karega `daily_activities` ba HOTU-HOTU funsionáriu ho'o iha
     * ranju data ida-ne'e, DALA IDA deit — retorna Map<employee_id, Set<data>>
     */
    protected function activityDatesByEmployee(array $employeeIds, Carbon $start, Carbon $end): Collection
    {
        return DailyActivity::whereIn('employee_id', $employeeIds)
            ->whereBetween('activity_date', [$start->toDateString(), $end->toDateString()])
            ->get(['employee_id', 'activity_date'])
            ->groupBy('employee_id')
            ->map(fn ($rows) => $rows->pluck('activity_date')->map(fn ($d) => $d->format('Y-m-d'))->flip());
    }

    /** Rating funsionáriu ida-ida, X fulan ikus liu (default 6) */
    public function monthlyCompletionForEmployee(Employee $employee, int $monthsBack = 6): array
    {
        $rangeStart = Carbon::now()->subMonths($monthsBack - 1)->startOfMonth();
        $rangeEnd = Carbon::now()->endOfMonth();

        $holidays = $this->holidays();
        $activityByEmployee = $this->activityDatesByEmployee([$employee->id], $rangeStart, $rangeEnd);
        $filledDates = $activityByEmployee->get($employee->id, collect());

        $results = [];
        for ($i = $monthsBack - 1; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $workdayDates = $this->workdayDates($month->copy()->startOfMonth(), $month->copy()->endOfMonth(), $holidays);
            $filled = collect($workdayDates)->filter(fn ($d) => $filledDates->has($d))->count();
            $total = count($workdayDates);

            $results[] = [
                'label'  => $month->translatedFormat('M Y'),
                'rate'   => $total > 0 ? round(($filled / $total) * 100) : 0,
                'filled' => $filled,
                'total'  => $total,
            ];
        }

        return $results;
    }

    /** Rating jerál organizasaun tomak (média hotu-hotu funsionáriu ativu), X fulan ikus liu */
    public function monthlyCompletionOrgWide(int $monthsBack = 6): array
    {
        $employeeIds = Employee::where('status', 'ativu')->pluck('id')->all();
        if (empty($employeeIds)) {
            return [];
        }

        $rangeStart = Carbon::now()->subMonths($monthsBack - 1)->startOfMonth();
        $rangeEnd = Carbon::now()->endOfMonth();

        $holidays = $this->holidays();
        $activityByEmployee = $this->activityDatesByEmployee($employeeIds, $rangeStart, $rangeEnd);

        $results = [];
        for ($i = $monthsBack - 1; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $workdayDates = $this->workdayDates($month->copy()->startOfMonth(), $month->copy()->endOfMonth(), $holidays);
            $total = count($workdayDates);

            if ($total === 0) {
                $results[] = ['label' => $month->translatedFormat('M Y'), 'rate' => 0];

                continue;
            }

            $rateSum = 0;
            foreach ($employeeIds as $id) {
                $filledDates = $activityByEmployee->get($id, collect());
                $filled = collect($workdayDates)->filter(fn ($d) => $filledDates->has($d))->count();
                $rateSum += ($filled / $total) * 100;
            }

            $results[] = [
                'label' => $month->translatedFormat('M Y'),
                'rate'  => round($rateSum / count($employeeIds)),
            ];
        }

        return $results;
    }

    /** Rating jerál organizasaun tomak ba 1 fulan espesífiku (arbitráriu, la'ós relativu ba "ohin") */
    public function orgWideCompletionForMonth(Carbon $month): array
    {
        $employeeIds = Employee::where('status', 'ativu')->pluck('id')->all();
        if (empty($employeeIds)) {
            return ['label' => $month->translatedFormat('M Y'), 'rate' => 0];
        }

        $start = $month->copy()->startOfMonth();
        $end = $month->copy()->endOfMonth();

        $holidays = $this->holidays();
        $workdayDates = $this->workdayDates($start, $end, $holidays);
        $total = count($workdayDates);

        if ($total === 0) {
            return ['label' => $month->translatedFormat('M Y'), 'rate' => 0];
        }

        $activityByEmployee = $this->activityDatesByEmployee($employeeIds, $start, $end);

        $rateSum = 0;
        foreach ($employeeIds as $id) {
            $filledDates = $activityByEmployee->get($id, collect());
            $filled = collect($workdayDates)->filter(fn ($d) => $filledDates->has($d))->count();
            $rateSum += ($filled / $total) * 100;
        }

        return [
            'label' => $month->translatedFormat('M Y'),
            'rate'  => round($rateSum / count($employeeIds)),
        ];
    }
}
