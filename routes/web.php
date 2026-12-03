<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\InicioController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\CategoriaController;


// Solo visitantes sin sesión
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});

// Requieren sesión
Route::middleware('auth')->group(function () {
    Route::get('/', [InicioController::class, 'index'])->name('inicio');
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
    // Solo el admin gestiona categorías
    Route::resource('categorias', CategoriaController::class)
    ->except('show')
    ->middleware('rol:admin');
    
    // Solo el admin gestiona usuarios
    Route::resource('usuarios', UsuarioController::class)
    ->except('show')
    ->middleware('rol:admin');
});
