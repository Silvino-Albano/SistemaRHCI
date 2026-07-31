<?php

namespace App\Http\Controllers;

use App\Exports\EmployeesExport;
use App\Http\Controllers\Concerns\HandlesDataTableErrors;
use App\Models\Departamento;
use App\Models\Direcao;
use App\Models\Employee;
use App\Models\EmployeeDirectory;
use App\Models\Role;
use App\Services\DataTableService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

class EmployeeController extends Controller
{
    use HandlesDataTableErrors;

    /** Pájina — hatudu shell tabela + dropdown filtru, dadus mai husi data() liu AJAX */
    public function index(Request $request)
    {
        $roles = Role::orderBy('hierarchy_level')->get();
        $departamentos = Departamento::orderBy('name')->get();

        // Lista kargu (position) distintu — ba dropdown filtru "Kargu"
        $positions = Employee::select('position')->distinct()->orderBy('position')->pluck('position');

        return view('employees.index', compact('roles', 'departamentos', 'positions'));
    }

    /**
     * Aplika filtru komún (departamentu, role, kargu) + scope tuir role
     * user login nian. Reutilizadu husi data() no export().
     */
    protected function scopedQuery(Request $request)
    {
        $user = $request->user();

        $query = EmployeeDirectory::query();

        // Scope tuir role user login nian (la bele hasai/kontorna)
        if ($user->isXefeDepartamento()) {
            $query->where('department_id', $user->employee->department_id);
        } elseif ($user->isDiretor()) {
            $query->where('direcao_id', $user->employee->direcao_id);
        } elseif ($user->isFuncionario()) {
            $query->where('id', $user->employee_id);
        }
        // presidente / conselheiro / admin → hotu-hotu (laiha filtru scope)

        // Filtru adisionál husi dropdown (aplika iha SIMA scope leten,
        // entaun user la bele "hasai" restrisaun sira-nian rasik)
        $query->when($request->filled('department_id'), fn ($q) => $q->where('department_id', $request->department_id));
        $query->when($request->filled('role_id'), fn ($q) => $q->where('role_id', $request->role_id));
        $query->when($request->filled('position'), fn ($q) => $q->where('position', $request->position));

        return $query;
    }

    /**
     * Endpoint AJAX ba DataTables server-side.
     */
    public function data(Request $request)
    {
        return $this->safeDataTable(function () use ($request) {
            $user = $request->user();
            $query = $this->scopedQuery($request);

            return DataTableService::make(
                query: $query,

                columns: [
                    'employee_display' => function ($row) {
                        $initials = collect(explode(' ', $row->full_name))
                            ->map(fn ($p) => mb_substr($p, 0, 1))
                            ->take(2)
                            ->join('');

                        return '
                            <div class="d-flex align-items-center gap-2">
                                <span class="avatar-img avatar-sm d-flex align-items-center justify-content-center fw-semibold text-white"
                                      style="width:34px;height:34px;border-radius:8px;background:#1D5CA6;font-size:.75rem;">'
                                      . e($initials) . '</span>
                                <div>
                                    <p class="fw-semibold mb-0">' . e($row->full_name) . '</p>
                                    <p class="text-muted small mb-0">' . e($row->email) . '</p>
                                </div>
                            </div>';
                    },
                    'unit_display' => fn ($row) => e($row->unit_name ?? '—'),
                    'status_badge' => function ($row) {
                        $map = [
                            'ativu'     => 'success',
                            'lisensa'   => 'warning',
                            'folga'     => 'info',
                            'inativu'   => 'secondary',
                            'terminadu' => 'danger',
                        ];
                        $cls = $map[$row->status] ?? 'secondary';

                        return '<span class="badge text-bg-' . $cls . '">' . e(ucfirst($row->status)) . '</span>';
                    },
                    'action' => function ($row) use ($user) {
                        $canManage = $user->isManagement(); // xefe/diretor/presidente/conselheiro/admin
                        $canDelete = $user->isAdmin();

                        $buttons = '<div class="d-flex gap-1 justify-content-end">';
                        $buttons .= '<a href="' . route('employees.show', $row->id) . '" class="btn btn-light btn-sm" title="Haree"><i class="bi bi-eye"></i></a>';

                        if ($canManage) {
                            $buttons .= '<a href="' . route('employees.edit', $row->id) . '" class="btn btn-outline-primary btn-sm" title="Edita"><i class="bi bi-pencil"></i></a>';
                        }

                        if ($canDelete) {
                            $buttons .= '
                                <form method="POST" action="' . route('employees.destroy', $row->id) . '" class="d-inline"
                                      onsubmit="return confirm(\'Marka funsionáriu ne\\\'e nu\\\'udar TERMINADU? Konta login sei dizativa mós.\');">
                                    ' . csrf_field() . method_field('DELETE') . '
                                    <button type="submit" class="btn btn-outline-danger btn-sm" title="Dizativa"><i class="bi bi-trash"></i></button>
                                </form>';
                        }

                        return $buttons . '</div>';
                    },
                ],

                rawColumns: ['employee_display', 'status_badge', 'action'],

                searchColumns: [
                    'employee_display' => function ($query, $keyword) {
                        $query->where(function ($q) use ($keyword) {
                            $q->where('full_name', 'ilike', "%{$keyword}%")
                              ->orWhere('email', 'ilike', "%{$keyword}%");
                        });
                    },
                    'unit_display' => fn ($query, $keyword) => $query->where('unit_name', 'ilike', "%{$keyword}%"),
                ],

                editColumns: [
                    'hired_at' => fn ($row) => $row->hired_at?->format('d/m/Y'),
                ],
            );
        });
    }

    /**
     * Export Excel — uza filtru HANESAN ne'ebé ativu iha tabela ohin
     * (departamentu/role/kargu/search), la'ós hotu-hotu funsionáriu.
     */
    public function export(Request $request)
    {
        $query = $this->scopedQuery($request);

        // Search global (se ativu iha tabela) mós aplika ba export
        if ($request->filled('search')) {
            $keyword = $request->search;
            $query->where(function ($q) use ($keyword) {
                $q->where('full_name', 'ilike', "%{$keyword}%")
                  ->orWhere('email', 'ilike', "%{$keyword}%")
                  ->orWhere('unit_name', 'ilike', "%{$keyword}%");
            });
        }

        $filename = 'funcionarios_' . now()->format('Y-m-d_His') . '.xlsx';

        return Excel::download(new EmployeesExport($query), $filename);
    }

    public function show(Employee $employee)
    {
        $user = auth()->user();

        if ($user->isFuncionario() && $employee->id !== $user->employee_id) {
            abort(403, 'Ita-boot só bele haree perfil ita-nia rasik.');
        }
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
        $managers = Employee::where('status', 'ativu')->orderBy('full_name')->get();

        return view('employees.create', compact('roles', 'direcoes', 'departamentos', 'managers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_code'   => 'required|string|max:20|unique:employees,employee_code',
            'full_name'       => 'required|string|max:150',
            'email'           => 'required|email|unique:employees,email',
            'phone'           => 'nullable|string|max:20',
            'birth_date'      => 'nullable|date|before:today',
            'gender'          => 'nullable|in:M,F',
            'address'         => 'nullable|string',
            'position'        => 'required|string|max:100',
            'role_id'         => 'required|exists:roles,id',
            'department_id'   => 'nullable|exists:departamentos,id',
            'direcao_id'      => 'nullable|exists:direcoes,id',
            'manager_id'      => 'nullable|exists:employees,id',
            'monthly_salary'  => 'nullable|numeric|min:0',
            'hired_at'        => 'required|date',
            'no_pmis'         => 'nullable|integer',
            'no_payroll'      => 'nullable|integer',
        ]);

        $employee = Employee::create([...$validated, 'status' => 'ativu']);

        return redirect()->route('employees.show', $employee)->with('status', 'Funsionáriu foun rejistu ho susesu.');
    }

    public function edit(Employee $employee)
    {
        $roles = Role::orderBy('hierarchy_level')->get();
        $direcoes = Direcao::orderBy('name')->get();
        $departamentos = Departamento::orderBy('name')->get();
        $managers = Employee::where('status', 'ativu')->where('id', '!=', $employee->id)->orderBy('full_name')->get();

        return view('employees.edit', compact('employee', 'roles', 'direcoes', 'departamentos', 'managers'));
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'employee_code'   => ['required', 'string', 'max:20', Rule::unique('employees', 'employee_code')->ignore($employee->id)],
            'full_name'       => 'required|string|max:150',
            'email'           => ['required', 'email', Rule::unique('employees', 'email')->ignore($employee->id)],
            'phone'           => 'nullable|string|max:20',
            'birth_date'      => 'nullable|date|before:today',
            'gender'          => 'nullable|in:M,F',
            'address'         => 'nullable|string',
            'position'        => 'required|string|max:100',
            'role_id'         => 'required|exists:roles,id',
            'department_id'   => 'nullable|exists:departamentos,id',
            'direcao_id'      => 'nullable|exists:direcoes,id',
            'manager_id'      => 'nullable|exists:employees,id|different:id',
            'monthly_salary'  => 'nullable|numeric|min:0',
            'hired_at'        => 'required|date',
            'status'          => 'required|in:ativu,lisensa,folga,inativu,terminadu',
            'no_pmis'         => 'nullable|integer',
            'no_payroll'      => 'nullable|integer',
        ]);

        $employee->update($validated);

        return redirect()->route('employees.show', $employee)->with('status', 'Dadus funsionáriu update ho susesu.');
    }

    /**
     * "Delete" mak SOFT-DELETE — muda status ba 'terminadu', la hasai
     * rejistu husi database (mantein istória lisensa/prezensa/audit).
     * Se ita hakarak hasai loloos husi database, uza pgAdmin diretamente
     * ho kuidadu (verifika FK constraint iha leave_requests, users, etc).
     */
    public function destroy(Employee $employee)
    {
        $employee->update(['status' => 'terminadu']);

        // Dizativa mós konta login se iha
        if ($employee->user) {
            $employee->user->update(['is_active' => false]);
        }

        return back()->with('status', 'Funsionáriu "' . $employee->full_name . '" marka nu\'udar terminadu. Konta login (se iha) dizativa mós.');
    }
}
