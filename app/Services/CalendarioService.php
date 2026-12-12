<?php

namespace App\Services;

use App\Models\Equipo;
use Carbon\Exceptions\InvalidFormatException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class CalendarioService
{
    // Lunes de la semana pedida; sin semana, la actual
    public function inicioSemana(?string $semana): Carbon
    {
        try {
            $fecha = $semana ? Carbon::parse($semana) : now();
        } catch (InvalidFormatException) {
            abort(404); // fecha imposible en la URL, ej. 2026-13-45
        }

        return $fecha->startOfWeek(Carbon::MONDAY)->startOfDay();
    }

    // Lunes a viernes: el fin de semana no se presta (Regla 5)
    public function dias(Carbon $lunes): array
    {
        return array_map(fn ($i) => $lunes->copy()->addDays($i), range(0, 4));
    }

    // Matriz equipo × día: cada celda tiene el préstamo activo de ese día, o null si está libre
    public function matriz(Carbon $lunes): Collection
    {
        $viernes = $lunes->copy()->addDays(4)->endOfDay();

        // with(): los préstamos de todos los equipos en una sola consulta (evita N+1)
        $equipos = Equipo::with(['prestamos' => fn ($q) => $q->activos()
                ->where('fecha_inicio', '<=', $viernes)
                ->where('fecha_fin', '>=', $lunes)
                ->with('usuario:id,nombre')])
            ->where('estado', '!=', 'baja')
            ->orderBy('codigo')
            ->get();

        return $equipos->map(fn ($equipo) => [
            'equipo' => $equipo,
            'celdas' => array_map(fn ($dia) => $equipo->prestamos->first(
                fn ($p) => $p->fecha_inicio->lte($dia->copy()->endOfDay()) && $p->fecha_fin->gte($dia)
            ), $this->dias($lunes)),
        ]);
    }
}