<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Configuracion;
use App\Models\Usuario;
use App\Observers\BitacoraObserver;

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
        // Modelos auditados en la bitácora, cada módulo agrega aquí su modelo
        Usuario::observe(BitacoraObserver::class);
        Configuracion::observe(BitacoraObserver::class);
    }
}
