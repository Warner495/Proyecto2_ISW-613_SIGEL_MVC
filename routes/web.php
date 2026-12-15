<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ConfiguracionController;
use App\Http\Controllers\EquipoController;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EquipoImagenController;
use App\Http\Controllers\PrestamoController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\CalendarioController;
use App\Http\Controllers\PreferenciaController;

// Solo visitantes sin sesión
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});

// Requieren sesión
Route::middleware('auth')->group(function () {
    Route::get('/', [InicioController::class, 'index'])->name('inicio');
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
    // Preferencia de filas por página (cookie)
    Route::post('/preferencias/filas', [PreferenciaController::class, 'filas'])->name('preferencias.filas');

    // Solo el admin gestiona categorías
    Route::resource('categorias', CategoriaController::class)
        ->except('show')
        ->middleware('rol:admin');

    // Admin y operador consultan equipos; solo el admin los gestiona
    Route::resource('equipos', EquipoController::class)
        ->only(['index'])
        ->middleware('rol:admin,operador');
    Route::resource('equipos', EquipoController::class)
        ->except(['index', 'show'])
        ->middleware('rol:admin');

    // Imágenes de equipos: admin y operador las ven; solo el admin las sube
    Route::middleware('rol:admin,operador')->group(function () {
        Route::get('/equipos/{equipo}/imagenes', [EquipoImagenController::class, 'index'])->name('equipos.imagenes.index');
        Route::get('/imagenes/{imagen}', [EquipoImagenController::class, 'mostrar'])->name('imagenes.mostrar');
    });
    Route::post('/equipos/{equipo}/imagenes', [EquipoImagenController::class, 'store'])
        ->name('equipos.imagenes.store')
        ->middleware('rol:admin');
    Route::delete('/imagenes/{imagen}', [EquipoImagenController::class, 'destroy'])
        ->name('imagenes.destroy')
        ->middleware('rol:admin');

    // Solo el admin gestiona proveedores
    Route::resource('proveedores', ProveedorController::class)
        ->except('show')
        ->parameters(['proveedores' => 'proveedor'])
        ->middleware('rol:admin');

    // Solo el admin gestiona usuarios
    Route::resource('usuarios', UsuarioController::class)
        ->except('show')
        ->middleware('rol:admin');

    // Solo el admin cambia la configuración
    Route::middleware('rol:admin')->group(function () {
        Route::get('/configuracion', [ConfiguracionController::class, 'edit'])->name('configuracion.edit');
        Route::put('/configuracion', [ConfiguracionController::class, 'update'])->name('configuracion.update');
    });

    // Solo el operador registra préstamos
    Route::resource('prestamos', PrestamoController::class)
        ->only(['create', 'store'])
        ->middleware('rol:operador');

    // Admin y operador consultan préstamos
    Route::resource('prestamos', PrestamoController::class)
        ->only(['index', 'show'])
        ->middleware('rol:admin,operador');

    // Transiciones de estado: solo el operador, por PATCH (cambian datos)
    Route::patch('/prestamos/{prestamo}/{accion}', [PrestamoController::class, 'cambiarEstado'])
        ->whereIn('accion', ['aprobar', 'entregar', 'devolver', 'cancelar'])
        ->name('prestamos.estado')
        ->middleware('rol:operador');

    // Calendario: todos los roles con sesión; la semana va en la ruta
    Route::get('/calendario/{semana?}', [CalendarioController::class, 'index'])
        ->where('semana', '\d{4}-\d{2}-\d{2}')
        ->name('calendario');

    // Reportes: solo el admin
    Route::middleware('rol:admin')->prefix('reportes')->name('reportes.')->group(function () {
        Route::get('/', [ReporteController::class, 'index'])->name('index');
        Route::get('/uso', [ReporteController::class, 'uso'])->name('uso');
        Route::get('/uso/csv', [ReporteController::class, 'usoCsv'])->name('uso.csv');
        Route::get('/reservas', [ReporteController::class, 'reservas'])->name('reservas');
        Route::get('/reservas/csv', [ReporteController::class, 'reservasCsv'])->name('reservas.csv');
    });
});
