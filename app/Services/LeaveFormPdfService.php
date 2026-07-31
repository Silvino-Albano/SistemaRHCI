<?php

namespace App\Services;

use App\Models\LeaveRequest;
use Barryvdh\DomPDF\Facade\Pdf;

/**
 * Jera PDF "Formuláriu Lisensa" — 2 PASU aprovasaun obrigatóriu:
 *   Pasu 1: Manager direta funsionáriu nian (Xefe/Diretor/Diretor Ezekutivu)
 *   Pasu 2: Diretor Recursu Umanu (DRH) — sempre obrigatóriu, la'ós opsionál
 *
 * Asinatura kada pasu aparese PROGRESSIVU — bainhira Pasu 1 mak ona aprova
 * (maski Pasu 2 seidauk), asinatura Pasu 1 ona aparese iha PDF.
 */
class LeaveFormPdfService
{
    public function generate(LeaveRequest $leave)
    {
        $employee = $leave->employee;
        $manager = $employee->manager;

        // Buka rejistu aprovasaun kada pasu (husi leave_approvals — istória real)
        $managerApproval = $leave->approvals()
            ->where('approver_id', $manager?->id)
            ->where('decision', 'aprovadu')
            ->latest('decided_at')->first();

        $drhApproval = $leave->approvals()
            ->where('approver_role_code', 'diretor_rh')
            ->where('decision', 'aprovadu')
            ->latest('decided_at')->first();

        $drhApprover = $drhApproval ? \App\Models\Employee::find($drhApproval->approver_id) : null;

        $managerLabel = match ($manager?->role?->code) {
            'xefe_departamento' => 'Xefe Departamentu',
            'diretor'           => 'Diretór Programa',
            'diretor_executivo' => 'Diretor Ezekutivu',
            'presidente'        => 'Prezidente',
            default             => 'Manager',
        };

        $balance = $employee->leaveBalance($leave->leave_type_id);

        $data = [
            'leave'            => $leave,
            'employee'         => $employee,
            'manager'          => $manager,
            'managerLabel'     => $managerLabel,
            'managerApproved'  => (bool) $managerApproval,
            'drhApprover'      => $drhApprover,
            'drhApproved'      => (bool) $drhApproval,
            'balance'          => $balance,
            'isFullyApproved'  => $leave->status === 'aprovadu',
        ];

        $pdf = Pdf::loadView('pdf.leave-form', $data)->setPaper('a4', 'portrait');

        return $pdf->stream('lisensa_' . $employee->employee_code . '_' . $leave->id . '.pdf');
    }
}
