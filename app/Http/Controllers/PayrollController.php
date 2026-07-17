<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class PayrollController extends Controller
{
    /**
     * NOTA: schema real ita-nian LAIHA tabela "payroll" dedikadu.
     * Kontrolador ida-ne'e uza "monthly_salary" husi tabela "employees"
     * nu'udar aproximasaun. Se ita hakarak rastru pagamentu mensál
     * detallu (ho status pago/seidauk, deducaun, etc), hau bele sujere
     * tabela "payroll_runs" foun — favor avisa.
     */
    public function index(Request $request)
    {
        $employees = Employee::with(['department', 'direcao'])
            ->where('status', 'ativu')
            ->orderBy('full_name')
            ->paginate(20);

        $totalMonthly = Employee::where('status', 'ativu')->sum('monthly_salary');

        return view('payroll.index', compact('employees', 'totalMonthly'));
    }
}
