<?php

namespace App\Services;

use Carbon\Carbon;

/**
 * Fatin ÚNIKU atu determina klasifikasaun scan prezensa (session_label,
 * atrasu, sai sedu, oras extra). Uzadu husi AttendanceScanController (kiosk
 * QR) NO AttendanceController (check-in/check-out manuál web) — atu hotu-hotu
 * kanal kaptura rezulta klasifikasaun KONSISTENTE, tuir horáriu ofisiál
 * Conselho de Imprensa: Seg-Sex 07:30-12:00 / 13:30-17:30; Sáb-Dom = Extra.
 */
class AttendanceClassifierService
{
    /**
     * @param  Carbon  $now  Oras exatu scan
     * @param  int  $todayScansCount  Total scan ona iha loron ne'e (molok scan ida-ne'e)
     * @param  string|null  $forcedScanType  Se web check-in/check-out explísitu forsa 'tama'/'sai' (la'ós auto-alterna)
     */
    public function classify(Carbon $now, int $todayScansCount, ?string $forcedScanType = null): array
    {
        $scanType = $forcedScanType ?? ($todayScansCount % 2 === 0 ? 'tama' : 'sai');
        $isWeekend = ! in_array($now->dayOfWeekIso, config('attendance.workdays'));

        if ($isWeekend) {
            return [
                'scan_type'      => $scanType,
                'session_label'  => $scanType === 'tama' ? 'tama_extra' : 'sai_extra',
                'is_late'        => false,
                'is_early_leave' => false,
                'is_overtime'    => true,
            ];
        }

        $lateGrace = (int) config('attendance.late_grace_minutes');
        $earlyGrace = (int) config('attendance.early_leave_grace_minutes');

        $morningStart = $now->copy()->setTimeFromTimeString(config('attendance.morning_start'));
        $lunchStart   = $now->copy()->setTimeFromTimeString(config('attendance.lunch_start'));
        $lunchEnd     = $now->copy()->setTimeFromTimeString(config('attendance.lunch_end'));
        $dayEnd       = $now->copy()->setTimeFromTimeString(config('attendance.day_end'));

        $isLate = false;
        $isEarlyLeave = false;
        $sessionLabel = ($scanType === 'tama' ? 'tama' : 'sai') . '_adisionál'; // fallback, scan >4/loron (raru)

        // Pozisaun 0-3 = sekuénsia normál loron servisu ida (tama dader,
        // sai meiodia, tama tarde, sai loron). Uza pozisaun, la'ós hour
        // krude, atu robusto mesmu funsionáriu "sala" ordem scan.
        switch ($todayScansCount) {
            case 0: // Tama Dader — ezijidu 07:30
                $sessionLabel = 'tama_dader';
                $isLate = $now->gt($morningStart->copy()->addMinutes($lateGrace));
                break;
            case 1: // Sai Meiodia — ezijidu 12:00
                $sessionLabel = 'sai_meiodia';
                $isEarlyLeave = $now->lt($lunchStart->copy()->subMinutes($earlyGrace));
                break;
            case 2: // Tama Tarde — ezijidu 13:30
                $sessionLabel = 'tama_tarde';
                $isLate = $now->gt($lunchEnd->copy()->addMinutes($lateGrace));
                break;
            case 3: // Sai Loron — ezijidu 17:30
                $sessionLabel = 'sai_loron';
                $isEarlyLeave = $now->lt($dayEnd->copy()->subMinutes($earlyGrace));
                break;
        }

        return [
            'scan_type'      => $scanType,
            'session_label'  => $sessionLabel,
            'is_late'        => $isLate,
            'is_early_leave' => $isEarlyLeave,
            'is_overtime'    => false,
        ];
    }

    public function sessionLabelText(?string $label): string
    {
        return match ($label) {
            'tama_dader'  => 'Tama Dader',
            'sai_meiodia' => 'Sai Meiodia',
            'tama_tarde'  => 'Tama Tarde',
            'sai_loron'   => 'Sai Loron',
            'tama_extra'  => 'Tama (Oras Extra)',
            'sai_extra'   => 'Sai (Oras Extra)',
            null          => '—',
            default       => str_contains($label, 'tama') ? 'Tama (Adisionál)' : 'Sai (Adisionál)',
        };
    }
}
