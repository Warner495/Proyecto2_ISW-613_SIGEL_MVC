<?php

namespace App\Http\Controllers;

use App\Services\CalendarioService;

class CalendarioController extends Controller
{
    public function __construct(private CalendarioService $calendario)
    {
    }

    // {semana}: cualquier fecha de esa semana, viene en la ruta
    public function index(?string $semana = null)
    {
        $lunes = $this->calendario->inicioSemana($semana);

        return view('calendario.index', [
            'lunes' => $lunes,
            'dias' => $this->calendario->dias($lunes),
            'filas' => $this->calendario->matriz($lunes),
            'anterior' => $lunes->copy()->subWeek()->toDateString(),
            'siguiente' => $lunes->copy()->addWeek()->toDateString(),
        ]);
    }
}