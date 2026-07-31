<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Departamento;
use App\Models\Direcao;
use App\Models\Employee;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    public function index(Request $request)
    {
        $users = User::with(['employee.role', 'employee.department', 'employee.direcao'])
            ->when($request->search, function ($q) use ($request) {
                $q->whereHas('employee', fn ($e) => $e->where('full_name', 'like', "%{$request->search}%"));
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::orderBy('hierarchy_level')->get();
        $direcoes = Direcao::orderBy('name')->get();
        $departamentos = Departamento::orderBy('name')->get();

        return view('admin.users.create', compact('roles', 'direcoes', 'departamentos'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_code'  => 'required|string|max:20|unique:employees,employee_code',
            'full_name'      => 'required|string|max:150',
            'email'          => 'required|email|unique:employees,email',
            'position'       => 'required|string|max:100',
            'role_id'        => 'required|exists:roles,id',
            'department_id'  => 'nullable|exists:departamentos,id',
            'direcao_id'     => 'nullable|exists:direcoes,id',
            'hired_at'       => 'required|date',
            'username'       => 'required|string|max:100|unique:users,username',
            'password'       => 'required|string|min:8|confirmed',
        ]);

        $employee = Employee::create([
            'employee_code' => $validated['employee_code'],
            'full_name'     => $validated['full_name'],
            'email'         => $validated['email'],
            'position'      => $validated['position'],
            'role_id'       => $validated['role_id'],
            'department_id' => $validated['department_id'] ?? null,
            'direcao_id'    => $validated['direcao_id'] ?? null,
            'hired_at'      => $validated['hired_at'],
            'status'        => 'ativu',
        ]);

        User::create([
            'employee_id'   => $employee->id,
            'username'      => $validated['username'],
            'password_hash' => Hash::make($validated['password']),
            'is_active'     => true,
        ]);

        return redirect()->route('admin.users.index')->with('status', 'Uzuáriu foun kria ho susesu.');
    }

    public function edit(User $user)
    {
        $user->load('employee');
        $roles = Role::orderBy('hierarchy_level')->get();
        $direcoes = Direcao::orderBy('name')->get();
        $departamentos = Departamento::orderBy('name')->get();

        return view('admin.users.edit', compact('user', 'roles', 'direcoes', 'departamentos'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'full_name'      => 'required|string|max:150',
            'email'          => ['required', 'email', Rule::unique('employees', 'email')->ignore($user->employee_id)],
            'position'       => 'required|string|max:100',
            'role_id'        => 'required|exists:roles,id',
            'department_id'  => 'nullable|exists:departamentos,id',
            'direcao_id'     => 'nullable|exists:direcoes,id',
            'status'         => 'required|in:ativu,lisensa,folga,inativu,terminadu',
            'username'       => ['required', 'string', 'max:100', Rule::unique('users', 'username')->ignore($user->id)],
            'is_active'      => 'nullable|boolean',
            'password'       => 'nullable|string|min:8|confirmed',
        ]);

        $user->employee->update([
            'full_name'     => $validated['full_name'],
            'email'         => $validated['email'],
            'position'      => $validated['position'],
            'role_id'       => $validated['role_id'],
            'department_id' => $validated['department_id'] ?? null,
            'direcao_id'    => $validated['direcao_id'] ?? null,
            'status'        => $validated['status'],
        ]);

        $user->username  = $validated['username'];
        $user->is_active = $request->boolean('is_active');
        if (! empty($validated['password'])) {
            $user->password_hash = Hash::make($validated['password']);
        }
        $user->save();

        return redirect()->route('admin.users.index')->with('status', 'Uzuáriu update ho susesu.');
    }

    /** Dizativa konta (la'ós hasai — mantein rastru historia/auditoria) */
    public function destroy(User $user)
    {
        $user->update(['is_active' => false]);
        $user->employee->update(['status' => 'inativu']);

        return back()->with('status', 'Konta dizativa ona.');
    }
}
