<?php

use App\Providers\AppServiceProvider;
use App\Providers\FortifyServiceProvider;
use Laravel\Fortify\FortifyServiceProvider as PackageFortifyServiceProvider;

return [
    AppServiceProvider::class,

    // Fortify — package provider tenke karega uluk (halo bindings hotu-hotu:
    // LoginViewResponse, LoginResponse, TwoFactorLoginResponse, etc.)
    PackageFortifyServiceProvider::class,

    // Depois ita-nia customizasaun (view custom, rate limiter)
    FortifyServiceProvider::class,
];