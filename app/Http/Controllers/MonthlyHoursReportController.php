<?php

namespace App\Http\Controllers;

use App\Models\Departamento;
use App\Models\Direcao;
use App\Models\Employee;
use App\Services\MonthlyHoursReportService;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class MonthlyHoursReportController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->month ?? now()->format('Y-m');

        $query = Employee::whereNotNull('fingerprint_id')->where('status', 'ativu');
        if ($request->direcao_id) {
            $query->where('direcao_id', $request->direcao_id);
        }
        if ($request->department_id) {
            $query->where('department_id', $request->department_id);
        }
        $employees = $query->orderBy('full_name')->get();

        $direcoes = Direcao::orderBy('name')->get();
        $departamentos = Departamento::orderBy('name')->get();

        return view('reports.monthly-hours', compact('employees', 'month', 'direcoes', 'departamentos'));
    }

    public function show(Request $request, Employee $employee, MonthlyHoursReportService $service)
    {
        $month = $request->month ?? now()->format('Y-m');
        [$year, $monthNum] = explode('-', $month);

        $data = $service->buildEmployeeMonth($employee, (int) $year, (int) $monthNum);

        return view('reports.monthly-hours-detail', array_merge($data, ['month' => $month]));
    }

    public function exportExcel(Request $request, MonthlyHoursReportService $service)
    {
        $month = $request->month ?? now()->format('Y-m');
        [$year, $monthNum] = explode('-', $month);

        $query = Employee::whereNotNull('fingerprint_id')->where('status', 'ativu');
        if ($request->direcao_id) {
            $query->where('direcao_id', $request->direcao_id);
        }
        if ($request->department_id) {
            $query->where('department_id', $request->department_id);
        }
        $employees = $query->orderBy('full_name')->get();

        $monthLabel = mb_strtoupper(\Carbon\Carbon::createFromFormat('Y-m', $month)->translatedFormat('F Y'));

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle(mb_strtoupper(\Carbon\Carbon::createFromFormat('Y-m', $month)->translatedFormat('F Y')));

        $dayLabels = ['Segunda', 'Tersa', 'Quarta', 'Quinta', 'Sexta'];
        $maxWeeks = 0;
        $employeeData = [];

        foreach ($employees as $employee) {
            $d = $service->buildEmployeeMonth($employee, (int) $year, (int) $monthNum);
            $employeeData[] = $d;
            $maxWeeks = max($maxWeeks, count($d['weeks']));
        }

        $weekCols = $maxWeeks; // kolona "Semanal" dinámiku (4 ka 5 tuir fulan)
        $lastWeekColIdx = 8 + $weekCols; // E=5(idx) ... I=9(Sexta)=idx9; semana hahú idx10
        // Kolona: A Nu, B Naran, C Pozisaun, D Diresaun, E-I loron(5), J...(semana N), depois Total/Detalle/Balansu/Justifikasaun
        $semanaStartCol = 10; // J
        $totalMensalCol = $semanaStartCol + $weekCols;
        $detalleCol = $totalMensalCol + 1;
        $balansuCol = $detalleCol + 1;
        $justifikasaunCol = $balansuCol + 1;

        // ===== Título =====
        $sheet->setCellValue('A1', 'LISTA KALKULASAUN ORAS SERVISU IHA CONSELHO IMPRENSA FULAN ' . $monthLabel);
        $sheet->mergeCells([1, 1, $justifikasaunCol, 1]);
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(13);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // ===== Header =====
        $headerRow = 3;
        $headers = ['Nu.', 'Naran Kompletu', 'Pozisaun', 'Diresaun'];
        foreach ($headers as $i => $h) {
            $col = $i + 1;
            $sheet->setCellValueByColumnAndRow($col, $headerRow, $h);
            $sheet->mergeCells([$col, $headerRow, $col, $headerRow + 1]);
        }
        $sheet->setCellValueByColumnAndRow(5, $headerRow, 'Kalendáriu');
        $sheet->mergeCells([5, $headerRow, 9, $headerRow]);
        foreach ($dayLabels as $i => $lbl) {
            $sheet->setCellValueByColumnAndRow(5 + $i, $headerRow + 1, $lbl);
        }
        $sheet->setCellValueByColumnAndRow($semanaStartCol, $headerRow, 'Semanal');
        $sheet->mergeCells([$semanaStartCol, $headerRow, $semanaStartCol + $weekCols - 1, $headerRow]);
        $romans = ['I', 'II', 'III', 'IV', 'V'];
        for ($w = 0; $w < $weekCols; $w++) {
            $sheet->setCellValueByColumnAndRow($semanaStartCol + $w, $headerRow + 1, $romans[$w] ?? ('W' . ($w + 1)));
        }
        $sheet->setCellValueByColumnAndRow($totalMensalCol, $headerRow, 'Total Oras Mensál');
        $sheet->mergeCells([$totalMensalCol, $headerRow, $totalMensalCol, $headerRow + 1]);
        $sheet->setCellValueByColumnAndRow($detalleCol, $headerRow, 'Detallu/Kalkulasaun');
        $sheet->mergeCells([$detalleCol, $headerRow, $detalleCol, $headerRow + 1]);
        $sheet->setCellValueByColumnAndRow($balansuCol, $headerRow, 'Balansu & Diferensa');
        $sheet->mergeCells([$balansuCol, $headerRow, $balansuCol, $headerRow + 1]);
        $sheet->setCellValueByColumnAndRow($justifikasaunCol, $headerRow, 'Justifikasaun');
        $sheet->mergeCells([$justifikasaunCol, $headerRow, $justifikasaunCol, $headerRow + 1]);

        $headerRange = [1, $headerRow, $justifikasaunCol, $headerRow + 1];
        $sheet->getStyle($headerRange)->getFont()->setBold(true);
        $sheet->getStyle($headerRange)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
        $sheet->getStyle($headerRange)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('D9E2F3');

        // ===== Liña Kada Funsionáriu =====
        $row = $headerRow + 2;
        foreach ($employeeData as $d) {
            $emp = $d['employee'];
            $nWeeks = count($d['weeks']);
            $startRow = $row;
            $endRow = $row + $nWeeks - 1;

            $sheet->setCellValueByColumnAndRow(1, $startRow, $emp->employee_code);
            $sheet->setCellValueByColumnAndRow(2, $startRow, $emp->full_name);
            $sheet->setCellValueByColumnAndRow(3, $startRow, $emp->position);
            $sheet->setCellValueByColumnAndRow(4, $startRow, $emp->department->name ?? $emp->direcao->name ?? '—');
            foreach ([1, 2, 3, 4] as $c) {
                $sheet->mergeCells([$c, $startRow, $c, $endRow]);
            }

            foreach ($d['weeks'] as $wi => $weekDates) {
                $r = $startRow + $wi;
                foreach ($weekDates as $di => $date) {
                    $key = $date->format('Y-m-d');
                    $cellText = $d['days'][$key]['cell'] ?? '';
                    $sheet->setCellValueByColumnAndRow(5 + $di, $r, $cellText);
                }
                $sheet->setCellValueByColumnAndRow($semanaStartCol + $wi, $r, $this->fmtHm($d['week_totals'][$wi] ?? 0));
            }

            $totalHm = $this->fmtHm($d['total_minutes']);
            $sheet->setCellValueByColumnAndRow($totalMensalCol, $startRow, $totalHm);
            $sheet->setCellValueByColumnAndRow($detalleCol, $startRow, 'La konta oras deskansa. Loron ida oras 8 + semana ida oras 40 (tuir loron servisu real fulan ne\'e)');
            $balanceLabel = ($d['balance_minutes'] >= 0 ? 'Liu ' : 'Menus ') . $this->fmtHm(abs($d['balance_minutes']));
            $sheet->setCellValueByColumnAndRow($balansuCol, $startRow, $balanceLabel);
            $sheet->setCellValueByColumnAndRow($justifikasaunCol, $startRow, $d['justification']);
            foreach ([$totalMensalCol, $detalleCol, $balansuCol, $justifikasaunCol] as $c) {
                $sheet->mergeCells([$c, $startRow, $c, $endRow]);
            }

            $row = $endRow + 1;
        }

        // ===== Estilu jerál =====
        $lastRow = $row - 1;
        $fullRange = [1, $headerRow, $justifikasaunCol, $lastRow];
        $sheet->getStyle($fullRange)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        $sheet->getStyle($fullRange)->getAlignment()->setWrapText(true)->setVertical(Alignment::VERTICAL_CENTER);
        foreach (range('A', 'D') as $col) {
            $sheet->getColumnDimension($col)->setWidth(16);
        }
        foreach (range('E', 'I') as $col) {
            $sheet->getColumnDimension($col)->setWidth(22);
        }
        $sheet->getColumnDimensionByColumn($justifikasaunCol)->setWidth(45);
        $sheet->getColumnDimensionByColumn($detalleCol)->setWidth(28);

        $filename = 'lista_kalkulasaun_oras_servisu_' . $month . '.xlsx';
        $tempPath = tempnam(sys_get_temp_dir(), 'xlsx');
        (new Xlsx($spreadsheet))->save($tempPath);

        return response()->download($tempPath, $filename)->deleteFileAfterSend(true);
    }

    protected function fmtHm(int $minutes): string
    {
        $h = intdiv(abs($minutes), 60);
        $m = abs($minutes) % 60;

        return sprintf('%d:%02d', $h, $m);
    }
}
