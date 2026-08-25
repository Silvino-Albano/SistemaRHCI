<?php
/*
|--------------------------------------------------------------------------
| ATUALIZA IHA app/Providers/AppServiceProvider.php
|--------------------------------------------------------------------------
| Favor troka bloku 'login' RateLimiter::for(...) ne'ebé ona iha (husi
| entrega antes) ho versaun ida-ne'e — mudansa mesak: decay window husi
| 60 segundu (default Limit::perMinute) ba EXATU 30 segundu, kombina ho
| UX cliente iha login.blade.php (countdown 30s).
*/

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

public function boot(): void
{
    // ... kódigu ne'ebé ona iha ...

    RateLimiter::for('web', function (Request $request) {
        return Limit::perMinute((int) config('security.web_requests_per_minute', 300))
            ->by($request->ip());
    });

    // ═══ LOGIN — agora EXATU 30 segundu (la'ós 60s default) ═══
    // Limit::perSeconds($decaySeconds, $maxAttempts) — 5 tentativa, taka
    // 30 segundu, kombina EXATU ho countdown UX iha login.blade.php.
    // ⚠️ Uza kampu 'username' (la'ós 'email') — konfirma hanesan naran
    // kampu iha formuláriu login.blade.php ita nian.
    RateLimiter::for('login', function (Request $request) {
        return [
            Limit::perSeconds(30, (int) config('security.login_attempts_per_minute', 5))
                ->by($request->input('username') . '|' . $request->ip()),
            Limit::perSeconds(30, 20)->by($request->ip()), // limite jerál ba IP
        ];
    });

    RateLimiter::for('scan-api', function (Request $request) {
        return Limit::perMinute((int) config('security.api_requests_per_minute', 120))
            ->by($request->ip());
    });
}
