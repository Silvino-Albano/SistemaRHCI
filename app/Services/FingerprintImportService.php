<?php

namespace App\Services;

use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

/**
 * Import dadus prezensa husi export Excel software fingerprint (formatu
 * ZKTeco/ZKTime — kolona "Emp No.", "AC-No.", "Must C/In", "NDays_OT" etc).
 *
 * DEZEÑU SIMPLIFIKADU (v2): módulu ida-ne'e agora AUTOSUFICIENTE — mesak
 * insere ba `fingerprint_raw_records`, SEIN toka `attendance_logs` nunka
 * (tabela ne'e uzadu husi módulu Prezensa kiosk/manuál, ne'ebé seidauk
 * kompletu — evita entrelaçamentu/konfuzaun entre 2 sistema). Kalkulasaun
 * atrasu/sai sedu rai DIRETU iha `fingerprint_raw_records.is_late`/
 * `is_early_leave`. Relatóriu prezensa (`FingerprintPresenceReportService`)
 * uza fonte ida-ne'e DEIT.
 */
class FingerprintImportService
{
    protected const REQUIRED_COLUMNS = [
        'Emp No.', 'Date', 'Timetable', 'On duty', 'Off duty', 'Clock In', 'Clock Out', 'Absent',
    ];

    public function import(string $filePath, string $fileName = 'unknown.xls', ?int $importedBy = null): array
    {
        $spreadsheet = IOFactory::load($filePath);
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray(null, true, true, false);

        if (empty($rows)) {
            throw new \RuntimeException('File vazíu ka la konsege lee.');
        }

        $header = array_map(fn ($h) => trim((string) $h), $rows[0]);
        $colIndex = array_flip($header);

        foreach (self::REQUIRED_COLUMNS as $required) {
            if (! array_key_exists($required, $colIndex)) {
                throw new \RuntimeException("Kolona '{$required}' la hetan iha file — favor konfirma formatu export husi software fingerprint.");
            }
        }

        $lateGrace = (int) config('attendance.late_grace_minutes', 10);
        $earlyGrace = (int) config('attendance.early_leave_grace_minutes', 0);

        $stats = [
            'total_rows'        => 0,
            'imported'          => 0,
            'skipped_absent'    => 0,
            'skipped_bad_date'  => 0,
            'unmatched_emp_no'  => [],
            'matched_employees' => [],
            'total_late'        => 0,
            'total_early_leave' => 0,
        ];

        $batchId = DB::table('fingerprint_import_batches')->insertGetId([
            'file_name'   => $fileName,
            'imported_by' => $importedBy,
            'created_at'  => now(),
        ]);

        $employeeCache = [];

        for ($i = 1; $i < count($rows); $i++) {
            $row = $rows[$i];
            $empNoRaw = $row[$colIndex['Emp No.']] ?? null;

            if ($empNoRaw === null || trim((string) $empNoRaw) === '') {
                continue; // liña vazíu (spacer)
            }

            $stats['total_rows']++;
            $empNo = trim((string) $empNoRaw);

            if (! array_key_exists($empNo, $employeeCache)) {
                $employeeCache[$empNo] = Employee::where('fingerprint_id', $empNo)->first();
            }
            $employee = $employeeCache[$empNo];

            if (! $employee) {
                if (! in_array($empNo, $stats['unmatched_emp_no'])) {
                    $stats['unmatched_emp_no'][] = $empNo;
                }
            } else {
                $stats['matched_employees'][$empNo] = $employee->full_name;
            }

            $date = $this->parseDate($row[$colIndex['Date']] ?? null);
            if (! $date) {
                $stats['skipped_bad_date']++;
                continue;
            }

            $timetable = trim((string) ($row[$colIndex['Timetable']] ?? ''));
            $isAfternoon = str_contains(mb_strtolower($timetable), 'afternoon') || str_contains(mb_strtolower($timetable), 'tarde');

            $onDutyRaw = $row[$colIndex['On duty']] ?? null;
            $offDutyRaw = $row[$colIndex['Off duty']] ?? null;
            $clockInRaw = $row[$colIndex['Clock In']] ?? null;
            $clockOutRaw = $row[$colIndex['Clock Out']] ?? null;

            $hasIn = $clockInRaw !== null && trim((string) $clockInRaw) !== '';
            $hasOut = $clockOutRaw !== null && trim((string) $clockOutRaw) !== '';
            $isAbsent = ! $hasIn && ! $hasOut;

            $clockIn = $this->normalizeTimeOnly($clockInRaw);
            $clockOut = $this->normalizeTimeOnly($clockOutRaw);
            $scheduledOnDuty = $this->normalizeTimeOnly($onDutyRaw);
            $scheduledOffDuty = $this->normalizeTimeOnly($offDutyRaw);

            $isWeekendOrHoliday = (array_key_exists('WeekEnd', $colIndex) && (bool) ($row[$colIndex['WeekEnd']] ?? false))
                || (array_key_exists('Holiday', $colIndex) && (bool) ($row[$colIndex['Holiday']] ?? false))
                || ! in_array($date->dayOfWeekIso, config('attendance.workdays', [1, 2, 3, 4, 5]));

            // Klasifikasaun DIRETU iha rejistu (SEIN attendance_logs) — uza
            // horáriu ofisiál FIXU sistema (`config('attendance.*')`), la'ós
            // "On duty"/"Off duty" husi file (konfirmadu dala barak sala/la
            // sinkronizadu ho horáriu ofisiál real).
            $isLate = false;
            $isEarly = false;

            if (! $isWeekendOrHoliday && ! $isAbsent) {
                if ($hasIn && $clockIn) {
                    $officialStart = $isAfternoon
                        ? config('attendance.lunch_end', '13:30')
                        : config('attendance.morning_start', '07:30');
                    $isLate = $this->timeIsAfter($clockIn, $officialStart, $lateGrace);
                }
                if ($hasOut && $clockOut) {
                    $officialEnd = $isAfternoon
                        ? config('attendance.day_end', '17:30')
                        : config('attendance.lunch_start', '12:00');
                    $isEarly = $this->timeIsBefore($clockOut, $officialEnd, $earlyGrace);
                }
            }

            DB::table('fingerprint_raw_records')->insert([
                'batch_id'           => $batchId,
                'emp_no'             => $empNo,
                'employee_id'        => $employee?->id,
                'record_date'        => $date->toDateString(),
                'timetable'          => $timetable ?: null,
                'scheduled_on_duty'  => $scheduledOnDuty,
                'scheduled_off_duty' => $scheduledOffDuty,
                'clock_in'           => $clockIn,
                'clock_out'          => $clockOut,
                'is_absent'          => $isAbsent,
                'is_late'            => $isLate,
                'is_early_leave'     => $isEarly,
                'raw_department'     => $row[$colIndex['Department'] ?? -1] ?? null,
                'created_at'         => now(),
            ]);

            if ($employee) {
                $stats['imported']++;
                if ($isAbsent) {
                    $stats['skipped_absent']++;
                }
                if ($isLate) {
                    $stats['total_late']++;
                }
                if ($isEarly) {
                    $stats['total_early_leave']++;
                }
            }
        }

        $stats['matched_employees'] = array_values($stats['matched_employees']);

        DB::table('fingerprint_import_batches')->where('id', $batchId)->update([
            'total_rows'              => $stats['total_rows'],
            'imported_count'          => $stats['imported'],
            'skipped_absent_count'    => $stats['skipped_absent'],
            'skipped_duplicate_count' => 0,
            'unmatched_emp_no_count'  => count($stats['unmatched_emp_no']),
        ]);

        return $stats;
    }

    /** $time1 > $officialTime + $graceMinutes ? */
    protected function timeIsAfter(string $time1, string $officialTime, int $graceMinutes): bool
    {
        $t1 = Carbon::createFromFormat('H:i:s', strlen($time1) === 5 ? $time1.':00' : $time1);
        $official = Carbon::createFromFormat('H:i', $officialTime)->addMinutes($graceMinutes);

        return $t1->format('H:i:s') > $official->format('H:i:s');
    }

    /** $time1 < $officialTime - $graceMinutes ? */
    protected function timeIsBefore(string $time1, string $officialTime, int $graceMinutes): bool
    {
        $t1 = Carbon::createFromFormat('H:i:s', strlen($time1) === 5 ? $time1.':00' : $time1);
        $official = Carbon::createFromFormat('H:i', $officialTime)->subMinutes($graceMinutes);

        return $t1->format('H:i:s') < $official->format('H:i:s');
    }

    protected function parseDate($raw): ?Carbon
    {
        if ($raw === null || trim((string) $raw) === '') {
            return null;
        }
        if (is_numeric($raw)) {
            try {
                return Carbon::instance(ExcelDate::excelToDateTimeObject($raw))->startOfDay();
            } catch (\Throwable $e) {
                return null;
            }
        }
        $str = trim((string) $raw);
        foreach (['n/j/Y', 'm/d/Y', 'd/m/Y', 'Y-m-d'] as $fmt) {
            try {
                return Carbon::createFromFormat($fmt, $str)->startOfDay();
            } catch (\Throwable $e) {
            }
        }
        try {
            return Carbon::parse($str)->startOfDay();
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Normaliza kualker formatu oras Excel (fraksaun numériku 0.354166, ka
     * testu "08:30"/"8:30 AM"/objetu DateTime) ba testu "H:i:s" limpu, seguru
     * atu insere ba kolona PostgreSQL `time`.
     */
    protected function normalizeTimeOnly($raw): ?string
    {
        if ($raw === null || trim((string) $raw) === '') {
            return null;
        }

        if ($raw instanceof \DateTime) {
            return $raw->format('H:i:s');
        }

        if (is_numeric($raw)) {
            $fraction = (float) $raw - floor((float) $raw);
            $seconds = (int) round($fraction * 86400);
            $h = intdiv($seconds, 3600);
            $m = intdiv($seconds % 3600, 60);
            $s = $seconds % 60;

            return sprintf('%02d:%02d:%02d', $h, $m, $s);
        }

        $str = trim((string) $raw);
        foreach (['H:i:s', 'H:i', 'g:i A', 'g:i:s A', 'g:iA'] as $fmt) {
            try {
                $t = Carbon::createFromFormat($fmt, $str);

                return $t->format('H:i:s');
            } catch (\Throwable $e) {
            }
        }

        return null;
    }
}
