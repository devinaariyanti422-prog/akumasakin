<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // On Vercel serverless, move storage path to /tmp so Laravel never hits read-only filesystem errors
        if (isset($_SERVER['VERCEL']) || env('VERCEL')) {
            $this->app->useStoragePath('/tmp/storage');
        }
    }

    public function boot(): void
    {
        // Force HTTPS URLs in production / Vercel
        if ($this->app->environment('production') || isset($_SERVER['VERCEL']) || env('VERCEL')) {
            URL::forceScheme('https');
        }
    }
}
