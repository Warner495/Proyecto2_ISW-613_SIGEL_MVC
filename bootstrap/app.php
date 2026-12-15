<?php

use App\Http\Middleware\VerificarRol;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpException;
use App\Http\Middleware\PreferenciaFilas;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Uso en rutas: ->middleware('rol:admin') o 'rol:admin,operador'
        $middleware->alias(['rol' => VerificarRol::class]);
        // Corre en todas las rutas web: cookie de filas por página
        $middleware->web(append: [PreferenciaFilas::class]);
        
        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo(fn () => route('inicio'));
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // 419 = token CSRF vencido. Se volver al formulario 
        $exceptions->render(function (HttpException $e, Request $request) {
            if ($e->getStatusCode() === 419) {
                return back()
                    ->withInput($request->except(['password', 'password_confirmation']))
                    ->with('error', 'La sesión expiró. Intente de nuevo.');
            }
        });
    })->create();
