<?php
/*
|--------------------------------------------------------------------------
| ADISIONA IHA app/Providers/AppServiceProvider.php
|--------------------------------------------------------------------------
| Favor kola konteúdu tuir mai IHA LARAN método boot() (kombina ho kódigu
| ne'ebé ona iha, la'ós substitui método tomak) + hatama 3 `use` iha leten.
*/

// ═══ Hatama 3 liña ida-ne'e iha LETEN file, hamutuk ho `use` seluk ═══
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

// ═══ Hatama iha LARAN método boot() ═══
public function boot(): void
{
    // ... kódigu ne'ebé ona iha (se iha) ...

    // ============================================================
    // RATE LIMITER — throttle padrão Laravel (429, reseta automátiku)
    // ============================================================

    // Web jerál — limita tuir IP
    RateLimiter::for('web', function (Request $request) {
        return Limit::perMinute((int) config('security.web_requests_per_minute', 300))
            ->by($request->ip());
    });

    // Login — liu strita (proteje kontra brute-force), limita tuir
    // email+IP KOMBINADU (evita 1 utilizadór "trava" ema seluk ne'ebé
    // uza IP hanesan, ez: rede eskritóriu ida)
    RateLimiter::for('login', function (Request $request) {
        return [
            Limit::perMinute((int) config('security.login_attempts_per_minute', 5))
                ->by($request->input('email') . '|' . $request->ip()),
            Limit::perMinute(20)->by($request->ip()), // limite jerál ba IP (proteje kontra dala barak email diferente)
        ];
    });

    // API/Scan devices (fingerprint sync, attendance scan QR) — permisaun
    // liu boot tanba dispositivu fíziku halo request frekuente
    RateLimiter::for('scan-api', function (Request $request) {
        return Limit::perMinute((int) config('security.api_requests_per_minute', 120))
            ->by($request->ip());
    });
}
