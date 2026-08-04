<?php

namespace App\Exports;

use App\Services\AttendanceClassifierService;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AttendanceMonthlyExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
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
        return ['Data', 'Loron', 'Sesaun', 'Ora', 'Atrasadu?', 'Sai Sedu?', 'Oras Extra?'];
    }

    public function map($row): array
    {
        $classifier = app(AttendanceClassifierService::class);

        return [
            $row->scanned_at->format('d/m/Y'),
            $row->scanned_at->translatedFormat('l'),
            $classifier->sessionLabelText($row->session_label),
            $row->scanned_at->format('H:i:s'),
            $row->is_late ? 'Sin' : '—',
            $row->is_early_leave ? 'Sin' : '—',
            $row->is_overtime ? 'Sin' : '—',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [1 => ['font' => ['bold' => true]]];
    }
}
