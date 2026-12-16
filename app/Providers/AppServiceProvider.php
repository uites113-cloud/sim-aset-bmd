<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        // Di Vercel TLS diakhiri di proxy, paksa URL https agar form & redirect tidak 'mixed content'.
        if (getenv('VERCEL') || getenv('FORCE_HTTPS')) {
            URL::forceScheme('https');
        }
    }
}
