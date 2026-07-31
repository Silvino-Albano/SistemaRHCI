<?php

namespace App\Http\Controllers;

use App\Models\DisciplinaryCase;
use App\Models\DisciplinaryCaseAction;
use App\Models\DisciplinaryDocument;
use App\Models\DisciplinaryInfractionType;
use App\Models\Employee;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DisciplinaryController extends Controller
{
    /**
     * Lista kazu — eskopu tuir role, hanesan padraun LeaveController:
     *   - funcionario            → mesak kazu an-nia rasik
     *   - xefe_departamento      → kazu funsionáriu iha departamentu ne'ebé nia xefia
     *   - diretor                → kazu funsionáriu iha diresaun ne'ebé nia xefia
     *   - drh/diretor_executivo/presidente/conselheiro/fiskal_unico/admin/
     *     funcionario_experiente → hotu-hotu
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $employee = $user->employee;

        $query = DisciplinaryCase::with(['employee', 'infractionType', 'instructor'])->latest('created_at');

        if ($user->isFuncionario()) {
            $query->where('employee_id', $employee->id);
        } elseif ($user->isXefeDepartamento()) {
            $query->whereHas('employee', fn ($e) => $e->where('department_id', $employee->headedDepartmentId()));
        } elseif ($user->isDiretor()) {
            $query->whereHas('employee', fn ($e) => $e->where('direcao_id', $employee->headedDirecaoId()));
        }
        // diretor_rh / diretor_executivo / presidente / conselheiro / fiskal_unico / admin / funcionario_experiente → hotu-hotu

        $cases = $query->paginate(15);

        $infractionTypes = DisciplinaryInfractionType::where('is_active', true)->orderBy('name')->get();

        // Lista funsionáriu ne'ebé bele "reporta" — management deit bele loke kazu,
        // no mesak ba subordinadu iha eskopu sira-nian (admin/DRH/topo = hotu-hotu).
        $employeesForSelect = $this->employeesInScope($user, $employee);

        return view('disciplinary.index', compact('cases', 'infractionTypes', 'employeesForSelect'));
    }

    public function show(Request $request, DisciplinaryCase $case)
    {
        abort_unless($this->canView($request->user(), $case), 403, 'Ita la iha permisaun atu haree kazu ida-ne\'e.');

        $case->load(['employee', 'reportedBy', 'infractionType', 'instructor', 'decidedBy', 'actions.actor', 'documents']);

        return view('disciplinary.show', compact('case'));
    }

    /** Loke kazu disiplinár foun — mesak management (la'ós funcionário komún). */
    public function store(Request $request)
    {
        $user = $request->user();
        $reporter = $user->employee;

        abort_if($user->isFuncionario(), 403, 'Mesak xefia/jestaun mak bele loke prosesu disiplinár.');

        $validated = $request->validate([
            'employee_id'        => 'required|exists:employees,id',
            'infraction_type_id' => 'required|exists:disciplinary_infraction_types,id',
            'description'        => 'required|string|max:2000',
            'opened_date'        => 'nullable|date',
        ]);

        $targetEmployee = Employee::findOrFail($validated['employee_id']);

        abort_unless($this->canReportOn($user, $reporter, $targetEmployee), 403, 'Ita la iha permisaun atu loke kazu ba funsionáriu ida-ne\'e.');

        $case = DB::transaction(function () use ($validated, $targetEmployee, $reporter) {
            $case = DisciplinaryCase::create([
                'case_number'        => DisciplinaryCase::generateCaseNumber(),
                'employee_id'        => $targetEmployee->id,
                'reported_by'        => $reporter?->id,
                'infraction_type_id' => $validated['infraction_type_id'],
                'description'        => $validated['description'],
                'opened_date'        => $validated['opened_date'] ?? today(),
                'status'             => 'aberta',
            ]);

            DisciplinaryCaseAction::create([
                'case_id'     => $case->id,
                'action_type' => 'notificacao',
                'actor_id'    => $reporter?->id,
                'comment'     => 'Kazu rejistadu — notifikasaun inisiál.',
            ]);

            return $case;
        });

        $this->notify($targetEmployee->id, 'Prosesu Disiplinár Rejistadu', "Prosesu disiplinár ({$case->case_number}) rejistadu ba ita-boot. Favor haree detallu iha sistema.", $case->id);
        $this->notifyDrh($case, "Kazu disiplinár foun ({$case->case_number}) rejistadu ba {$targetEmployee->full_name}.");

        return redirect()->route('disciplinary.show', $case)->with('status', "Kazu {$case->case_number} rejistadu ho susesu.");
    }

    /**
     * Aumenta pasu/aksaun (investigasaun, defeza, parecer) ba kazu — la muda
     * desizaun final, mesak rejista istória no bele avansa status.
     */
    public function addAction(Request $request, DisciplinaryCase $case)
    {
        $user = $request->user();
        $actor = $user->employee;

        $validated = $request->validate([
            'action_type' => 'required|in:investigacao,defesa,parecer',
            'comment'     => 'required|string|max:2000',
        ]);

        abort_unless($this->canAddAction($user, $actor, $case, $validated['action_type']), 403, 'Ita la iha permisaun atu halo aksaun ida-ne\'e.');

        DB::transaction(function () use ($validated, $case, $actor) {
            DisciplinaryCaseAction::create([
                'case_id'     => $case->id,
                'action_type' => $validated['action_type'],
                'actor_id'    => $actor?->id,
                'comment'     => $validated['comment'],
            ]);

            $nextStatus = match ($validated['action_type']) {
                'investigacao' => 'em_investigacao',
                'defesa'       => 'defesa_apresentada',
                'parecer'      => 'parecer_drh',
            };

            // La regresa status se ona avansa liu (ez: parecer hafoin decidida)
            if ($case->isOpen()) {
                $case->update(['status' => $nextStatus]);
            }
        });

        return back()->with('status', 'Aksaun rejistadu iha kazu ' . $case->case_number . '.');
    }

    /**
     * Desizaun final — DRH bele decide kazu "leve"/"grave"; kazu "muito_grave"
     * ka sansaun "demissao" presiza Diretor Ezekutivu/Prezidente/Admin.
     */
    public function decide(Request $request, DisciplinaryCase $case)
    {
        $user = $request->user();
        $decider = $user->employee;

        $validated = $request->validate([
            'final_sanction'  => 'required|in:sem_sancao,advertencia_verbal,advertencia_escrita,multa,suspensao,demissao',
            'sanction_detail' => 'nullable|string|max:1000',
        ]);

        abort_unless($this->canDecide($user, $validated['final_sanction']), 403, 'Ita la iha permisaun atu halo desizaun ida-ne\'e.');

        DB::transaction(function () use ($validated, $case, $decider) {
            $case->update([
                'status'          => 'decidida',
                'final_sanction'  => $validated['final_sanction'],
                'sanction_detail' => $validated['sanction_detail'] ?? null,
                'decided_by'      => $decider?->id,
                'decided_at'      => now(),
                'has_appeal'      => false,
            ]);

            DisciplinaryCaseAction::create([
                'case_id'     => $case->id,
                'action_type' => 'decisao',
                'actor_id'    => $decider?->id,
                'comment'     => 'Desizaun final: ' . $case->sanctionLabel() . (isset($validated['sanction_detail']) ? ' — ' . $validated['sanction_detail'] : ''),
            ]);

            // Se sansaun mak demissaun, update status funsionáriu — desizaun
            // sensitivu, la'ós trigger automátiku, tenke liu husi aksaun explísitu ida-ne'e.
            if ($validated['final_sanction'] === 'demissao') {
                $case->employee()->update(['status' => 'terminadu']);
            }
        });

        $this->notify($case->employee_id, 'Desizaun Prosesu Disiplinár', "Kazu {$case->case_number} desidi ona: {$case->sanctionLabel()}.", $case->id);

        // Notifika mós see mak loke kazu (reportedBy) — nia presiza hatene
        // rezultadu, la'ós mesak akuzadu.
        if ($case->reported_by && $case->reported_by !== $decider?->id) {
            $this->notify($case->reported_by, 'Desizaun Kazu Ne\'ebé Ita Loke', "Kazu {$case->case_number} ({$case->employee->full_name}) desidi ona: {$case->sanctionLabel()}.", $case->id);
        }

        return redirect()->route('disciplinary.show', $case)->with('status', 'Desizaun rejistadu ba kazu ' . $case->case_number . '.');
    }

    /** Funsionáriu akuzadu submete rekursu kontra desizaun. */
    public function appeal(Request $request, DisciplinaryCase $case)
    {
        $user = $request->user();
        $employee = $user->employee;

        abort_unless($case->employee_id === $employee?->id, 403, 'Mesak funsionáriu akuzadu mak bele submete rekursu.');
        abort_unless($case->status === 'decidida', 403, 'Kazu ida-ne\'e la iha estajiu ne\'ebé bele submete rekursu.');

        $validated = $request->validate([
            'comment' => 'required|string|max:2000',
        ]);

        DB::transaction(function () use ($validated, $case, $employee) {
            $case->update(['status' => 'recurso', 'has_appeal' => true]);

            DisciplinaryCaseAction::create([
                'case_id'     => $case->id,
                'action_type' => 'recurso',
                'actor_id'    => $employee->id,
                'comment'     => $validated['comment'],
            ]);
        });

        $this->notifyDrh($case, "Funsionáriu {$case->employee->full_name} submete rekursu ba kazu {$case->case_number}.");

        // See mak desidi uluk presiza hatene rekursu ne'e, mesak DRH la sufisiente
        if ($case->decided_by) {
            $this->notify($case->decided_by, 'Rekursu Kontra Ita nia Desizaun', "Funsionáriu {$case->employee->full_name} submete rekursu kontra desizaun ita-boot ba kazu {$case->case_number}.", $case->id);
        }

        return back()->with('status', 'Rekursu submete ona ba kazu ' . $case->case_number . '.');
    }

    /** Taka kazu sein sansaun (ez: investigasaun konfirma laiha falta). */
    public function archive(Request $request, DisciplinaryCase $case)
    {
        $user = $request->user();

        abort_unless($user->isDiretorRH() || $user->isDiretorExecutivo() || $user->isPresidente() || $user->isAdmin(), 403);

        DB::transaction(function () use ($case, $user) {
            $case->update(['status' => 'arquivada']);

            DisciplinaryCaseAction::create([
                'case_id'     => $case->id,
                'action_type' => 'arquivamento',
                'actor_id'    => $user->employee?->id,
                'comment'     => 'Kazu arquivadu sein sansaun.',
            ]);
        });

        $this->notify($case->employee_id, 'Kazu Disiplinár Arquivadu', "Kazu {$case->case_number} arquivadu SEIN sansaun.", $case->id);

        if ($case->reported_by) {
            $this->notify($case->reported_by, 'Kazu Ne\'ebé Ita Loke — Arquivadu', "Kazu {$case->case_number} ({$case->employee->full_name}) arquivadu sein sansaun.", $case->id);
        }

        return redirect()->route('disciplinary.index')->with('status', 'Kazu ' . $case->case_number . ' arquivadu ona.');
    }

    /** Upload dokumentu (notifikasaun eskrita, defeza, relatóriu, desizaun PDF) */
    public function uploadDocument(Request $request, DisciplinaryCase $case)
    {
        $user = $request->user();

        abort_unless($this->canView($user, $case), 403);

        $validated = $request->validate([
            'document_type' => 'required|in:notificacao,defesa,relatorio,decisao,outro',
            'file'          => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        $file = $request->file('file');
        $base64 = base64_encode(file_get_contents($file->getRealPath()));

        DisciplinaryDocument::storeFile(
            $case->id,
            $validated['document_type'],
            $base64,
            $file->getClientOriginalName(),
            $file->getMimeType() ?: 'application/pdf',
            $user->employee?->id
        );

        return back()->with('status', 'Dokumentu upload ho susesu.');
    }

    public function viewDocument(DisciplinaryDocument $document)
    {
        abort_unless($this->canView(auth()->user(), $document->case), 403);

        $row = DB::selectOne("SELECT encode(file_data, 'base64') AS data, mime_type, file_name FROM disciplinary_documents WHERE id = ?", [$document->id]);
        abort_unless($row, 404);

        return response(base64_decode($row->data), 200)
            ->header('Content-Type', $row->mime_type)
            ->header('Content-Disposition', 'inline; filename="' . $row->file_name . '"');
    }

    /* =========================================================
     * AUTHORIZATION HELPERS
     * ========================================================= */

    protected function canView($user, DisciplinaryCase $case): bool
    {
        $employee = $user->employee;

        if ($user->isFuncionario()) {
            return $case->employee_id === $employee?->id;
        }
        if ($user->isXefeDepartamento()) {
            return $case->employee->department_id === $employee->headedDepartmentId();
        }
        if ($user->isDiretor()) {
            return $case->employee->direcao_id === $employee->headedDirecaoId();
        }

        // DRH / Diretor Ezekutivu / Prezidente / Konsellu / Fiskal Único / Admin / Funcionário Experiente
        return $user->isDiretorRH() || $user->isDiretorExecutivo() || $user->isPresidente()
            || $user->isConselheiro() || $user->isFiskalUnico() || $user->isAdmin() || $user->isFuncionarioExperiente();
    }

    protected function canReportOn($user, ?Employee $reporter, Employee $target): bool
    {
        if ($user->isAdmin() || $user->isDiretorRH() || $user->isDiretorExecutivo() || $user->isPresidente() || $user->isFuncionarioExperiente()) {
            return true;
        }
        if ($user->isXefeDepartamento()) {
            return $target->department_id === $reporter?->headedDepartmentId();
        }
        if ($user->isDiretor()) {
            return $target->direcao_id === $reporter?->headedDirecaoId();
        }

        return false;
    }

    protected function canAddAction($user, ?Employee $actor, DisciplinaryCase $case, string $actionType): bool
    {
        if ($user->isAdmin() || $user->isDiretorRH()) {
            return true;
        }
        // Instrutor asinadu bele rejista investigasaun
        if ($actionType === 'investigacao' && $case->instructor_id === $actor?->id) {
            return true;
        }
        // Funsionáriu akuzadu rasik bele apresenta defeza
        if ($actionType === 'defesa' && $case->employee_id === $actor?->id) {
            return true;
        }
        // Xefe/Diretor iha eskopu bele aumenta parecer/investigasaun ba ekipa sira-nian
        if (($user->isXefeDepartamento() || $user->isDiretor()) && $this->canView($user, $case)) {
            return in_array($actionType, ['investigacao', 'parecer'], true);
        }

        return false;
    }

    protected function canDecide($user, string $sanction): bool
    {
        if ($user->isAdmin()) {
            return true;
        }
        // Sansaun boot (demissaun) presiza nível ho'o liu
        if ($sanction === 'demissao') {
            return $user->isDiretorExecutivo() || $user->isPresidente();
        }

        return $user->isDiretorRH() || $user->isDiretorExecutivo() || $user->isPresidente();
    }

    /** Funsionáriu ne'ebé bele hili nu'udar "akuzadu" iha forma loke kazu — tuir eskopu user */
    protected function employeesInScope($user, ?Employee $employee)
    {
        $query = Employee::where('status', 'ativu')->orderBy('full_name');

        if ($user->isXefeDepartamento()) {
            $query->where('department_id', $employee->headedDepartmentId());
        } elseif ($user->isDiretor()) {
            $query->where('direcao_id', $employee->headedDirecaoId());
        }
        // DRH/Diretor Ezekutivu/Prezidente/Admin → hotu-hotu

        return $query->get(['id', 'full_name', 'position']);
    }

    protected function notify(int $recipientId, string $title, string $message, int $caseId): void
    {
        app(\App\Services\NotificationService::class)->send(
            recipientEmployeeId: $recipientId,
            type: 'sistema', // uza valór enum ne'ebé ona existe (evita ALTER TYPE)
            title: $title,
            message: $message,
            relatedTable: 'disciplinary_cases',
            relatedId: $caseId,
        );
    }

    protected function notifyDrh(DisciplinaryCase $case, string $message): void
    {
        $drhEmployees = Employee::whereHas('role', fn ($q) => $q->where('code', 'diretor_rh'))
            ->where('status', 'ativu')->get();

        foreach ($drhEmployees as $drh) {
            $this->notify($drh->id, 'Prosesu Disiplinár', $message, $case->id);
        }
    }
}
