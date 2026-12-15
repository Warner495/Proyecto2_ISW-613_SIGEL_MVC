<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

// Lee la cookie de filas por página y la valida contra una lista blanca
class PreferenciaFilas
{
    public const OPCIONES = [5, 10, 25, 50];
    public const POR_DEFECTO = 10;

    public function handle(Request $request, Closure $next): Response
    {
        $valor = (int) $request->cookie('filas_por_pagina');

        // Lista blanca: cualquier otro valor (alterado o vacío) usa el de por defecto
        $filas = in_array($valor, self::OPCIONES, true) ? $valor : self::POR_DEFECTO;

        $request->attributes->set('filas', $filas); // para los controladores
        View::share('filasPorPagina', $filas);       // para las vistas

        return $next($request);
    }
}