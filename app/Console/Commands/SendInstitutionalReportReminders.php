<?php

namespace App\Console\Commands;

use App\Models\Direcao;
use App\Models\InstitutionalReport;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Console\Command;

/**
 * Haruka notifikasaun automátiku ba Diretor Diresaun ne'ebé SEIDAUK submete
 * Relatóriu Mensál/Trimestral/Anuál, tuir prazu ne'ebé Conselho define:
 *
 *   Mensál:     loron 5 kada fulan     → verifika fulan MOLOK ne'e
 *   Trimestral: 10 Abr/Jul/Out/Jan     → verifika trimestre MOLOK ne'e
 *   Anuál:      30 Janeiru             → verifika tinan MOLOK ne'e
 *
 * ⚠️ Comandu ida-ne'e presiza hala'o KADA LORON (liu Laravel Scheduler) —
 * nia rasik "decide" se ohin loron mak loron gatilhu, tuir kalendáriu.
 */
class SendInstitutionalReportReminders extends Command
{
    protected $signature = 'reports:send-reminders {--force-type= : Forsa testa tipu ida (mensal|trimestral|anual), ignora data}';

    protected $description = "Haruka notifikasaun ba Diretor Diresaun atu submete Relatóriu Mensál/Trimestral/Anuál seidauk submete";

    public function handle(NotificationService $notifier): int
    {
        $today = Carbon::today();
        $forceType = $this->option('force-type');

        if ($forceType === 'mensal' || (! $forceType && $today->day === 5)) {
            $this->remindMonthly($notifier, $today);
        }

        if ($forceType === 'trimestral' || ! $forceType) {
            $this->remindQuarterlyIfDue($notifier, $today, (bool) $forceType);
        }

        if ($forceType === 'anual' || (! $forceType && $today->month === 1 && $today->day === 30)) {
            $this->remindAnnual($notifier, $today);
        }

        $this->info('Verifikasaun remata — ' . $today->toDateString());

        return self::SUCCESS;
    }

    protected function remindMonthly(NotificationService $notifier, Carbon $today): void
    {
        $targetMonth = $today->copy()->subMonthNoOverflow();
        $year = $targetMonth->year;
        $month = $targetMonth->month;
        $periodLabel = $targetMonth->translatedFormat('F Y');

        $this->remindMissing(
            'mensal',
            $periodLabel,
            fn (Direcao $direcao) => InstitutionalReport::where('direcao_id', $direcao->id)
                ->where('report_type', 'mensal')
                ->where('year', $year)->where('month', $month)
                ->exists(),
            $notifier
        );
    }

    protected function remindQuarterlyIfDue(NotificationService $notifier, Carbon $today, bool $force = false): void
    {
        // [fulan_gatilhu, loron_gatilhu, trimestre_ne'ebé_verifika]
        $triggers = [
            ['month' => 4, 'day' => 10, 'quarter' => 1],
            ['month' => 7, 'day' => 10, 'quarter' => 2],
            ['month' => 10, 'day' => 10, 'quarter' => 3],
            ['month' => 1, 'day' => 10, 'quarter' => 4], // trimestre 4 husi TINAN KOTUK
        ];

        foreach ($triggers as $t) {
            $isDue = $force || ($today->month === $t['month'] && $today->day === $t['day']);
            if (! $isDue) {
                continue;
            }

            $year = $t['quarter'] === 4 ? $today->year - 1 : $today->year;
            $quarter = $t['quarter'];
            $periodLabel = "Trimestre {$quarter} — {$year}";

            $this->remindMissing(
                'trimestral',
                $periodLabel,
                fn (Direcao $direcao) => InstitutionalReport::where('direcao_id', $direcao->id)
                    ->where('report_type', 'trimestral')
                    ->where('year', $year)->where('quarter', $quarter)
                    ->exists(),
                $notifier
            );

            if ($force) {
                break; // testu manuál — mesak 1 trimestre deit (evita spam)
            }
        }
    }

    protected function remindAnnual(NotificationService $notifier, Carbon $today): void
    {
        $year = $today->year - 1;

        $this->remindMissing(
            'anual',
            (string) $year,
            fn (Direcao $direcao) => InstitutionalReport::where('direcao_id', $direcao->id)
                ->where('report_type', 'anual')
                ->where('year', $year)
                ->exists(),
            $notifier
        );
    }

    protected function remindMissing(string $type, string $periodLabel, \Closure $alreadySubmitted, NotificationService $notifier): void
    {
        $typeLabel = match ($type) {
            'mensal'     => 'Mensál',
            'trimestral' => 'Trimestral',
            'anual'      => 'Anuál',
        };

        $direcoes = Direcao::whereNotNull('head_employee_id')->get();
        $notifiedCount = 0;

        foreach ($direcoes as $direcao) {
            if ($alreadySubmitted($direcao)) {
                continue; // ona submete — la presiza notifika
            }

            // ⚠️ FAVOR KONFIRMA assinatura método send() hanesan
            // NotificationService ita nian real (parâmetru bele diferente
            // liuhusi versaun ne'ebé hau dezeña uluk). Haree README.
            $notifier->send(
                $direcao->head_employee_id,
                'relatoriu_diresaun_pendente',
                "Relatóriu {$typeLabel} Pendente",
                "Diresaun {$direcao->name} SEIDAUK submete Relatóriu {$typeLabel} ba períodu {$periodLabel}. Favor submete lalais liu Sistema RH (menu Relatóriu Diresaun).",
                'institutional_reports',
                null
            );

            $notifiedCount++;
            $this->line(" → Notifika: {$direcao->name} ({$typeLabel}, {$periodLabel})");
        }

        $this->info("{$typeLabel} [{$periodLabel}]: {$notifiedCount} diresaun notifikadu, " . ($direcoes->count() - $notifiedCount) . ' ona submete.');
    }
}
