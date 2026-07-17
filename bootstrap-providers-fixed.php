<?php

return [
    App\Providers\AppServiceProvider::class,

    // IMPORTANTE: dua liña ida-ne'e tenke iha HOTU-HOTU, ho ORDEM ida-ne'e:
    Laravel\Fortify\FortifyServiceProvider::class,   // <- ida ne'e mak rejistu bindings (LoginViewResponse, etc)
    App\Providers\FortifyServiceProvider::class,     // <- ida ne'e mak customiza view/rate-limit

    // ... provider seluk ita-nian sira (Passkeys, etc) hela iha ne'e mós
];
