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
        // Di hosting (Render) HTTPS diterminasi oleh proxy, jadi paksa tautan
        // (termasuk tautan di QR Code) memakai https.
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
