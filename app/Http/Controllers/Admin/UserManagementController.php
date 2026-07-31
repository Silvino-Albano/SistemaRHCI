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

        return view('admin.users.create', compact('roles'));
    }

    /**
     * Buka funsionáriu ne'ebé SEIDAUK iha konta login (keyup AJAX search
     * husi forma "Kria Uzuáriu") — evita hakerek fila-fali dadus
     * funsionáriu ne'ebé rejista ona.
     */
    public function searchEmployees(Request $request)
    {
        $query = $request->get('q', '');

        $employees = Employee::whereDoesntHave('user')
            ->where('status', 'ativu')
            ->when($query, fn ($q) => $q->where(function ($q2) use ($query) {
                $q2->where('full_name', 'ilike', "%{$query}%")
                   ->orWhere('employee_code', 'ilike', "%{$query}%");
            }))
            ->with('role')
            ->orderBy('full_name')
            ->limit(10)
            ->get(['id', 'employee_code', 'full_name', 'email', 'position', 'role_id']);

        return response()->json($employees->map(fn ($e) => [
            'id'            => $e->id,
            'employee_code' => $e->employee_code,
            'full_name'     => $e->full_name,
            'email'         => $e->email,
            'position'      => $e->position,
            'role_id'       => $e->role_id,
            'role_name'     => $e->role->name ?? '—',
        ]));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id', Rule::unique('users', 'employee_id')],
            'role_id'     => 'required|exists:roles,id',
            'username'    => 'required|string|max:100|unique:users,username',
            'password'    => 'required|string|min:8|confirmed',
        ], [
            'employee_id.unique' => 'Funsionáriu ne\'e iha ona konta login — uza pájina Edita atu muda dadus.',
        ]);

        $employee = Employee::findOrFail($validated['employee_id']);

        // Role ne'ebé hili iha forma "Kria Uzuáriu" mak sasin permisaun
        // sistema funsionáriu ne'e (bele diferente husi role organizasaun atuál)
        if ($employee->role_id !== (int) $validated['role_id']) {
            $employee->update(['role_id' => $validated['role_id']]);
        }

        User::create([
            'employee_id'   => $employee->id,
            'username'      => $validated['username'],
            'password_hash' => Hash::make($validated['password']),
            'is_active'     => true,
        ]);

        return redirect()->route('admin.users.index')->with('status', 'Uzuáriu foun kria ho susesu ba ' . $employee->full_name . '.');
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
