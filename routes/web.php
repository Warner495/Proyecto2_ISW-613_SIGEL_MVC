<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\InicioController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ConfiguracionController;
use App\Http\Controllers\EquipoController;
use App\Http\Controllers\ProveedorController;


// Solo visitantes sin sesión
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});

// Requieren sesión
Route::middleware('auth')->group(function () {
    Route::get('/', [InicioController::class, 'index'])->name('inicio');
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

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
    
    // Solo el admin gestiona usuarios
    ->except('show')
    ->middleware('rol:admin');

    Route::resource('proveedores', ProveedorController::class)
        ->except('show')
        ->parameters(['proveedores' => 'proveedor'])
        ->middleware('rol:admin');
    
    Route::resource('usuarios', UsuarioController::class)
    ->except('show')
    ->middleware('rol:admin');

    Route::middleware('rol:admin')->group(function () {
    Route::get('/configuracion', [ConfiguracionController::class, 'edit'])->name('configuracion.edit');
    Route::put('/configuracion', [ConfiguracionController::class, 'update'])->name('configuracion.update');
});
});
