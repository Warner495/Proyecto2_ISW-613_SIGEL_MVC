<?php

namespace App\Http\Controllers;

use App\Http\Requests\CalendarioRequest;
use App\Models\Rol;
use App\Services\CalendarioService;
use App\Models\Prestamo;

class CalendarioController extends Controller
{
    public function __construct(private CalendarioService $calendario)
    {
    }

    // {semana}: en la ruta; categoría: en la query string
    public function index(CalendarioRequest $request, ?string $semana = null)
    {
        $lunes = $this->calendario->inicioSemana($semana);
        $categoriaId = $request->categoriaId();

        return view('calendario.index', [
            'lunes' => $lunes,
            'dias' => $this->calendario->dias($lunes),
            'filas' => $this->calendario->matriz($lunes, $categoriaId),
            'categorias' => $this->calendario->categorias(),
            'categoriaId' => $categoriaId,
            'puedeSolicitar' => $request->user()->can('create', Prestamo::class), // lo decide PrestamoPolicy
            'anterior' => $lunes->copy()->subWeek()->toDateString(),
            'siguiente' => $lunes->copy()->addWeek()->toDateString(),
        ]);
    }
}