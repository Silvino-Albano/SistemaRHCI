<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ActivityMonthlyExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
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
        return ['Data', 'Loron', 'Títulu', 'Deskrisaun', 'Ora Hahú', 'Ora Remata', 'Status'];
    }

    public function map($row): array
    {
        return [
            $row->activity_date->format('d/m/Y'),
            $row->activity_date->translatedFormat('l'),
            $row->title,
            $row->description,
            $row->start_time,
            $row->end_time,
            ucfirst($row->status),
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [1 => ['font' => ['bold' => true]]];
    }
}
