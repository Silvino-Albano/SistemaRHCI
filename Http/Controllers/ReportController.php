<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        // Rota ida-ne'e restrinji ba 'role:presidente,conselheiro' (no admin) liu husi middleware
        $summary = [
            'total_employees'   => Employee::where('status', 'ativu')->count(),
            'total_salary'      => Employee::where('status', 'ativu')->sum('monthly_salary'),
            'pending_leaves'    => LeaveRequest::whereIn('status', ['pendente_diretor', 'pendente_prezidente'])->count(),
            'approved_leaves'   => LeaveRequest::where('status', 'aprovadu')->count(),
        ];

        $byDirecao = Employee::selectRaw('direcao_id, count(*) as total')
            ->whereNotNull('direcao_id')
            ->groupBy('direcao_id')
            ->with('direcao')
            ->get();

        return view('reports.index', compact('summary', 'byDirecao'));
    }
}
