<?php

namespace App\Services;

use App\Models\AttendanceLog;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\PublicHoliday;
use Carbon\Carbon;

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

        return $employees->map(function ($employee) use ($start, $end, $workdays) {
            $presentDays = AttendanceLog::where('employee_id', $employee->id)
                ->where('scan_type', 'tama')
                ->whereBetween('scanned_at', [$start->copy()->startOfDay(), $end->copy()->endOfDay()])
                ->selectRaw('DISTINCT DATE(scanned_at) as d')
                ->get()
                ->count();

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
                'balance_total' => $totalBalance,
            ];
        });
    }
}
