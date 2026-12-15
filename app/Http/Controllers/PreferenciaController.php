<?php

namespace App\Http\Controllers;

use App\Http\Requests\PreferenciaRequest;

class PreferenciaController extends Controller
{
    public function filas(PreferenciaRequest $request)
    {
        // Cookie por 30 días cifrada y la marcada HttpOnly
        $cookie = cookie('filas_por_pagina', $request->validated('filas'), 60 * 24 * 30);

        return back()->withCookie($cookie)->with('exito', 'Preferencia guardada.');
    }
}