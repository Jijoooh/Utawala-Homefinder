<?php

namespace App\Providers;

use App\Services\MpesaService;
use Illuminate\Support\ServiceProvider;

class MpesaServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton('mpesa', function () {
            return new MpesaService();
        });

        $this->app->singleton(MpesaService::class, function () {
            return new MpesaService();
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
