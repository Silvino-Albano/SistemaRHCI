<?php

return [
    // ============================================================
    // THROTTLE NORMÁL (Laravel padrão) — bainhira liu, retorna 429
    // "Too Many Requests", RESETA automátiku hafoin janela tempu remata.
    // Ida-ne'e proteje kontra "brute force" login no abusu jerál sein
    // bloke IP kompletu (evita afeta ema loloos ne'ebé "click barak" wella).
    // ============================================================
    'web_requests_per_minute'   => env('THROTTLE_WEB_PER_MINUTE', 300),
    'login_attempts_per_minute' => env('THROTTLE_LOGIN_PER_MINUTE', 5),
    'api_requests_per_minute'   => env('THROTTLE_API_PER_MINUTE', 120), // scan/fingerprint devices

    // ============================================================
    // AUTO-BLOCK AGRESIVU — se IP ida halo REQUEST LIU HUSI limite
    // ida-ne'e IHA LARAN 1 MINUTU, sistema MARKA IP nu'udar "abuzivu"
    // no BLOKE KOMPLETU (403) durante X oras — ida-ne'e mak proteksaun
    // ba padraun ataque automátiku/bot (ez: 1000 request/minutu).
    // ============================================================
    'auto_block_threshold_per_minute' => env('AUTO_BLOCK_THRESHOLD', 1000),
    'auto_block_duration_hours'       => env('AUTO_BLOCK_DURATION_HOURS', 24),

    // IP ne'ebé NUNKA bloke (ez: IP servidor rasik, ka rede internu)
    'auto_block_whitelist' => array_filter(explode(',', env('AUTO_BLOCK_WHITELIST', '127.0.0.1,::1'))),
];
