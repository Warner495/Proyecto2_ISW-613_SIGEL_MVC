<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Configuracion;
use App\Models\Usuario;
use App\Observers\BitacoraObserver;
use App\Models\Categoria;
use App\Models\Equipo;
use App\Models\Proveedor;
use App\Models\Prestamo;
use App\Models\EquipoImagen;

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
        Categoria::observe(BitacoraObserver::class);
        Equipo::observe(BitacoraObserver::class);
        Proveedor::observe(BitacoraObserver::class);
        EquipoImagen::observe(BitacoraObserver::class);
        Prestamo::observe(BitacoraObserver::class);
    }
}
