<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class EmployeesExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    public function __construct(protected $query)
    {
    }

    public function query()
    {
        return $this->query;
    }

    public function headings(): array
    {
        return [
            'Kódigu', 'Naran Kompletu', 'Sexo', 'Email', 'Telefone', 'Role', 'Departamentu/Diresaun',
            'Kargu', 'Grau', 'Escalão', 'Tipu Kontratu', 'Supervisor', 'Status', 'Data Tama', 'No. PMIS', 'No. Payroll',
        ];
    }

    public function map($row): array
    {
        $tipoLabels = ['permanente'=>'Permanente','contratado'=>'Kontratadu','casual'=>'Kazuál','agente_admin_publica'=>'Ajente Adm.'];

        return [
            $row->employee_code,
            $row->full_name,
            $row->gender === 'M' ? 'Mane' : ($row->gender === 'F' ? 'Feto' : '—'),
            $row->email,
            $row->phone,
            $row->role_name,
            $row->unit_name,
            $row->position,
            $row->grade_code ?? '—',
            $row->escalao ?? '—',
            $tipoLabels[$row->employment_type] ?? '—',
            $row->manager_name ?? '—',
            ucfirst($row->status),
            optional($row->hired_at)->format('d/m/Y'),
            $row->no_pmis,
            $row->no_payroll,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
