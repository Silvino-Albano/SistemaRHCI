<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\PublicHoliday;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PresenceLeaveReportService
{
    /**
     * @param  \Illuminate\Support\Collection<Employee>  $employees
     * @return \Illuminate\Support\Collection
     */
    public function monthlyReport($employees, string $month)
    {
        [$year, $monthNum] = explode('-', $month);
        $start = Carbon::createFromDate((int) $year, (int) $monthNum, 1)->startOfMonth();
        $end = $start->copy()->endOfMonth();
        $today = Carbon::today();

        $workdays = 0;
        for ($day = $start->copy(); $day->lte($end) && $day->lte($today); $day->addDay()) {
            if (! in_array($day->dayOfWeekIso, config('daily_activity.workdays'))) {
                continue;
            }
            if (PublicHoliday::nameForDate($day) !== null) {
                continue;
            }
            $workdays++;
        }

        // Prezensa/Atrasadu/Sai Sedu agora liu husi `fingerprint_raw_records`
        // (dadus import Excel fingerprint) — la'ós `attendance_logs`
        // (módulu kiosk/manuál, dezativadu husi import dezde arkitetura
        // simplifikadu). Se tabela ida-ne'e seidauk instaladu, retorna 0
        // sein erru (seguransa).
        $hasFingerprintData = Schema::hasTable('fingerprint_raw_records');

        return $employees->map(function ($employee) use ($start, $end, $workdays, $hasFingerprintData) {
            $presentDays = 0;
            $lateDays = 0;
            $earlyDays = 0;

            if ($hasFingerprintData) {
                $base = DB::table('fingerprint_raw_records')
                    ->where('employee_id', $employee->id)
                    ->whereBetween('record_date', [$start->toDateString(), $end->toDateString()]);

                $presentDays = (clone $base)->where('is_absent', false)->distinct()->count('record_date');
                $lateDays = (clone $base)->where('is_late', true)->distinct()->count('record_date');
                $earlyDays = (clone $base)->where('is_early_leave', true)->distinct()->count('record_date');
            }

            $leaveDays = LeaveRequest::where('employee_id', $employee->id)
                ->where('status', 'aprovadu')
                ->whereDate('start_date', '<=', $end)
                ->whereDate('end_date', '>=', $start)
                ->get()
                ->sum(fn ($lr) => $lr->days_requested);

            $absentDays = max($workdays - $presentDays - $leaveDays, 0);

            $balances = $employee->allLeaveBalances();
            $totalBalance = $balances->sum('balance');

            return [
                'employee'      => $employee,
                'workdays'      => $workdays,
                'present_days'  => $presentDays,
                'leave_days'    => (int) $leaveDays,
                'absent_days'   => $absentDays,
                'late_days'     => $lateDays,
                'early_days'    => $earlyDays,
                'balance_total' => $totalBalance,
            ];
        });
    }
}
