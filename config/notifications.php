<?php

return [
    // Se 'true', kada notifikasaun DB foun mós tenta haruka email ba
    // funsionáriu (se nia iha email rejistadu). Default 'false' — favor
    // troka ba 'true' hafoin konfigura SMTP loloos iha .env (haree README).
    'email_enabled' => env('NOTIFICATIONS_EMAIL_ENABLED', false),
];
