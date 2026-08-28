<?php
/*
|--------------------------------------------------------------------------
| PASU 1 — Hatama liña ida-ne'e iha LETEN file EmployeeController.php,
| besik `use` seluk:
|--------------------------------------------------------------------------
*/
use App\Services\EmployeeCodeGeneratorService;

/*
|--------------------------------------------------------------------------
| PASU 2 — Substitui método store() KOMPLETU ho versaun ida-ne'e
| (mudansa: employee_code hasai; birth_date + nu_eleitoral agora REQUIRED)
|--------------------------------------------------------------------------
*/

public function store(Request $request, EmployeeCodeGeneratorService $codeGenerator)
{
    $validated = $request->validate([
        // ⚠️ 'employee_code' HASAI — sistema jera automátiku
        'full_name'       => 'required|string|max:150',
        'email'           => 'required|email|unique:employees,email',
        'phone'           => 'nullable|string|max:20',
        'birth_date'      => 'required|date|before:today', // ⚠️ agora REQUIRED
        'gender'          => 'nullable|in:M,F',
        'address'         => 'nullable|string',
        'position'        => 'required|string|max:100',
        'role_id'         => 'required|exists:roles,id',
        'department_id'   => 'nullable|exists:departamentos,id',
        'direcao_id'      => 'nullable|exists:direcoes,id',
        'manager_id'      => 'nullable|exists:employees,id',
        'monthly_salary'  => 'nullable|numeric|min:0',
        'hired_at'        => 'required|date',
        'employment_type' => 'required|in:permanente,contratado,casual,agente_admin_publica',
        'nu_bi'           => 'nullable|string|max:30|unique:employees,nu_bi',
        'nu_eleitoral'    => 'required|string|max:30|unique:employees,nu_eleitoral', // ⚠️ agora REQUIRED
        'passport_number' => 'nullable|string|max:30|unique:employees,passport_number',
        'sigapnet_number' => 'nullable|string|max:30',
        'fingerprint_id'  => 'nullable|string|max:50|unique:employees,fingerprint_id',
        'no_pmis'         => 'nullable|integer',
        'no_payroll'      => 'nullable|integer',
    ]);

    // Jera Kódigu Funsionáriu AUTOMÁTIKU (seguru — parameterized queries +
    // sanitizasaun input, haree EmployeeCodeGeneratorService.php)
    $validated['employee_code'] = $codeGenerator->generate(
        $validated['nu_eleitoral'],
        $validated['hired_at']
    );

    $employee = Employee::create([...$validated, 'status' => 'ativu']);

    return redirect()->route('employees.show', $employee)->with('status', 'Funsionáriu foun rejistu ho susesu — Kódigu: ' . $employee->employee_code);
}
