<?php

namespace App\Services;

use App\Models\Equipo;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Prestamo;
use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Support\Collection;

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
    // Reporte 2: qué equipos reservó cada profesor en el rango
    public function reservasPorUsuario(string $desde, string $hasta, ?int $usuarioId): Builder
    {
        return Prestamo::query()
            ->select('prestamos.id', 'usuarios.nombre as profesor', 'equipos.codigo', 'equipos.nombre as equipo',
                'prestamos.fecha_inicio', 'prestamos.fecha_fin', 'prestamos.estado')
            ->join('usuarios', 'usuarios.id', '=', 'prestamos.usuario_id')
            ->join('prestamo_detalle', 'prestamo_detalle.prestamo_id', '=', 'prestamos.id')
            ->join('equipos', 'equipos.id', '=', 'prestamo_detalle.equipo_id')
            ->where('prestamos.estado', '!=', 'cancelado') // un préstamo cancelado no es una reserva
            ->whereBetween('prestamos.fecha_inicio', ["{$desde} 00:00:00", "{$hasta} 23:59:59"])
            ->when($usuarioId, fn ($q, $id) => $q->where('prestamos.usuario_id', $id))
            ->orderBy('usuarios.nombre')
            ->orderBy('prestamos.fecha_inicio');
    }

    // Opciones del combo de profesores
    public function profesores(): Collection
    {
        return Usuario::whereHas('rol', fn ($q) => $q->where('nombre', Rol::PROFESOR))
            ->orderBy('nombre')
            ->get(['id', 'nombre']);
    }

    // Inyección CSV: Excel ejecuta como fórmula lo que empieza con = + - @
    public function csvSeguro(mixed $valor): string
    {
        $valor = (string) $valor;

        return $valor !== '' && in_array($valor[0], ['=', '+', '-', '@', "\t", "\r"], true) ? "'" . $valor : $valor;
    }
}