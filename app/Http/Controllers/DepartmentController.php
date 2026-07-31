<?php

namespace App\Http\Controllers;

use App\Models\Departamento;
use App\Models\Direcao;
use App\Models\Employee;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index()
    {
        $departamentos = Departamento::with(['direcao', 'head'])->withCount('employees')->orderBy('name')->get();
        $direcoes = Direcao::orderBy('name')->get();
        $employees = Employee::where('status', 'ativu')->orderBy('full_name')->get();

        return view('departments.index', compact('departamentos', 'direcoes', 'employees'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:120|unique:departamentos,name',
            'code'       => 'required|string|max:20|unique:departamentos,code',
            'direcao_id' => 'required|exists:direcoes,id',
        ]);

        Departamento::create($validated);

        return back()->with('status', 'Departamentu foun kria ho susesu.');
    }

    public function update(Request $request, Departamento $departamento)
    {
        $validated = $request->validate([
            'name'             => ['required', 'string', 'max:120', \Illuminate\Validation\Rule::unique('departamentos', 'name')->ignore($departamento->id)],
            'code'             => ['required', 'string', 'max:20', \Illuminate\Validation\Rule::unique('departamentos', 'code')->ignore($departamento->id)],
            'direcao_id'       => 'required|exists:direcoes,id',
            'head_employee_id' => 'nullable|exists:employees,id',
        ]);

        $departamento->update($validated);

        return back()->with('status', 'Departamentu "' . $departamento->name . '" update ho susesu.');
    }

    /**
     * Hasai departamentu — funsionáriu ne'ebé liga ba (department_id) NÁ
     * lakon (FK "ON DELETE SET NULL"), mesak la iha departamentu tan.
     */
    public function destroy(Departamento $departamento)
    {
        $totalEmployees = $departamento->employees()->count();

        $departamento->delete();

        return back()->with('status', 'Departamentu "' . $departamento->name . '" hasai ona.' .
            ($totalEmployees > 0 ? " {$totalEmployees} funsionáriu liga ba antes agora laiha departamentu — favor atribui fila-fali." : ''));
    }
}
