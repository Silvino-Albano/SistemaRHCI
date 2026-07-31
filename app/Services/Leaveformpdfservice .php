<?php

namespace App\Services;

use App\Models\LeaveRequest;
use Barryvdh\DomPDF\Facade\Pdf;

/**
 * Jera PDF "Formuláriu Lisensa" tuir formatu papél real Conselho de
 * Imprensa nian. Label seksaun aprovasaun muda automátikamente tuir
 * role funcionáriu ne'ebé submete pedidu — hanesan 5 formatu papél
 * ne'ebé ita fó ba hau:
 *
 *   funcionario (iha xefe)      → Xefe Departamentu → Ofisiál RH → DRH
 *   funcionario (laiha xefe)    → Diretór Programa   → Ofisiál RH → DRH
 *   xefe_departamento           → Diretór Programa   → DRH
 *   diretor                     → DRH                → DE (Prezidente)
 *   fiskal_unico                → DRH                → PR (Prezidente)
 *
 * NOTA: mesak block ne'ebé loloos "aprovador sistema" (employee.manager)
 * mak automátikamente hetan asinatura digital — block seluk hela mamuk
 * ba asinatura manuál (hanesan formatu papél orijinál).
 */
class LeaveFormPdfService
{
    public function generate(LeaveRequest $leave)
    {
        $employee = $leave->employee;
        $approver = $employee->manager; // "aprovador sistema" — mak sasin husi employee.manager_id
        $roleCode = $employee->role->code;

        $chain = $this->approvalChain($roleCode, $employee);

        $balance = $employee->leaveBalance($leave->leave_type_id);

        $data = [
            'leave'       => $leave,
            'employee'    => $employee,
            'approver'    => $approver,
            'chain'       => $chain,
            'balance'     => $balance,
            'formTitle'   => $this->formTitle($roleCode),
            'isApproved'  => $leave->status === 'aprovadu',
        ];

        $pdf = Pdf::loadView('pdf.leave-form', $data)->setPaper('a4', 'portrait');

        return $pdf->stream('lisensa_' . $employee->employee_code . '_' . $leave->id . '.pdf');
    }

    protected function formTitle(string $roleCode): string
    {
        return match ($roleCode) {
            'diretor'      => 'Formuláriu Diretor/a',
            'fiskal_unico' => 'Formuláriu Fiskal Único',
            'xefe_departamento' => 'Formuláriu Xefe Departamentu',
            default        => 'Formuláriu Lisensa — Staff',
        };
    }

    /**
     * Retorna array ordenadu husi block aprovasaun: ['label' => ..., 'is_system_approver' => bool]
     * "is_system_approver" = true ba block ne'ebé match ho employee.manager (aprovador digital).
     */
    protected function approvalChain(string $roleCode, $employee): array
    {
        return match ($roleCode) {
            'diretor' => [
                ['label' => 'Ofisiál Rekursu Umanu', 'is_system_approver' => false],
                ['label' => 'DRH', 'is_system_approver' => false],
                ['label' => 'DE (Prezidente)', 'is_system_approver' => true],
            ],
            'fiskal_unico' => [
                ['label' => 'Ofisiál Rekursu Umanu', 'is_system_approver' => false],
                ['label' => 'DRH', 'is_system_approver' => false],
                ['label' => 'PR (Prezidente)', 'is_system_approver' => true],
            ],
            'xefe_departamento' => [
                ['label' => 'Diretór Programa', 'is_system_approver' => true],
                ['label' => 'DRH', 'is_system_approver' => false],
            ],
            default => [ // funcionario
                [
                    'label' => $employee->manager?->role?->code === 'xefe_departamento' ? 'Xefe Departamentu' : 'Diretór Programa',
                    'is_system_approver' => true,
                ],
                ['label' => 'Ofisiál Rekursu Umanu', 'is_system_approver' => false],
                ['label' => 'DRH', 'is_system_approver' => false],
            ],
        };
    }
}