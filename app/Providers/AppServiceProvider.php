<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Events are registered via automatic discovery (app/Listeners).
        // Laravel 12 scans Listeners by default — no manual Event::listen() needed.
    }
}
