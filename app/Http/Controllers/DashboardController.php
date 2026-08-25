<?php

namespace App\Http\Controllers;

use App\Models\AttendanceLog;
use App\Models\Departamento;
use App\Models\Employee;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Cache 5 minutu ba dadus ORGANIZASAUN TOMAK (la depende user login
        // ida-ida) — reduz karga database drástiku, tanba dashboard ida-ne'e
        // loke barak dala husi hotu-hotu user. Dadus PESOÁL (saláriu) sai
        // fora husi cache, kalkula frescu kada dala (haree okos).
        $shared = Cache::remember('dashboard-shared-data', now()->addMinutes(5), function () {
            $totalEmployees = Employee::where('status', 'ativu')->count();

            $presentToday = AttendanceLog::whereDate('scanned_at', today())
                ->where('scan_type', 'tama')
                ->distinct()
                ->count('employee_id');

            $pendingLeaveCount = LeaveRequest::whereIn('status', ['pendente_diretor', 'pendente_prezidente'])->count();

            $employees = Employee::with(['role', 'department', 'direcao'])
                ->where('status', 'ativu')
                ->latest()
                ->take(6)
                ->get()
                ->map(function ($emp) {
                    $emp->initials = collect(explode(' ', $emp->full_name))
                        ->map(fn ($p) => mb_substr($p, 0, 1))->take(2)->join('');

                    $emp->color = match ($emp->role?->code) {
                        'presidente'        => '#122446',
                        'conselheiro'       => '#D8A727',
                        'fiskal_unico'      => '#8E5B2D',
                        'diretor'           => '#1D5CA6',
                        'xefe_departamento' => '#154480',
                        default             => '#66707F',
                    };

                    $emp->status_class = match ($emp->status) {
                        'lisensa' => 'warning',
                        'folga'   => 'info',
                        default   => 'success',
                    };

                    $emp->status_label = match ($emp->status) {
                        'lisensa'   => 'Iha Lisensa',
                        'folga'     => 'Folga',
                        'inativu'   => 'Inativu',
                        'terminadu' => 'Terminadu',
                        default     => 'Ativu',
                    };

                    $emp->unit_name = $emp->department->name ?? $emp->direcao->name ?? '—';

                    return $emp;
                });

            $deptDistribution = Departamento::withCount(['employees' => fn ($q) => $q->where('status', 'ativu')])
                ->orderByDesc('employees_count')
                ->get();

            $activityRating = app(\App\Services\ActivityStatsService::class)->monthlyCompletionOrgWide(6);

            return [
                'totalEmployees'    => $totalEmployees,
                'presentToday'      => $presentToday,
                'attendanceRate'    => $totalEmployees ? round($presentToday / $totalEmployees * 100) . '%' : '0%',
                'pendingLeaveCount' => $pendingLeaveCount,
                'employees'         => $employees,
                'chartLabels'       => $deptDistribution->pluck('name'),
                'chartData'         => $deptDistribution->pluck('employees_count'),
                'activityRating'    => $activityRating,
            ];
        });

        return view('dashboard', array_merge($shared, [
            'recentEmployees' => $shared['employees'],
            'payrollDue'      => $user->employee?->monthly_salary ? number_format($user->employee->monthly_salary, 2) : null,
            'canViewPayroll'  => (bool) $user->employee,
        ]));
    }
}
