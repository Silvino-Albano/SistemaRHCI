<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PresencaLisensaExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithTitle
{
    public function __construct(protected $report, protected string $month)
    {
    }

    public function collection()
    {
        return collect($this->report);
    }

    public function title(): string
    {
        return 'Prezensa-Lisensa ' . $this->month;
    }

    public function headings(): array
    {
        return [
            'Kódigu', 'Naran', 'Departamentu/Diresaun', 'Loron Servisu',
            'Loron Prezensa', 'Loron Lisensa', 'Loron Falta (la explika)',
            'Loron Atrasadu', 'Loron Sai Sedu', 'Balansu Lisensa Total',
        ];
    }

    public function map($row): array
    {
        $emp = $row['employee'];

        return [
            $emp->employee_code,
            $emp->full_name,
            $emp->department->name ?? $emp->direcao->name ?? '—',
            $row['workdays'],
            $row['present_days'],
            $row['leave_days'],
            $row['absent_days'],
            $row['late_days'] ?? 0,
            $row['early_days'] ?? 0,
            $row['balance_total'],
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [1 => ['font' => ['bold' => true]]];
    }
}
