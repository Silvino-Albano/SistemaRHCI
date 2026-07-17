<?php

namespace App\Http\Controllers;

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
            // Funsionáriu haree pedidu an-rasik deit
            $query->where('employee_id', $employee->id);
        } elseif ($user->isXefeDepartamento()) {
            // Xefe departamentu haree pedidu funsionáriu iha departamentu nia okos
            $query->whereHas('employee', fn ($e) => $e->where('department_id', $employee->department_id));
        } elseif ($user->isDiretor()) {
            // Diretór haree pedidu funsionáriu iha diresaun nia okos
            $query->whereHas('employee', fn ($e) => $e->where('direcao_id', $employee->direcao_id));
        }
        // presidente / conselheiro / admin haree HOTU-HOTU (laiha filtru adisionál)

        $leaves = $query->paginate(15);

        $leaveTypes = LeaveType::orderBy('name')->get();

        return view('leaves.index', compact('leaves', 'leaveTypes'));
    }

    public function create()
    {
        $leaveTypes = LeaveType::orderBy('name')->get();

        return view('leaves.create', compact('leaveTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'leave_type_id' => 'required|exists:leave_types,id',
            'start_date'    => 'required|date',
            'end_date'      => 'required|date|after_or_equal:start_date',
            'reason'        => 'required|string|max:500',
        ]);

        LeaveRequest::create([
            ...$validated,
            'employee_id'  => $request->user()->employee_id,
            'status'       => 'pendente_diretor', // eskalasaun automátiku (trigger) sei kobre restu
            'submitted_at' => now(),
        ]);

        return back()->with('status', 'Pedidu lisensa haruka ona, hein aprovasaun diretór.');
    }

    /**
     * Aprova pedidu — lójika:
     *  - Diretór aprova 'pendente_diretor' → se leave_type presiza aprovasaun
     *    prezidente, muda ba 'pendente_prezidente'; se lae, 'aprovadu' diretamente.
     *  - Prezidente aprova 'pendente_prezidente' → 'aprovadu'.
     */
    public function approve(Request $request, LeaveRequest $leave)
    {
        $user = $request->user();
        $approverEmployeeId = $user->employee_id;

        if ($leave->status === 'pendente_diretor' && $user->isDiretor()) {
            $needsPresident = $leave->leaveType->requires_president_approval;

            $leave->status = $needsPresident ? 'pendente_prezidente' : 'aprovadu';
            $leave->decided_at = $needsPresident ? null : now();
            $leave->save();

            LeaveApproval::create([
                'leave_request_id'   => $leave->id,
                'approver_id'        => $approverEmployeeId,
                'approver_role_code' => 'diretor',
                'decision'           => 'aprovadu',
            ]);
        } elseif ($leave->status === 'pendente_prezidente' && $user->isPresidente()) {
            $leave->status = 'aprovadu';
            $leave->decided_at = now();
            $leave->save();

            LeaveApproval::create([
                'leave_request_id'   => $leave->id,
                'approver_id'        => $approverEmployeeId,
                'approver_role_code' => 'presidente',
                'decision'           => 'aprovadu',
            ]);
        } else {
            abort(403, 'Ita la iha permisaun ka pedidu ne\'e la iha estajiu ne\'ebé ita bele aprova.');
        }

        return back()->with('status', 'Pedidu lisensa aprova ona.');
    }

    public function reject(Request $request, LeaveRequest $leave)
    {
        $user = $request->user();
        $approverEmployeeId = $user->employee_id;

        $canReject = ($leave->status === 'pendente_diretor' && $user->isDiretor())
            || ($leave->status === 'pendente_prezidente' && $user->isPresidente());

        if (! $canReject) {
            abort(403, 'Ita la iha permisaun ka pedidu ne\'e la iha estajiu ne\'ebé ita bele rejeita.');
        }

        $approverRole = $user->isDiretor() ? 'diretor' : 'presidente';

        $leave->update(['status' => 'rejeitadu', 'decided_at' => now()]);

        LeaveApproval::create([
            'leave_request_id'   => $leave->id,
            'approver_id'        => $approverEmployeeId,
            'approver_role_code' => $approverRole,
            'decision'           => 'rejeitadu',
        ]);

        return back()->with('status', 'Pedidu lisensa rejeita ona.');
    }
}
