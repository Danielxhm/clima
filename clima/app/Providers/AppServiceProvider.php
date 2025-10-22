<?php

namespace App\Providers;
use App\Contracts\ClimaInterface;
use App\Services\ServiceFicticio1;
use App\Services\ServiceFicticio2;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{

    public function register(): void
    {
        $this->app->bind(ClimaInterface::class, function ($app) {
            // Leemos la configuración para decidir qué servicio usar
            $provider = config('services.api_provider');

            if ($provider === 'fictitious2') {
                return new ServiceFicticio2();
            }

            // Por defecto, usamos el servicio 1
            return new ServiceFicticio1();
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
