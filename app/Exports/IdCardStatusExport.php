<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class IdCardStatusExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    public function __construct(protected $employees)
    {
    }

    public function collection()
    {
        return collect($this->employees);
    }

    public function headings(): array
    {
        return ['Kódigu', 'Naran', 'Departamentu/Diresaun', 'Iha ID Card?', 'Kódigu Card', 'Data Emisaun', 'Data Validade'];
    }

    public function map($employee): array
    {
        $card = $employee->idCards->first();

        return [
            $employee->employee_code,
            $employee->full_name,
            $employee->department->name ?? $employee->direcao->name ?? '—',
            $card ? 'Sin' : 'Lae',
            $card?->card_number ?? '—',
            $card?->issued_at?->format('d/m/Y') ?? '—',
            $card?->expires_at?->format('d/m/Y') ?? '—',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [1 => ['font' => ['bold' => true]]];
    }
}
