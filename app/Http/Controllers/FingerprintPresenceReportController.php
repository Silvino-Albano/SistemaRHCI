<?php

namespace App\Http\Controllers;

use App\Models\Departamento;
use App\Models\Direcao;
use App\Models\Employee;
use App\Services\FingerprintPresenceReportService;
use Illuminate\Http\Request;

class FingerprintPresenceReportController extends Controller
{
    public function index(Request $request, FingerprintPresenceReportService $service)
    {
        $month = $request->month ?? now()->format('Y-m');
        [$year, $monthNum] = explode('-', $month);

        $departmentId = $request->department_id ? (int) $request->department_id : null;
        $direcaoId = $request->direcao_id ? (int) $request->direcao_id : null;

        $report = $service->monthlyReport($year, $monthNum, $departmentId, $direcaoId);

        $direcoes = Direcao::orderBy('name')->get();
        $departamentos = Departamento::orderBy('name')->get();

        return view('reports.prezensa-import', compact('report', 'month', 'direcoes', 'departamentos', 'departmentId', 'direcaoId'));
    }

    public function detail(Request $request, Employee $employee, FingerprintPresenceReportService $service)
    {
        $month = $request->month ?? now()->format('Y-m');
        [$year, $monthNum] = explode('-', $month);

        $calendar = $service->dailyDetail($employee->id, $year, $monthNum);

        return view('reports.prezensa-import-detail', compact('employee', 'calendar', 'month'));
    }
}
