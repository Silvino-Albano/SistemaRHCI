<?php
/*
|--------------------------------------------------------------------------
| ADISIONA IHA app/Http/Controllers/EmployeeController.php
|--------------------------------------------------------------------------
| 1) Hatama `use App\Services\EmployeeCodeGeneratorService;` iha leten file
| 2) Iha método store(), HASAI validasaun `employee_code` husi $rules
|    (la presiza user hakerek ona, sistema jera automátiku)
| 3) ANTES `Employee::create([...])`, hatama liña ida-ne'e:
*/

// Hasai liña ida-ne'e husi $rules (validate()), se iha:
//   'employee_code' => 'required|string|unique:employees,employee_code',

// Hatama ANTES Employee::create(...):
$codeGenerator = app(\App\Services\EmployeeCodeGeneratorService::class);
$validated['employee_code'] = $codeGenerator->generate(
    $validated['nu_eleitoral'] ?? null,
    $validated['hired_at'] ?? null
);

// Depois kontinua hanesan antes:
// $employee = Employee::create($validated);

/*
|--------------------------------------------------------------------------
| NOTA: se validated['nu_eleitoral'] la existe (kampu vazíu, opsionál iha
| formuláriu), método generate() automátiku uza "00" nu'udar fallback —
| la kauza erru.
|--------------------------------------------------------------------------
*/
