<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

/**
 * Auto-Block Agresivu — dezeñu ba padraun ataque AUTOMÁTIKU/BOT (ez:
 * 1000+ request/minutu husi IP ida), la'ós utilizadór normál.
 *
 * DIFERENTE husi Laravel `throttle:` padrão (ne'ebé mesak "delay" 429 no
 * RESETA automátiku): middleware ida-ne'e BLOKE KOMPLETU (403) durante
 * X oras (default 24h) hafoin detekta padraun klaru abuzivu — proteksaun
 * "kamada dahuluk" molok mesmu chega ba lójika aplikasaun.
 *
 * Uza CACHE (la'ós database) atu rápidu — la afeta performance.
 */
class AutoBlockAbusiveIps
{
    public function handle(Request $request, Closure $next): Response
    {
        $ip = $request->ip();

        if (in_array($ip, config('security.auto_block_whitelist', []))) {
            return $next($request);
        }

        $blockKey = "security:blocked_ip:{$ip}";

        if (Cache::has($blockKey)) {
            Log::warning("Aksesu rejeitadu — IP bloke: {$ip}", ['path' => $request->path()]);

            abort(403, "Ita nia IP bloke automátiku tanba aktividade abuzivu detektadu (liu limite request). Se ida-ne'e erru, favor kontaktu Administrador sistema.");
        }

        $countKey = "security:req_count:{$ip}:" . now()->format('YmdHi'); // "bucket" 1 minutu
        $count = Cache::increment($countKey);
        if ($count === 1) {
            Cache::put($countKey, 1, now()->addMinutes(2)); // haluha automátiku
        }

        $threshold = (int) config('security.auto_block_threshold_per_minute', 1000);

        if ($count > $threshold) {
            $hours = (int) config('security.auto_block_duration_hours', 24);
            $blockData = [
                'blocked_at'    => now()->toDateTimeString(),
                'request_count' => $count,
                'path'          => $request->path(),
                'user_agent'    => $request->userAgent(),
            ];
            Cache::put($blockKey, $blockData, now()->addHours($hours));

            // Rai iha "índice" atu Admin bele lista hotu-hotu IP bloke
            // (cache padrão la suporta "lista hotu-hotu chave" diretu)
            $index = Cache::get('security:blocked_ips_index', []);
            $index[$ip] = now()->addHours($hours)->toDateTimeString();
            Cache::put('security:blocked_ips_index', $index, now()->addDays(30));

            Log::critical("IP AUTO-BLOKE — aktividade abuzivu detektadu: {$ip}", [
                'requests_per_minute' => $count,
                'threshold'           => $threshold,
                'path'                => $request->path(),
                'user_agent'          => $request->userAgent(),
            ]);

            abort(403, "Ita nia IP agora bloke automátiku ({$hours} oras) tanba detekta {$count} request iha 1 minutu (limite: {$threshold}).");
        }

        return $next($request);
    }
}
