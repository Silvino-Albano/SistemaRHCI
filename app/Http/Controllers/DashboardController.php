<?php

namespace App\Http\Controllers;

use App\Models\AttendanceLog;
use App\Models\Employee;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $totalEmployees = Employee::where('status', 'ativu')->count();

        // "Prezensa ohin" = total funsionáriu ho pelumenus 1 scan 'tama' ohin
        $presentToday = AttendanceLog::whereDate('scanned_at', today())
            ->where('scan_type', 'tama')
            ->distinct()
            ->count('employee_id');

        $pendingLeaveCount = LeaveRequest::whereIn('status', ['pendente_diretor', 'pendente_prezidente'])->count();

        $employeesQuery = Employee::with('role')->latest()->take(5)->get();

        $employees = $employeesQuery->map(function ($emp) {
            $emp->initials = collect(explode(' ', $emp->full_name))
                ->map(fn ($p) => mb_substr($p, 0, 1))
                ->take(2)
                ->join('');

            $emp->color = match ($emp->role?->code) {
                'presidente'        => '#122446',
                'conselheiro'       => '#D8A727',
                'diretor'           => '#1D5CA6',
                'xefe_departamento' => '#154480',
                default             => '#66707F',
            };

            $emp->status_class = match ($emp->status) {
                'lisensa' => 'leave',
                'folga'   => 'off',
                default   => 'active',
            };

            $emp->status_label = match ($emp->status) {
                'lisensa'   => 'Iha Lisensa',
                'folga'     => 'Folga',
                'inativu'   => 'Inativu',
                'terminadu' => 'Terminadu',
                default     => 'Ativu',
            };

            return $emp;
        });

        return view('dashboard', [
            'totalEmployees'    => $totalEmployees,
            'presentToday'      => $presentToday,
            'attendanceRate'    => $totalEmployees ? round($presentToday / $totalEmployees * 100) . '%' : '0%',
            'pendingLeaveCount' => $pendingLeaveCount,
            // Saláriu só hatudu ba Diretór, Prezidente, Konsellu, Admin
            'payrollDue'        => $user->isManagement() ? number_format(Employee::where('status', 'ativu')->sum('monthly_salary'), 2) : null,
            'canViewPayroll'    => $user->isManagement(),
            'employees'         => $employees,
            'recentEmployees'   => $employees,
        ]);
    }
}
