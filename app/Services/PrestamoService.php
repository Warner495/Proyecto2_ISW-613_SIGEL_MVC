<?php

namespace App\Services;

use App\Models\Equipo;
use App\Models\Prestamo;
use App\Models\Usuario;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PrestamoService
{
    public function crear(array $datos): Prestamo
    {
        return DB::transaction(function () use ($datos) {
            $inicio = Carbon::parse($datos['fecha_inicio']);
            $fin = Carbon::parse($datos['fecha_fin']);

            // Regla 17: un profesor suspendido por mora no puede pedir préstamos
            $profesor = Usuario::findOrFail($datos['usuario_id']);
            if ($profesor->estaSuspendido()) {
                $this->fallar('usuario_id', 'El profesor está suspendido hasta el ' . $profesor->suspendido_hasta->format('d/m/Y H:i') . '.');
            }

            // Bloqueo de fila: dos operadores no pueden prestar el mismo equipo a la vez
            $equipos = Equipo::with('categoria')->whereIn('id', $datos['equipos'])->lockForUpdate()->get();

            $noDisponibles = $equipos->where('estado', '!=', 'disponible');
            if ($noDisponibles->isNotEmpty()) {
                $this->fallar('equipos', 'No están disponibles: ' . $noDisponibles->pluck('codigo')->join(', ') . '.');
            }

            // Duración máxima: la menor de las categorías de los equipos elegidos
            $diasMax = $equipos->min(fn ($equipo) => $equipo->categoria->dias_max_prestamo);
            if ($inicio->diffInDays($fin) > $diasMax) {
                $this->fallar('fecha_fin', "El préstamo no puede durar más de {$diasMax} días para estos equipos.");
            }

            // Traslape: existente.inicio < nuevo.fin y existente.fin > nuevo.inicio
            $ocupados = $equipos->filter(fn ($equipo) => $equipo->prestamos()
                ->activos()
                ->where('fecha_inicio', '<', $fin)
                ->where('fecha_fin', '>', $inicio)
                ->exists());
            if ($ocupados->isNotEmpty()) {
                $this->fallar('equipos', 'Ya están prestados en esas fechas: ' . $ocupados->pluck('codigo')->join(', ') . '.');
            }

            $prestamo = new Prestamo($datos);       // usuario_id, fechas, observaciones
            $prestamo->operador_id = Auth::id();    // quién registra: nunca viene del formulario
            $prestamo->save();                      // estado: 'solicitado' por defecto en la BD
            $prestamo->equipos()->attach($equipos->pluck('id'));

            return $prestamo;
        });
    }

    private function fallar(string $campo, string $mensaje): never
    {
        throw ValidationException::withMessages([$campo => $mensaje]);
    }
}