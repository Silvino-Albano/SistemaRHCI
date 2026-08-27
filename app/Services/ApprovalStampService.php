<?php

namespace App\Services;

use App\Models\Employee;
use setasign\Fpdi\Fpdi;

/**
 * Jera pájina "Certificadu Aprovasaun" (Submete husi / Aprova husi + asinatura
 * dijitál DE) no ANEXA iha ROHAN dokumentu PDF relatóriu — sein toka konteúdu
 * orijinál nunka (funciona la importa formatu/template Word Diresaun uza).
 *
 * ⚠️ REKISITU: `composer require setasign/fpdi` (biblioteka merge PDF).
 */
class ApprovalStampService
{
    public function appendApprovalStamp(string $originalPdfBinary, Employee $submitter, Employee $approver, string $direcaoName): string
    {
        // 1) Jera pájina stamp (dompdf, hanesan hotu-hotu PDF seluk iha sistema)
        $stampPdfBinary = $this->generateStampPage($submitter, $approver, $direcaoName);

        // 2) Kombina (FPDI) — kopia hotu-hotu pájina orijinál + hatama pájina stamp iha rohan
        $tempOriginal = tempnam(sys_get_temp_dir(), 'orig_') . '.pdf';
        $tempStamp = tempnam(sys_get_temp_dir(), 'stamp_') . '.pdf';
        $tempOutput = tempnam(sys_get_temp_dir(), 'merged_') . '.pdf';

        file_put_contents($tempOriginal, $originalPdfBinary);
        file_put_contents($tempStamp, $stampPdfBinary);

        try {
            $pdf = new Fpdi();

            // Kopia hotu-hotu pájina husi dokumentu ORIJINÁL
            $pageCount = $pdf->setSourceFile($tempOriginal);
            for ($i = 1; $i <= $pageCount; $i++) {
                $tpl = $pdf->importPage($i);
                $size = $pdf->getTemplateSize($tpl);
                $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
                $pdf->useTemplate($tpl);
            }

            // Kopia pájina STAMP (adisiona iha rohan)
            $stampPageCount = $pdf->setSourceFile($tempStamp);
            for ($i = 1; $i <= $stampPageCount; $i++) {
                $tpl = $pdf->importPage($i);
                $size = $pdf->getTemplateSize($tpl);
                $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
                $pdf->useTemplate($tpl);
            }

            $pdf->Output($tempOutput, 'F');

            return file_get_contents($tempOutput);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('ApprovalStampService: merge falha — ' . $e->getMessage());

            // Se merge falha (ez: FPDI la instaladu, ka PDF orijinál protejidu/
            // korrupidu), retorna PDF ORIJINÁL sein stamp — la impede aprovasaun.
            return $originalPdfBinary;
        } finally {
            @unlink($tempOriginal);
            @unlink($tempStamp);
            @unlink($tempOutput);
        }
    }

    protected function generateStampPage(Employee $submitter, Employee $approver, string $direcaoName): string
    {
        $months = [1=>'Janeiru',2=>'Fevereiru',3=>'Marsu',4=>'Abríl',5=>'Maiu',6=>'Junhu',
                   7=>'Jullu',8=>'Agustu',9=>'Setembru',10=>'Outubru',11=>'Novembru',12=>'Dezembru'];
        $now = now();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.institutional-report-stamp', [
            'submitter'   => $submitter,
            'approver'    => $approver,
            'direcaoName' => $direcaoName,
            'day'         => $now->day,
            'monthName'   => $months[$now->month],
            'year'        => $now->year,
        ])->setPaper('a4', 'portrait');

        return $pdf->output();
    }
}
