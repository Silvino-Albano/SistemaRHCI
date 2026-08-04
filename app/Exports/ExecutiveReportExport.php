<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ExecutiveReportExport implements WithMultipleSheets
{
    public function __construct(protected array $data, protected string $month)
    {
    }

    public function sheets(): array
    {
        return [
            new ExecOverviewSheet($this->data, $this->month),
            new ExecLeaveSheet($this->data),
            new ExecAttendanceActivitySheet($this->data),
            new ExecDisciplinarySheet($this->data),
        ];
    }
}

class ExecOverviewSheet implements FromArray, WithTitle, WithHeadings, ShouldAutoSize, WithStyles
{
    public function __construct(protected array $data, protected string $month)
    {
    }

    public function title(): string
    {
        return 'Rezumu Jerál';
    }

    public function headings(): array
    {
        return ['Indikadór', 'Valór'];
    }

    public function array(): array
    {
        $d = $this->data;
        $rows = [
            ['Períodu', $this->month],
            ['Total Funsionáriu Ativu', $d['overview']['total_ativu']],
            ['Iha Lisensa', $d['overview']['total_lisensa']],
            ['Iha Folga', $d['overview']['total_folga']],
            ['Inativu', $d['overview']['total_inativu']],
            ['Terminadu', $d['overview']['total_terminadu']],
            ['', ''],
            ['— Tuir Tipu Kontratu —', ''],
        ];
        $labels = ['permanente'=>'Permanente','contratado'=>'Kontratadu','casual'=>'Kazuál','agente_admin_publica'=>'Ajente Adm. Públika'];
        foreach ($d['byEmploymentType'] as $type => $total) {
            $rows[] = [$labels[$type] ?? $type, $total];
        }
        $rows[] = ['', ''];
        $rows[] = ['— Tuir Jéneru —', ''];
        foreach ($d['byGender'] as $g => $total) {
            $rows[] = [$g === 'M' ? 'Mane' : 'Feto', $total];
        }
        $rows[] = ['', ''];
        $rows[] = ['— Tuir Diresaun —', ''];
        foreach ($d['byDirecao'] as $row) {
            $rows[] = [$row->direcao->name ?? '—', $row->total];
        }
        $rows[] = ['', ''];
        $rows[] = ['— Tuir Grau —', ''];
        foreach ($d['byGrade'] as $row) {
            $rows[] = ['Grau ' . $row->grade_code, $row->total];
        }
        $rows[] = ['', ''];
        $rows[] = ['Admissaun Foun (Tinan ' . $d['year'] . ')', $d['hiredThisYear']];
        $rows[] = ['Terminadu (Tinan ' . $d['year'] . ')', $d['terminatedThisYear']];

        return $rows;
    }

    public function styles(Worksheet $sheet): array
    {
        return [1 => ['font' => ['bold' => true]]];
    }
}

class ExecLeaveSheet implements FromArray, WithTitle, WithHeadings, ShouldAutoSize, WithStyles
{
    public function __construct(protected array $data)
    {
    }

    public function title(): string
    {
        return 'Lisensa';
    }

    public function headings(): array
    {
        return ['Indikadór', 'Valór'];
    }

    public function array(): array
    {
        $d = $this->data;
        $rows = [
            ['Total Submetidu', $d['leaveStats']['total_submetidu']],
            ['Aprovadu', $d['leaveStats']['total_aprovadu']],
            ['Rejeitadu', $d['leaveStats']['total_rejeitadu']],
            ['Hein Aprovasaun', $d['leaveStats']['total_pendente']],
            ['', ''],
            ['— Tuir Tipu Lisensa —', ''],
        ];
        foreach ($d['byLeaveType'] as $row) {
            $rows[] = [$row->name, $row->total];
        }

        return $rows;
    }

    public function styles(Worksheet $sheet): array
    {
        return [1 => ['font' => ['bold' => true]]];
    }
}

class ExecAttendanceActivitySheet implements FromArray, WithTitle, WithHeadings, ShouldAutoSize, WithStyles
{
    public function __construct(protected array $data)
    {
    }

    public function title(): string
    {
        return 'Prezensa & Atividade';
    }

    public function headings(): array
    {
        return ['Indikadór', 'Valór'];
    }

    public function array(): array
    {
        $d = $this->data;

        return [
            ['Total Scan Prezensa', $d['attendanceStats']['total_scan']],
            ['Total Loron Atrasadu', $d['attendanceStats']['total_atrasadu']],
            ['Total Loron Sai Sedu', $d['attendanceStats']['total_sai_sedu']],
            ['Total Scan Oras Extra (Weekend)', $d['attendanceStats']['total_oras_extra']],
            ['', ''],
            ['Taxa Kompletamentu Atividade Diária (Média)', $d['activityRate']['rate'] . '%'],
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [1 => ['font' => ['bold' => true]]];
    }
}

class ExecDisciplinarySheet implements FromArray, WithTitle, WithHeadings, ShouldAutoSize, WithStyles
{
    public function __construct(protected array $data)
    {
    }

    public function title(): string
    {
        return 'Prosesu Disiplinár';
    }

    public function headings(): array
    {
        return ['Indikadór', 'Valór'];
    }

    public function array(): array
    {
        $d = $this->data;
        $rows = [
            ['Total Kazu Loke', $d['discStats']['total_kazu']],
            ['Kazu Decidida', $d['discStats']['total_decidida']],
            ['Kazu Arquivada', $d['discStats']['total_arquivada']],
            ['Kazu Hein Aberta/Investigasaun', $d['discStats']['total_aberta']],
            ['', ''],
            ['— Tuir Sansaun —', ''],
        ];
        $labels = ['sem_sancao'=>'Sein Sansaun','advertencia_verbal'=>'Advertênsia Verbál','advertencia_escrita'=>'Advertênsia Eskrita','multa'=>'Multa','suspensao'=>'Suspensaun','demissao'=>'Demissaun'];
        foreach ($d['bySanction'] as $row) {
            $rows[] = [$labels[$row->final_sanction] ?? $row->final_sanction, $row->total];
        }

        return $rows;
    }

    public function styles(Worksheet $sheet): array
    {
        return [1 => ['font' => ['bold' => true]]];
    }
}
