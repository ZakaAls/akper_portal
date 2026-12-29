<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $host = (string) ($_SERVER['HTTP_X_FORWARDED_HOST'] ?? '') . ' ' . (string) ($_SERVER['HTTP_HOST'] ?? '');

        if (
            $this->app->environment('production')
            || str_contains($host, 'vercel.app')
            || isset($_SERVER['VERCEL'])
            || getenv('VERCEL') === '1'
            || str_starts_with((string) config('app.url'), 'https://')
        ) {
            URL::forceScheme('https');
        }
    }
}