<?php

namespace App\Services;

use App\Models\Equipo;
use Illuminate\Database\Eloquent\Builder;

class ReporteService
{
    // Reporte 1: equipos ordenados por cantidad de solicitudes en el rango
    public function equiposMasUsados(string $desde, string $hasta): Builder
    {
        return Equipo::withTrashed() // incluye equipos dados de baja: el historial cuenta
            ->select('equipos.id', 'equipos.codigo', 'equipos.nombre', 'categorias.nombre as categoria')
            ->selectRaw('COUNT(prestamo_detalle.prestamo_id) as solicitudes') // sin datos del usuario: no hay riesgo de inyección
            ->join('categorias', 'categorias.id', '=', 'equipos.categoria_id')
            ->join('prestamo_detalle', 'prestamo_detalle.equipo_id', '=', 'equipos.id')
            ->join('prestamos', 'prestamos.id', '=', 'prestamo_detalle.prestamo_id')
            ->whereBetween('prestamos.fecha_inicio', ["{$desde} 00:00:00", "{$hasta} 23:59:59"]) // parámetros vinculados
            ->groupBy('equipos.id', 'equipos.codigo', 'equipos.nombre', 'categorias.nombre')
            ->orderByDesc('solicitudes')
            ->orderBy('equipos.codigo');
    }
}