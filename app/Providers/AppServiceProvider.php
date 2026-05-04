<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Illuminate\Pagination\Paginator;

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
         $host = request()->getHost();

    if (
        str_contains($host, 'ngrok-free.app') ||
        str_contains($host, 'ngrok.io')
    ) {
        URL::forceScheme('https');
    }

        Paginator::useBootstrapFive();
    }
}
