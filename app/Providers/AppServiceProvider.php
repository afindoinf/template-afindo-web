<?php

namespace App\Providers;

use App\Services\BarangService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(BarangService::class, function ($app) {
            return new BarangService(new \App\Models\MstBarang);
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
