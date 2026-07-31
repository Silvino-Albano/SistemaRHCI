<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\LeaveApproval;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use Illuminate\Http\Request;

class LeaveController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $employee = $user->employee;

        $query = LeaveRequest::with(['employee', 'leaveType'])->latest('submitted_at');

        if ($user->isFuncionario()) {
            $query->where('employee_id', $employee->id);
        } elseif ($user->isXefeDepartamento()) {
            $query->whereHas('employee', fn ($e) => $e->where('department_id', $employee->headedDepartmentId()));
        } elseif ($user->isDiretor()) {
            $query->whereHas('employee', fn ($e) => $e->where('direcao_id', $employee->headedDirecaoId()));
        }
        // diretor_executivo / diretor_rh / presidente / conselheiro / fiskal_unico / admin → hotu-hotu

        $leaves = $query->paginate(15);
        $leaveTypes = LeaveType::orderBy('name')->get();
        $leaveBalances = $employee?->allLeaveBalances();
        $hasSignature = $employee?->hasSignature() ?? true;

        return view('leaves.index', compact('leaves', 'leaveTypes', 'leaveBalances', 'hasSignature'));
    }

    public function store(Request $request)
    {
        $employee = $request->user()->employee;

        // Verifika asinatura digital antes aseita submissão — formuláriu
        // PDF presiza asinatura funsionáriu, entaun obrigatóriu iha uluk.
        if (! $employee->hasSignature()) {
            return back()->withInput()->withErrors([
                'leave_type_id' => 'Ita seidauk iha asinatura digital rejistadu iha sistema. Favor bá perfil ita-nian → tab "Foto & Asinatura" atu dese/upload asinatura antes submete pedidu lisensa (asinatura presiza aparese iha formuláriu PDF).',
            ]);
        }

        $validated = $request->validate([
            'leave_type_id' => 'required|exists:leave_types,id',
            'start_date'    => 'required|date',
            'end_date'      => 'required|date|after_or_equal:start_date',
            'reason'        => 'required|string|max:500',
        ]);

        $leaveType = LeaveType::findOrFail($validated['leave_type_id']);
        $requestedDays = \Carbon\Carbon::parse($validated['end_date'])->diffInDays($validated['start_date']) + 1;

        $balance = $employee->leaveBalance($leaveType->id);
        if ($balance && $requestedDays > $balance->balance) {
            return back()->withInput()->withErrors([
                'leave_type_id' => "Balansu la sufisiente. Ita hela deit {$balance->balance} loron ba {$leaveType->name} (husu {$requestedDays} loron).",
            ]);
        }

        if (! $employee->manager) {
            return back()->withInput()->withErrors([
                'leave_type_id' => 'Ita seidauk iha "manager" configuradu iha sistema. Favor kontaktu Admin atu seta manager/aprovador ita-nian antes submete pedidu.',
            ]);
        }

        $leave = LeaveRequest::create([
            ...$validated,
            'employee_id'  => $employee->id,
            'status'       => 'pendente_diretor', // Pasu 1: hein manager direta
            'submitted_at' => now(),
        ]);

        $this->notifyManager($leave, $employee);

        return back()->with('status', 'Pedidu lisensa haruka ona ba ' . $employee->manager->full_name . ' (' . $employee->manager->role->name . ') atu aprova.');
    }

    /**
     * Aprovasaun 2 PASU OBRIGATÓRIU:
     *   Pasu 1 (pendente_diretor) → manager direta aprova → sai "pendente_drh"
     *   Pasu 2 (pendente_drh)     → DRH aprova → sai "aprovadu" (final)
     * Kada pasu rai rejistu leave_approvals rasik (asinatura aparese PDF).
     */
    public function approve(Request $request, LeaveRequest $leave)
    {
        $user = $request->user();
        $approverEmployee = $user->employee;

        if ($leave->status === 'pendente_diretor') {
            $isDirectManager = $leave->employee->manager_id === $approverEmployee->id;
            $isOverride = $user->isAdmin();

            if (! $isDirectManager && ! $isOverride) {
                abort(403, "Ita la'ós mak aprovador (manager) ba pedidu ida-ne'e.");
            }

            $leave->update(['status' => 'pendente_drh']);

            LeaveApproval::create([
                'leave_request_id'   => $leave->id,
                'approver_id'        => $approverEmployee->id,
                'approver_role_code' => $user->roleCode(),
                'decision'           => 'aprovadu',
            ]);

            $this->notifyDrh($leave);
            $this->notifyEmployee($leave, 'lisensa_eskalada', 'Pedidu Lisensa Aprova husi Manager',
                $approverEmployee->full_name . ' aprova ona ita nia pedidu lisensa (pasu 1/2) — agora hein aprovasaun DRH (pasu final).');

            return back()->with('status', 'Pedidu aprova ona husi ita nia parte — agora hein aprovasaun DRH (pasu 2/2).');
        }

        if ($leave->status === 'pendente_drh') {
            $isDrh = $user->isDiretorRH() || $user->isAdmin();

            if (! $isDrh) {
                abort(403, 'Mesak Diretor Recursu Umanu (DRH) mak bele aprova pasu final ida-ne\'e.');
            }

            $leave->update(['status' => 'aprovadu', 'decided_at' => now()]);

            LeaveApproval::create([
                'leave_request_id'   => $leave->id,
                'approver_id'        => $approverEmployee->id,
                'approver_role_code' => 'diretor_rh',
                'decision'           => 'aprovadu',
            ]);

            $this->notifyEmployee($leave, 'lisensa_aprovadu', 'Pedidu Lisensa Aprovadu Kompletu',
                'Ita nia pedidu lisensa (' . $leave->leaveType->name . ', ' . $leave->start_date->format('d/m/Y') . '–' . $leave->end_date->format('d/m/Y') . ') aprovadu KOMPLETU (2/2 pasu).');

            return back()->with('status', 'Pedidu lisensa aprovadu KOMPLETU (2/2 pasu) — PDF agora iha asinatura rua-rua.');
        }

        abort(403, 'Pedidu ida-ne\'e la iha estajiu ne\'ebé bele aprova.');
    }

    public function reject(Request $request, LeaveRequest $leave)
    {
        $user = $request->user();
        $approverEmployee = $user->employee;

        if (! in_array($leave->status, ['pendente_diretor', 'pendente_drh'])) {
            abort(403, 'Pedidu ida-ne\'e la iha estajiu ne\'ebé bele rejeita.');
        }

        $isDirectManager = $leave->employee->manager_id === $approverEmployee->id;
        $isDrh = $user->isDiretorRH();
        $isOverride = $user->isAdmin();

        if ($leave->status === 'pendente_diretor' && ! $isDirectManager && ! $isOverride) {
            abort(403, "Ita la'ós mak aprovador ba pedidu ida-ne'e.");
        }
        if ($leave->status === 'pendente_drh' && ! $isDrh && ! $isOverride) {
            abort(403, 'Mesak DRH mak bele rejeita pasu final ida-ne\'e.');
        }

        $leave->update(['status' => 'rejeitadu', 'decided_at' => now()]);

        LeaveApproval::create([
            'leave_request_id'   => $leave->id,
            'approver_id'        => $approverEmployee->id,
            'approver_role_code' => $user->roleCode(),
            'decision'           => 'rejeitadu',
        ]);

        $this->notifyEmployee($leave, 'lisensa_rejeitadu', 'Pedidu Lisensa Rejeitadu',
            'Ita nia pedidu lisensa (' . $leave->leaveType->name . ', ' . $leave->start_date->format('d/m/Y') . '–' . $leave->end_date->format('d/m/Y') . ') rejeita husi ' . $approverEmployee->full_name . '.');

        return back()->with('status', 'Pedidu lisensa rejeita ona.');
    }

    /** Notifika manager direta bainhira funsionáriu submete pedidu lisensa foun */
    protected function notifyManager(LeaveRequest $leave, Employee $employee): void
    {
        if (! $employee->manager) {
            return; // ona validadu iha store(), maibe seguransa dupla
        }

        app(\App\Services\NotificationService::class)->send(
            recipientEmployeeId: $employee->manager->id,
            type: 'lisensa_submete',
            title: 'Pedidu Lisensa Foun — Hein Ita nia Aprovasaun',
            message: $employee->full_name . ' submete pedidu lisensa (' . $leave->start_date->format('d/m/Y') . '–' . $leave->end_date->format('d/m/Y') . ') — hein aprovasaun ita nian (pasu 1/2).',
            relatedTable: 'leave_requests',
            relatedId: $leave->id,
        );
    }

    /** Notifika funsionáriu (autór pedidu) — eskalada/aprovadu/rejeitadu */
    protected function notifyEmployee(LeaveRequest $leave, string $type, string $title, string $message): void
    {
        app(\App\Services\NotificationService::class)->send(
            recipientEmployeeId: $leave->employee_id,
            type: $type,
            title: $title,
            message: $message,
            relatedTable: 'leave_requests',
            relatedId: $leave->id,
        );
    }

    /** Notifika hotu-hotu DRH bainhira pedidu hakat ba pasu 2 */
    protected function notifyDrh(LeaveRequest $leave): void
    {
        $drhEmployeeIds = Employee::whereHas('role', fn ($q) => $q->where('code', 'diretor_rh'))
            ->where('status', 'ativu')->pluck('id')->all();

        app(\App\Services\NotificationService::class)->sendToMany(
            recipientEmployeeIds: $drhEmployeeIds,
            type: 'lisensa_submete', // uza valór enum ne'ebé ona existe (evita ALTER TYPE)
            title: 'Pedidu Lisensa Hein Aprovasaun DRH',
            message: $leave->employee->full_name . ' nia pedidu lisensa aprova ona husi manager, hein aprovasaun DRH (pasu final).',
            relatedTable: 'leave_requests',
            relatedId: $leave->id,
        );
    }

    /** Jera PDF formuláriu lisensa (tuir template papél real) */
    public function pdf(LeaveRequest $leave)
    {
        $leave->load(['employee.role', 'employee.manager.role', 'employee.department', 'employee.direcao', 'leaveType', 'approvals.approver']);

        return app(\App\Services\LeaveFormPdfService::class)->generate($leave);
    }
}
