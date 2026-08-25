<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\PublicHoliday;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Automatiza "LISTA KALKULASAUN ORAS SERVISU" — relatóriu mensál ne'ebé
 * DRH antes elabora 100% MANUÁL (hakerek liman) husi dadus fingerprint.
 *
 * Regra (konfirmadu husi DRH):
 *  - 8 oras/loron (07:30-17:30, sein konta oras deskansa)
 *  - 40 oras/semana, ~160 oras/fulan (target, la'ós hardcode — kalkula
 *    tuir loron servisu REAL iha fulan ne'e)
 *  - Tolerânsia 3-nível ba tama dader: 07:30-08:30 = OK, 08:30-10:00 =
 *    Atrasadu, liu 10:00 = "OTL" → status FALTA loron tomak
 *  - Se iha Lisensa aprovadu, konta 8h/loron nu'udar "kreditu" ba balansu
 *
 * Fonte dadus: `fingerprint_raw_records` (import Excel fingerprint) —
 * hanesan módulu Prezensa (Import) ne'ebé ona autosufisiente.
 */
class MonthlyHoursReportService
{
    public function buildEmployeeMonth(Employee $employee, int $year, int $month): array
    {
        $start = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $end = $start->copy()->endOfMonth();
        $workdaysConfig = config('attendance.workdays', [1, 2, 3, 4, 5]);
        $hoursPerDay = config('attendance.monthly_hours.hours_per_day', 8);

        $toleranceEnd = config('attendance.monthly_hours.tolerance_end', '08:30');
        $otlThreshold = config('attendance.monthly_hours.otl_threshold', '10:00');

        // Rejistu fingerprint kompletu fulan ne'e, grupu tuir loron
        $rawByDate = DB::table('fingerprint_raw_records')
            ->where('employee_id', $employee->id)
            ->whereBetween('record_date', [$start->toDateString(), $end->toDateString()])
            ->get()
            ->groupBy(fn ($r) => $r->record_date instanceof \DateTime ? $r->record_date->format('Y-m-d') : (string) $r->record_date);

        // Lisensa aprovadu fulan ne'e (kobre loron ida-ida)
        $approvedLeaveDates = $this->approvedLeaveDatesInRange($employee->id, $start, $end);

        // Kolekta hotu-hotu loron servisu (Seg-Sex, la'ós holiday) iha fulan
        $workdayDates = [];
        for ($d = $start->copy(); $d->lte($end); $d->addDay()) {
            if (! in_array($d->dayOfWeekIso, $workdaysConfig)) {
                continue;
            }
            if (PublicHoliday::nameForDate($d)) {
                continue; // feriadu la konta ba "loron servisu ezijidu"
            }
            $workdayDates[] = $d->copy();
        }

        // Kompila kada loron
        $days = [];
        $totalMinutes = 0;
        $leaveDaysCount = 0;
        $faltaDaysCount = 0;
        $atrasaduDaysCount = 0;

        foreach ($workdayDates as $date) {
            $key = $date->format('Y-m-d');

            if (in_array($key, $approvedLeaveDates)) {
                $days[$key] = ['status' => 'lisensa', 'label' => 'Lisensa', 'minutes' => 0, 'cell' => 'Lisensa'];
                $leaveDaysCount++;

                continue;
            }

            $dayRows = $rawByDate->get($key, collect());
            $morning = $dayRows->firstWhere('timetable', 'Morning');
            $afternoon = $dayRows->firstWhere('timetable', 'Afternoon');

            $mIn = $morning->clock_in ?? null;
            $mOut = $morning->clock_out ?? null;
            $aIn = $afternoon->clock_in ?? null;
            $aOut = $afternoon->clock_out ?? null;

            if (! $mIn && ! $mOut && ! $aIn && ! $aOut) {
                $days[$key] = ['status' => 'falta', 'label' => 'Falta', 'minutes' => 0, 'cell' => 'Falta (laiha rejistu)'];
                $faltaDaysCount++;

                continue;
            }

            // Regra OTL 3-nível — mesak avalia tama DADER
            $status = 'presente';
            if ($mIn) {
                $mInTime = substr($mIn, 0, 5);
                if ($mInTime > $otlThreshold) {
                    $status = 'falta'; // OTL → loron tomak konsidera Falta
                    $faltaDaysCount++;
                } elseif ($mInTime > $toleranceEnd) {
                    $status = 'atrasadu';
                    $atrasaduDaysCount++;
                }
            }

            $morningMinutes = ($mIn && $mOut) ? $this->diffMinutes($mIn, $mOut) : 0;
            $afternoonMinutes = ($aIn && $aOut) ? $this->diffMinutes($aIn, $aOut) : 0;
            $dayMinutes = $status === 'falta' ? 0 : ($morningMinutes + $afternoonMinutes);

            $cell = $this->formatDayCell($mIn, $mOut, $aIn, $aOut, $dayMinutes, $status);

            $days[$key] = ['status' => $status, 'label' => ucfirst($status), 'minutes' => $dayMinutes, 'cell' => $cell];
            $totalMinutes += $dayMinutes;
        }

        // Grupu loron ba "semana" — chunk sekuensiál 5-5 (Seg-Sex), la'ós
        // depende semana kalendáriu real (permite fulan ho 4 ka 5 semana)
        $weeks = array_chunk($workdayDates, 5);
        $weekTotals = [];
        foreach ($weeks as $i => $weekDates) {
            $sum = 0;
            foreach ($weekDates as $d) {
                $sum += $days[$d->format('Y-m-d')]['minutes'] ?? 0;
            }
            $weekTotals[] = $sum;
        }

        // Target oras: hoursPerDay × total loron servisu REAL fulan ne'e
        // (la'ós hardcode 160 — respeita kuantu loron servisu loloos iha)
        $targetMinutes = count($workdayDates) * $hoursPerDay * 60;
        $creditedLeaveMinutes = $leaveDaysCount * $hoursPerDay * 60;
        $expectedMinutesAfterLeave = $targetMinutes - $creditedLeaveMinutes;
        $balanceMinutes = $totalMinutes - $expectedMinutesAfterLeave;

        return [
            'employee'          => $employee,
            'weeks'             => $weeks,
            'days'              => $days,
            'week_totals'       => $weekTotals,
            'total_minutes'     => $totalMinutes,
            'target_minutes'    => $targetMinutes,
            'leave_days'        => $leaveDaysCount,
            'falta_days'        => $faltaDaysCount,
            'atrasadu_days'     => $atrasaduDaysCount,
            'balance_minutes'   => $balanceMinutes,
            'justification'     => $this->buildJustification($leaveDaysCount, $faltaDaysCount, $atrasaduDaysCount, $hoursPerDay, $totalMinutes, $targetMinutes, $balanceMinutes),
        ];
    }

    protected function approvedLeaveDatesInRange(int $employeeId, Carbon $start, Carbon $end): array
    {
        $dates = [];
        $leaves = LeaveRequest::where('employee_id', $employeeId)
            ->where('status', 'aprovadu')
            ->where('start_date', '<=', $end->toDateString())
            ->where('end_date', '>=', $start->toDateString())
            ->get();

        foreach ($leaves as $leave) {
            $d = Carbon::parse($leave->start_date)->max($start);
            $limit = Carbon::parse($leave->end_date)->min($end);
            for (; $d->lte($limit); $d->addDay()) {
                if (in_array($d->dayOfWeekIso, config('attendance.workdays', [1, 2, 3, 4, 5]))) {
                    $dates[] = $d->format('Y-m-d');
                }
            }
        }

        return $dates;
    }

    protected function diffMinutes(string $in, string $out): int
    {
        try {
            $t1 = Carbon::createFromFormat('H:i:s', strlen($in) === 5 ? $in.':00' : $in);
            $t2 = Carbon::createFromFormat('H:i:s', strlen($out) === 5 ? $out.':00' : $out);

            return max(0, $t1->diffInMinutes($t2));
        } catch (\Throwable $e) {
            return 0;
        }
    }

    protected function formatDayCell(?string $mIn, ?string $mOut, ?string $aIn, ?string $aOut, int $dayMinutes, string $status): string
    {
        if ($status === 'falta') {
            return 'Falta (OTL — tama liu 10:00)';
        }

        $fmt = fn ($t) => $t ? substr($t, 0, 5) : '--:--';
        $duration = $this->minutesToHm($dayMinutes);

        return "{$fmt($mIn)}-{$fmt($mOut)} {$fmt($aIn)}-{$fmt($aOut)}  ({$duration})";
    }

    protected function minutesToHm(int $minutes): string
    {
        $h = intdiv($minutes, 60);
        $m = $minutes % 60;

        return sprintf('%d:%02d', $h, $m);
    }

    protected function buildJustification(int $leaveDays, int $faltaDays, int $atrasaduDays, int $hoursPerDay, int $totalMinutes, int $targetMinutes, int $balanceMinutes): string
    {
        $parts = [];

        if ($leaveDays > 0) {
            $creditH = $leaveDays * $hoursPerDay;
            $parts[] = "Lisensa loron {$leaveDays} x tuku {$hoursPerDay} = total tuku {$creditH}";
        }
        if ($faltaDays > 0) {
            $parts[] = "Falta (OTL) loron {$faltaDays} — la konta oras";
        }
        if ($atrasaduDays > 0) {
            $parts[] = "Atrasadu (liu 08:30, molok 10:00) loron {$atrasaduDays}";
        }

        $balanceLabel = $balanceMinutes >= 0
            ? 'TOTAL BALANSU = liu tuku ' . $this->minutesToHm(abs($balanceMinutes))
            : 'TOTAL BALANSU = menus tuku ' . $this->minutesToHm(abs($balanceMinutes));

        $parts[] = $balanceLabel;

        return implode(' & ', $parts);
    }
}
