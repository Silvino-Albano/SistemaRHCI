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
use App\Services\EmployeeCodeGeneratorService;
class EmployeeController extends Controller
{
    use HandlesDataTableErrors;

    /** Pájina — hatudu shell tabela + dropdown filtru, dadus mai husi data() liu AJAX */
    public function index(Request $request)
    {
        $roles = Role::orderBy('hierarchy_level')->get();
        $departamentos = Departamento::orderBy('name')->get();
        $direcoes = Direcao::orderBy('name')->get();
        $grades = \App\Models\CivilServiceGrade::orderBy('sort_order')->get();

        // Lista kargu (position) distintu — ba dropdown filtru "Kargu"
        $positions = Employee::select('position')->distinct()->orderBy('position')->pluck('position');

        $employmentTypes = [
            'permanente'            => 'Permanente',
            'contratado'            => 'Kontratadu',
            'casual'                => 'Kazuál',
            'agente_admin_publica'  => 'Ajente Adm. Públika',
        ];

        // Estatístika rápidu (kartaun resumu) — tuir eskopu role user nian,
        // MAIBE la afetadu husi filtru dropdown (snapshot jerál, hanesan
        // dashboard cards, la'ós rezultadu tabela ohin).
        $baseScope = $this->scopedQuery(new Request());
        $stats = [
            'total'      => (clone $baseScope)->count(),
            'ativu'      => (clone $baseScope)->where('status', 'ativu')->count(),
            'ausente'    => (clone $baseScope)->whereIn('status', ['lisensa', 'folga'])->count(),
            'naoPermanente' => (clone $baseScope)->whereIn('employment_type', ['contratado', 'casual', 'agente_admin_publica'])->count(),
            'feto'       => (clone $baseScope)->where('gender', 'F')->count(),
            'mane'       => (clone $baseScope)->where('gender', 'M')->count(),
        ];

        return view('employees.index', compact('roles', 'departamentos', 'direcoes', 'positions', 'grades', 'employmentTypes', 'stats'));
    }

    /**
     * Aplika filtru komún (departamentu, role, kargu) + scope tuir role
     * user login nian. Reutilizadu husi data() no export().
     */
    protected function scopedQuery(Request $request)
    {
        $user = auth()->user();

        $query = EmployeeDirectory::query();

        // Scope tuir role user login nian (la bele hasai/kontorna)
        if ($user->isXefeDepartamento()) {
            $query->where('department_id', $user->employee->headedDepartmentId());
        } elseif ($user->isDiretor()) {
            $query->where('direcao_id', $user->employee->headedDirecaoId());
        } elseif ($user->isFuncionario()) {
            $query->where('id', $user->employee_id);
        }
        // diretor_rh / presidente / conselheiro / fiskal_unico / admin → hotu-hotu (laiha filtru scope)

        // Filtru adisionál husi dropdown (aplika iha SIMA scope leten,
        // entaun user la bele "hasai" restrisaun sira-nian rasik)
        $query->when($request->filled('department_id'), fn ($q) => $q->where('department_id', $request->department_id));
        $query->when($request->filled('role_id'), fn ($q) => $q->where('role_id', $request->role_id));
        $query->when($request->filled('position'), fn ($q) => $q->where('position', $request->position));
        $query->when($request->filled('status'), fn ($q) => $q->where('status', $request->status));
        $query->when($request->filled('direcao_name'), fn ($q) => $q->where('direcao_name', $request->direcao_name));
        $query->when($request->filled('department_name'), fn ($q) => $q->where('department_name', $request->department_name));
        $query->when($request->filled('employment_type'), fn ($q) => $q->where('employment_type', $request->employment_type));
        $query->when($request->filled('grade_code'), fn ($q) => $q->where('grade_code', $request->grade_code));
        $query->when($request->filled('gender'), fn ($q) => $q->where('gender', $request->gender));
        $query->when($request->filled('hired_from'), fn ($q) => $q->whereDate('hired_at', '>=', $request->hired_from));
        $query->when($request->filled('hired_to'), fn ($q) => $q->whereDate('hired_at', '<=', $request->hired_to));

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
                'avatar' => function ($row) {
                    $initials = collect(explode(' ', trim($row->full_name)))->map(fn ($p) => mb_substr($p, 0, 1))->take(2)->implode('');
                    if ($row->photo_url) {
                        return '<img src="' . e($row->photo_url) . '" class="avatar-thumb" alt="">';
                    }
                    return '<span class="avatar-initials">' . e(mb_strtoupper($initials)) . '</span>';
                },
                'employee_code' => fn ($row) => e($row->employee_code),
                'full_name'     => fn ($row) => '<div class="fw-semibold">' . e($row->full_name) . '</div><div class="text-muted small">' . e($row->position) . '</div>',
                'gender_display' => fn ($row) => $row->gender === 'M' ? 'Mane' : ($row->gender === 'F' ? 'Feto' : '—'),
                'grade_display' => fn ($row) => $row->grade_code ? ('Grau ' . e($row->grade_code) . ($row->escalao ? ' / Esc. ' . e($row->escalao) : '')) : '—',
                'direcao_name'  => fn ($row) => e($row->direcao_name ?? '—'),
                'department_name' => fn ($row) => e($row->department_name ?? '—'),
                'manager_name'  => fn ($row) => e($row->manager_name ?? '—'),
                'no_payroll'    => fn ($row) => $row->no_payroll ?? '—',
                'tipo_display'  => function ($row) {
                    $labels = ['permanente'=>'Permanente','contratado'=>'Kontratadu','casual'=>'Kazuál','agente_admin_publica'=>'Ajente Adm.'];
                    return e($labels[$row->employment_type] ?? '—');
                },
                'hired_display' => fn ($row) => $row->hired_at ? \Carbon\Carbon::parse($row->hired_at)->format('d/m/Y') : '—',
                'tenure_display' => function ($row) {
                    if (! $row->hired_at) return '—';
                    $diff = \Carbon\Carbon::parse($row->hired_at)->diff(now());
                    return $diff->y > 0 ? "{$diff->y} tinan {$diff->m} fulan" : "{$diff->m} fulan";
                },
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
                    $canManage = $user->isManagement() || $user->isFuncionarioExperiente();
                    $canDelete = $user->isAdmin() || $user->isFuncionarioExperiente();

                    $buttons = '<div class="d-flex gap-1 justify-content-end">';
                    $buttons .= '<a href="' . route('employees.show', $row->id) . '" class="btn btn-light btn-sm" title="Haree"><i class="bi bi-eye"></i></a>';

                    if ($canManage) {
                        $buttons .= '<a href="' . route('employees.edit', $row->id) . '" class="btn btn-outline-primary btn-sm" title="Edita"><i class="bi bi-pencil"></i></a>';
                    }

                    if ($canDelete) {
                        $buttons .= '
                            <form method="POST" action="' . route('employees.destroy', $row->id) . '" class="d-inline js-confirm-delete"
                                  data-confirm-title="Marka nu\'udar Terminadu?"
                                  data-confirm-message="Funsionáriu \'' . e($row->full_name) . '\' sei marka TERMINADU. Konta login sei dizativa mós."
                                  data-confirm-button="Sin, marka terminadu">
                                ' . csrf_field() . method_field('DELETE') . '
                                <button type="submit" class="btn btn-outline-danger btn-sm" title="Dizativa"><i class="bi bi-trash"></i></button>
                            </form>';
                    }

                    return $buttons . '</div>';
                },
            ],

            rawColumns: ['avatar', 'full_name', 'status_badge', 'action'],

            // ⚠️ FOUN — ida-ne'e mak fix real. Kada kolona ne'ebé hatudu
            // TESTU TRADUZIDU (la'ós valór raw database) presiza lójika
            // buka rasik, ne'ebé "traduz" testu buka fila-fali ba valór raw.
            searchColumns: [

                // Naran + Kargu + Kódigu — buka liu 3 kolona hamutuk (OR)
                'full_name' => function ($query, $keyword) {
                    $query->where(function ($q) use ($keyword) {
                        $q->where('full_name', 'ilike', "%{$keyword}%")
                          ->orWhere('position', 'ilike', "%{$keyword}%")
                          ->orWhere('employee_code', 'ilike', "%{$keyword}%");
                    });
                },

                // Sexo — "Mane"/"Feto" traduz ba M/F antes buka
                'gender' => function ($query, $keyword) {
                    $term = mb_strtolower(trim($keyword));
                    $map = ['mane' => 'M', 'feto' => 'F', 'm' => 'M', 'f' => 'F'];
                    if (isset($map[$term])) {
                        $query->where('gender', $map[$term]);
                    } else {
                        $query->where('gender', 'ilike', "%{$keyword}%");
                    }
                },

                // Tipu Kontratu — "Kontratadu"/"Kazuál"/etc traduz ba valór raw
                'employment_type' => function ($query, $keyword) {
                    $term = mb_strtolower(trim($keyword));
                    $map = [
                        'permanente' => 'permanente',
                        'kontratadu' => 'contratado',
                        'contratado' => 'contratado',
                        'kazual'     => 'casual',
                        'kazuál'     => 'casual',
                        'casual'     => 'casual',
                        'ajente adm.' => 'agente_admin_publica',
                        'ajente'      => 'agente_admin_publica',
                    ];
                    if (isset($map[$term])) {
                        $query->where('employment_type', $map[$term]);
                    } else {
                        $query->where('employment_type', 'ilike', "%{$keyword}%");
                    }
                },

                // Status — buka direta (valór raw hanesan testu hatudu, mesak
                // 'ucfirst' ba display, entaun 'ilike' kontinua funciona ba
                // maioria caso, mas favor konfirma "Iha Lisensa" vs "lisensa")
                'status' => function ($query, $keyword) {
                    $term = mb_strtolower(trim($keyword));
                    $map = [
                        'iha lisensa' => 'lisensa',
                        'lisensa'     => 'lisensa',
                        'ativu'       => 'ativu',
                        'folga'       => 'folga',
                        'inativu'     => 'inativu',
                        'terminadu'   => 'terminadu',
                    ];
                    if (isset($map[$term])) {
                        $query->where('status', $map[$term]);
                    } else {
                        $query->where('status', 'ilike', "%{$keyword}%");
                    }
                },

                // Grau — hasai prefixu "Grau " antes buka (ez: "Grau 5" → "5")
                'grade_code' => function ($query, $keyword) {
                    $term = preg_replace('/^grau\s*/i', '', trim($keyword));
                    $query->where('grade_code', 'ilike', "%{$term}%");
                },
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

    /**
     * Export PDF — tuir padrão relatóriu (logo+header), mesmu filtru
     * ativu iha tabela ohin.
     */
    public function exportPdf(Request $request)
    {
        $query = $this->scopedQuery($request);

        if ($request->filled('search')) {
            $keyword = $request->search;
            $query->where(function ($q) use ($keyword) {
                $q->where('full_name', 'ilike', "%{$keyword}%")
                  ->orWhere('email', 'ilike', "%{$keyword}%")
                  ->orWhere('unit_name', 'ilike', "%{$keyword}%");
            });
        }

        $employees = $query->orderBy('full_name')->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.employees-list', [
            'employees' => $employees,
            'filters'   => $request->only(['department_id', 'direcao_id', 'status', 'search']),
        ])->setPaper('a4', 'landscape');

        return $pdf->stream('lista_funcionarios_' . now()->format('Y-m-d_His') . '.pdf');
    }

    public function show(Employee $employee)
    {
        $user = auth()->user();

        if ($user->isFuncionario() && $employee->id !== $user->employee_id) {
            abort(403, 'Ita-boot só bele haree perfil ita-nia rasik.');
        }
        if ($user->isXefeDepartamento() && $employee->department_id !== $user->employee->headedDepartmentId()) {
            abort(403, 'Ita-boot só bele haree funsionáriu iha departamentu ita-nian.');
        }
        if ($user->isDiretor() && $employee->direcao_id !== $user->employee->headedDirecaoId()) {
            abort(403, 'Ita-boot só bele haree funsionáriu iha diresaun ita-nian.');
        }

        $activityRating = app(\App\Services\ActivityStatsService::class)->monthlyCompletionForEmployee($employee, 6);
        $grades = \App\Models\CivilServiceGrade::orderBy('sort_order')->get();

        return view('employees.show', compact('employee', 'activityRating', 'grades'));
    }

    /**
     * AJAX — karega konteúdu tab ida-ida husi file partial rasik
     * (resources/views/employees/tabs/*.blade.php). Permite refresh
     * mantein tab atuál liu URL "?tab=xxx".
     */
    public function tabContent(Request $request, Employee $employee, string $tab)
    {
        $user = $request->user();

        if ($user->isFuncionario() && $employee->id !== $user->employee_id) {
            abort(403);
        }
        if ($user->isXefeDepartamento() && $employee->department_id !== $user->employee->headedDepartmentId()) {
            abort(403);
        }
        if ($user->isDiretor() && $employee->direcao_id !== $user->employee->headedDirecaoId()) {
            abort(403);
        }

        $allowedTabs = ['identificacao', 'grau', 'posicao', 'habilitasaun', 'foto-asinatura', 'documentos', 'atividade-diaria', 'prezensa', 'avaliasaun-dezempenho'];
        abort_unless(in_array($tab, $allowedTabs), 404);

        $data = ['employee' => $employee];

        if ($tab === 'grau') {
            $data['grades'] = \App\Models\CivilServiceGrade::orderBy('sort_order')->get();
        }

        if ($tab === 'posicao') {
            $data['roles'] = \App\Models\Role::orderBy('hierarchy_level')->get();
            $data['direcoes'] = \App\Models\Direcao::orderBy('name')->get();
            $data['departamentos'] = \App\Models\Departamento::orderBy('name')->get();
        }

        if ($tab === 'atividade-diaria') {
            $month = $request->month ?? now()->format('Y-m');
            [$year, $monthNum] = explode('-', $month);

            $data['month'] = $month;
            $data['calendar'] = app(\App\Services\ActivityCalendarService::class)->build($employee->id, $year, $monthNum);
        }

        if ($tab === 'prezensa') {
            $month = $request->month ?? now()->format('Y-m');
            [$year, $monthNum] = explode('-', $month);

            $calendarService = app(\App\Services\AttendanceCalendarService::class);
            $data['month'] = $month;
            $data['calendar'] = $calendarService->build($employee->id, $year, $monthNum);
            $data['trend'] = $calendarService->monthlyRateTrend($employee->id, 6);
        }

        if ($tab === 'avaliasaun-dezempenho') {
            $service = app(\App\Services\PerformanceEvaluationService::class);
            $data['history'] = $service->history($employee);
            $data['factorSet'] = $service->factorSetForEmployee($employee);
            $data['factors'] = \App\Models\PerformanceEvaluationFactor::forSet($data['factorSet']);
            $data['config'] = $service->getConfig();
            $data['canEvaluate'] = ! $request->user()->isFuncionario();
        }

        return view("employees.tabs.{$tab}", $data);
    }

    /** Permissaun atu edita perfil funsionáriu ida-ne'e (an-rasik ka management) */
    protected function canEditProfile(Employee $employee): bool
    {
        $user = auth()->user();

        return $employee->id === $user->employee_id || $user->isManagement() || $user->isFuncionarioExperiente();
    }

    public function updateGrade(Request $request, Employee $employee)
    {
        abort_unless($this->canEditProfile($employee), 403);

        $validated = $request->validate([
            'grade_code' => 'required|exists:civil_service_grades,code',
            'escalao'    => 'required|integer|min:1|max:7',
            'reason'     => 'nullable|string|max:255',
        ]);

        // Regra: contratado/casual/agente admin. públika SO bele escalão 1
        if (! $employee->canProgressEscalao() && (int) $validated['escalao'] !== 1) {
            return back()->withErrors([
                'escalao' => 'Funsionáriu tipu "' . $employee->employmentTypeLabel() . '" mesak bele iha escalão 1 — só funsionáriu PERMANENTE bele muda escalão.',
            ])->withInput();
        }

        $employee->changeGrade(
            $validated['grade_code'],
            (int) $validated['escalao'],
            $validated['reason'] ?? null,
            auth()->user()->employee_id
        );

        return redirect(route('employees.show', $employee) . '?tab=grau')->with('status', 'Grau/Escalão update ona — istória rai automátiku.');
    }

    public function updatePosition(Request $request, Employee $employee)
    {
        abort_unless($this->canEditProfile($employee), 403);

        $validated = $request->validate([
            'position'      => 'required|string|max:100',
            'role_id'       => 'nullable|exists:roles,id',
            'department_id' => 'nullable|exists:departamentos,id',
            'direcao_id'    => 'nullable|exists:direcoes,id',
            'reason'        => 'nullable|string|max:255',
        ]);

        $employee->changePosition(
            $validated['position'],
            $validated['role_id'] ?? null,
            $validated['department_id'] ?? null,
            $validated['direcao_id'] ?? null,
            $validated['reason'] ?? null,
            auth()->user()->employee_id
        );

        return redirect(route('employees.show', $employee) . '?tab=posicao')->with('status', 'Pozisaun update ona — istória rai automátiku.');
    }

    public function storeEducation(Request $request, Employee $employee)
    {
        abort_unless($this->canEditProfile($employee), 403);

        $validated = $request->validate([
            'level'           => 'required|string|max:60',
            'institution'     => 'required|string|max:150',
            'course'          => 'nullable|string|max:150',
            'graduation_year' => 'nullable|integer|min:1950|max:' . (date('Y') + 1),
        ]);

        $employee->educations()->create($validated);

        return redirect(route('employees.show', $employee) . '?tab=habilitasaun')->with('status', 'Habilitasaun akadémika aumenta ona.');
    }

    public function destroyEducation(Employee $employee, \App\Models\EmployeeEducation $education)
    {
        abort_unless($this->canEditProfile($employee), 403);
        abort_unless($education->employee_id === $employee->id, 404);

        $education->delete();

        return redirect(route('employees.show', $employee) . '?tab=habilitasaun')->with('status', 'Habilitasaun akadémika hasai ona.');
    }

    public function updatePhoto(Request $request, Employee $employee)
    {
        abort_unless($this->canEditProfile($employee), 403);

        $request->validate([
            'photo_data' => 'required|string', // base64 husi webcam capture
        ]);

        $imageData = $request->input('photo_data');
        preg_match('#^data:(image/\w+);base64,#i', $imageData, $matches);
        $mimeType = $matches[1] ?? 'image/png';
        $base64 = preg_replace('#^data:image/\w+;base64,#i', '', $imageData);

        $employee->savePhotoBase64($base64, $mimeType);

        return redirect(route('employees.show', $employee) . '?tab=foto-asinatura')->with('status', 'Foto funsionáriu update ona.');
    }

    public function updateSignature(Request $request, Employee $employee)
    {
        abort_unless($this->canEditProfile($employee), 403);

        $request->validate([
            'signature_data' => 'required|string', // base64 husi signature_pad
        ]);

        $imageData = $request->input('signature_data');
        preg_match('#^data:(image/\w+);base64,#i', $imageData, $matches);
        $mimeType = $matches[1] ?? 'image/png';
        $base64 = preg_replace('#^data:image/\w+;base64,#i', '', $imageData);

        $employee->saveSignatureBase64($base64, $mimeType);

        return redirect(route('employees.show', $employee) . '?tab=foto-asinatura')->with('status', 'Asinatura digital update ona.');
    }

    public function create()
    {
        $roles = Role::orderBy('hierarchy_level')->get();
        $direcoes = Direcao::orderBy('name')->get();
        $departamentos = Departamento::orderBy('name')->get();
        $managers = Employee::where('status', 'ativu')->orderBy('full_name')->get();

        return view('employees.create', compact('roles', 'direcoes', 'departamentos', 'managers'));
    }

   public function store(Request $request, EmployeeCodeGeneratorService $codeGenerator)
{
    $validated = $request->validate([
        // ⚠️ 'employee_code' HASAI husi validação — sistema jera automátiku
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
        'employment_type' => 'required|in:permanente,contratado,casual,agente_admin_publica',
        'nu_bi'           => 'nullable|string|max:30|unique:employees,nu_bi',
        'nu_eleitoral'    => 'nullable|string|max:30|unique:employees,nu_eleitoral',
        'passport_number' => 'nullable|string|max:30|unique:employees,passport_number',
        'sigapnet_number' => 'nullable|string|max:30',
        'fingerprint_id'  => 'nullable|string|max:50|unique:employees,fingerprint_id',
        'no_pmis'         => 'nullable|integer',
        'no_payroll'      => 'nullable|integer',
    ]);

    // ⚠️ Jera Kódigu Funsionáriu AUTOMÁTIKU (seguru — parameterized queries
    // + sanitizasaun input, haree EmployeeCodeGeneratorService.php)
    $validated['employee_code'] = $codeGenerator->generate(
        $validated['nu_eleitoral'] ?? null,
        $validated['hired_at']
    );

    $employee = Employee::create([...$validated, 'status' => 'ativu']);

    return redirect()->route('employees.show', $employee)->with('status', 'Funsionáriu foun rejistu ho susesu — Kódigu: ' . $employee->employee_code);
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
            'employment_type' => 'required|in:permanente,contratado,casual,agente_admin_publica',
            'status'          => 'required|in:ativu,lisensa,folga,inativu,terminadu',
            'nu_bi'           => ['nullable','string','max:30', \Illuminate\Validation\Rule::unique('employees','nu_bi')->ignore($employee->id)],
            'nu_eleitoral'    => ['nullable','string','max:30', \Illuminate\Validation\Rule::unique('employees','nu_eleitoral')->ignore($employee->id)],
            'passport_number' => ['nullable','string','max:30', \Illuminate\Validation\Rule::unique('employees','passport_number')->ignore($employee->id)],
            'sigapnet_number' => 'nullable|string|max:30',
            'fingerprint_id'  => ['nullable','string','max:50', \Illuminate\Validation\Rule::unique('employees','fingerprint_id')->ignore($employee->id)],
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
