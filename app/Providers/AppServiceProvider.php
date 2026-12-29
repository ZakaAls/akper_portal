<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
{
    if (
        $this->app->environment('production')
        || isset($_SERVER['VERCEL'])
        || getenv('VERCEL') === '1'
        || str_starts_with((string) config('app.url'), 'https://')
    ) {
        URL::forceScheme('https');
    }
}

}