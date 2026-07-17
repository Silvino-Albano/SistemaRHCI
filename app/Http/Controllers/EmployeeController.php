<?php

namespace App\Http\Controllers;

use App\Models\Departamento;
use App\Models\Direcao;
use App\Models\Employee;
use App\Models\Role;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Employee::with(['role', 'department', 'direcao']);

        // Xefe departamentu / diretor mesak haree funsionáriu okos sira-nia
        if ($user->isXefeDepartamento()) {
            $query->where('department_id', $user->employee->department_id);
        } elseif ($user->isDiretor()) {
            $query->where('direcao_id', $user->employee->direcao_id);
        } elseif ($user->isFuncionario()) {
            // Funsionáriu komún só haree an-rasik iha lista ida-ne'e
            $query->where('id', $user->employee_id);
        }
        // presidente / conselheiro / admin → haree hotu-hotu

        $employees = $query
            ->when($request->search, fn ($q) => $q->where('full_name', 'like', "%{$request->search}%"))
            ->orderBy('full_name')
            ->paginate(15);

        return view('employees.index', compact('employees'));
    }

    public function show(Employee $employee)
    {
        $user = auth()->user();

        // Funsionáriu komún só bele haree perfil sira-nia rasik
        if ($user->isFuncionario() && $employee->id !== $user->employee_id) {
            abort(403, 'Ita-boot só bele haree perfil ita-nia rasik.');
        }

        // Xefe departamentu / diretor mesak haree funsionáriu okos sira-nia
        if ($user->isXefeDepartamento() && $employee->department_id !== $user->employee->department_id) {
            abort(403, 'Ita-boot só bele haree funsionáriu iha departamentu ita-nian.');
        }
        if ($user->isDiretor() && $employee->direcao_id !== $user->employee->direcao_id) {
            abort(403, 'Ita-boot só bele haree funsionáriu iha diresaun ita-nian.');
        }

        return view('employees.show', compact('employee'));
    }

    public function create()
    {
        $roles = Role::orderBy('hierarchy_level')->get();
        $direcoes = Direcao::orderBy('name')->get();
        $departamentos = Departamento::orderBy('name')->get();

        return view('employees.create', compact('roles', 'direcoes', 'departamentos'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_code' => 'required|string|max:20|unique:employees,employee_code',
            'full_name'     => 'required|string|max:150',
            'email'         => 'required|email|unique:employees,email',
            'position'      => 'required|string|max:100',
            'role_id'       => 'required|exists:roles,id',
            'department_id' => 'nullable|exists:departamentos,id',
            'direcao_id'    => 'nullable|exists:direcoes,id',
            'hired_at'      => 'required|date',
        ]);

        $employee = Employee::create([...$validated, 'status' => 'ativu']);

        return redirect()->route('employees.show', $employee)->with('status', 'Funsionáriu foun rejistu ho susesu. Favor kria konta login iha "Registu Uzuáriu" se presiza.');
    }
}
