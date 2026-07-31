<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Sistema ita-nian uza Bootstrap 5 (adminHMD) — la'ós Tailwind
        // (default Laravel). Sein liña ida-ne'e, ikone SVG "previous/next"
        // sai tamanhu boot liu (la eskala) tanba la iha classe Tailwind
        // ne'ebé SVG presiza atu eskala.
        Paginator::useBootstrapFive();
    }
}
