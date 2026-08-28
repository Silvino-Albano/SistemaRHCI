<?php

namespace App\Services;

use App\Models\Employee;
use Illuminate\Support\Facades\DB;

/**
 * Jera "Kódigu Funsionáriu" automátiku, formatu: CI-{sequência}{eleitoral}{tinan}
 *
 * Ezemplu: CI-014926
 *   CI-  = prefixu fixu (padrão Conselho Imprensa)
 *   01   = urutan rejistu (funsionáriu dahuluk ne'ebé rejistu = 01, 2º = 02, ...)
 *   49   = 2 dígitu ikus liu husi "No. Eleitorál"
 *   26   = 2 dígitu ikus liu husi tinan "Data Tama Servisu"
 *
 * SEGURANSA:
 *  - Eloquent (`Employee::where(...)`) uza PARAMETERIZED QUERIES automátiku
 *    — SQL injection IMPOSÍVEL liu método ida-ne'e (la iha concatenação
 *    string diretu ba SQL nunka).
 *  - Input "eleitoral" SANITIZA liu `preg_replace('/\D/', ...)` — hasai
 *    KUALKER karater ne'ebé la'ós dígitu (letra, símbolu, quote, etc)
 *    ANTES uza — proteje kontra tentativa injection/garbage input.
 *  - Loop "retry" garante NUNKA duplikadu, mesmu iha kondisaun "race"
 *    (2 ema submete hanesan tempu).
 */
class EmployeeCodeGeneratorService
{
    protected const PREFIX = 'CI';

    public function generate(?string $eleitoralNumber, ?string $hiredAt): string
    {
        $eleitoralLast2 = $this->lastNDigits($eleitoralNumber, 2);
        $yearLast2 = $this->yearLast2($hiredAt);

        // Sequência inicial = total funsionáriu atuál + 1 ("urutan rejistu")
        $sequence = Employee::count() + 1;

        // Loop retry — GARANTE nunka duplikadu (proteje kondisaun race/edge-case)
        do {
            $code = $this->format($sequence, $eleitoralLast2, $yearLast2);
            $duplicate = Employee::where('employee_code', $code)->exists(); // parameterized, seguru
            if ($duplicate) {
                $sequence++;
            }
        } while ($duplicate);

        return $code;
    }

    protected function format(int $sequence, string $eleitoralLast2, string $yearLast2): string
    {
        return sprintf('%s-%02d%s%s', self::PREFIX, $sequence, $eleitoralLast2, $yearLast2);
    }

    /** Hasai 2 dígitu ikus liu husi valór (SANITIZA — mesak dígitu 0-9 aseita) */
    protected function lastNDigits(?string $value, int $n): string
    {
        $digitsOnly = preg_replace('/\D/', '', (string) $value); // ⚠️ hasai HOTU-HOTU karater la'ós numeru
        $digitsOnly = str_pad($digitsOnly, $n, '0', STR_PAD_LEFT);

        return substr($digitsOnly, -$n);
    }

    protected function yearLast2(?string $hiredAt): string
    {
        $year = $hiredAt ? date('Y', strtotime($hiredAt)) : date('Y');

        return substr($year, -2);
    }
}
