<?php

namespace App\Services;

use App\Models\Equipo;
use App\Models\Prestamo;
use App\Models\Usuario;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Events\PrestamoEstadoCambiado;
use App\Models\Configuracion;

class PrestamoService
{
        // Única definición de las transiciones de estado (enunciado 6.2: cada transición en un solo lugar)
    private const TRANSICIONES = [
        'aprobar' => ['desde' => ['solicitado'], 'hacia' => 'aprobado'],
        'entregar' => ['desde' => ['aprobado'], 'hacia' => 'entregado'],
        'devolver' => ['desde' => ['entregado'], 'hacia' => 'devuelto'],
        'cancelar' => ['desde' => ['solicitado', 'aprobado'], 'hacia' => 'cancelado'],
    ];

    public function __construct(private HorarioAtencionService $horario)
    {
    }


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
    // Acciones posibles según el estado actual (para los botones de la vista)
    public function accionesDisponibles(Prestamo $prestamo): array
    {
        return array_keys(array_filter(self::TRANSICIONES, fn ($t) => in_array($prestamo->estado, $t['desde'], true)));
    }

    // Desde el calendario: el día elegido, de la hora de apertura a la de cierre (Regla 5)
    public function fechasSugeridas(?string $fecha): array
    {
        if (! $fecha || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha)) {
            return [null, null];
        }

        $horario = $this->horario->horario();

        return ["{$fecha}T{$horario['inicio']}", "{$fecha}T{$horario['fin']}"];
    }

    public function cambiarEstado(Prestamo $prestamo, string $accion): Prestamo
    {
        $transicion = self::TRANSICIONES[$accion] ?? $this->fallar('estado', 'Acción no válida.');

        [$actual, $anterior] = DB::transaction(function () use ($prestamo, $accion, $transicion) {
            // Bloqueo de fila: dos operadores no pueden cambiar el mismo préstamo a la vez
            $actual = Prestamo::lockForUpdate()->findOrFail($prestamo->id);

            if (! in_array($actual->estado, $transicion['desde'], true)) {
                $this->fallar('estado', "No se puede {$accion} un préstamo {$actual->estado}.");
            }

            // Regla 5 (Deiner): entregar y devolver solo dentro del horario de atención
            if (in_array($accion, ['entregar', 'devolver'], true)) {
                $this->horario->validarAhora();
            }

            $anterior = $actual->estado;
            $actual->estado = $transicion['hacia']; // asignación explícita: estado no es fillable
            $actual->save();

            if ($accion === 'devolver') {
                $this->registrarDevolucion($actual);
            }

            return [$actual, $anterior];
        });

        // Evento de Deiner: correo al profesor (se dispara después de confirmar la transacción)
        event(new PrestamoEstadoCambiado($actual, $anterior));

        return $actual;
    }

    private function registrarDevolucion(Prestamo $prestamo): void
    {
        $ahora = now();

        // Fecha de devolución en cada equipo del préstamo (tabla prestamo_detalle)
        DB::table('prestamo_detalle')->where('prestamo_id', $prestamo->id)->update(['fecha_devolucion' => $ahora]);

        // Regla 17: devolver después de la fecha de fin suspende al profesor N días
        if ($ahora->greaterThan($prestamo->fecha_fin)) {
            $dias = (int) Configuracion::valor('dias_suspension', 3);
            $hasta = $ahora->copy()->addDays($dias);
            $profesor = $prestamo->usuario;

            // Si ya tenía una suspensión más larga, se respeta la mayor
            if (! $profesor->suspendido_hasta || $hasta->greaterThan($profesor->suspendido_hasta)) {
                $profesor->suspendido_hasta = $hasta;
                $profesor->save(); // la bitácora lo registra
            }
        }
    }
    private function fallar(string $campo, string $mensaje): never
    {
        throw ValidationException::withMessages([$campo => $mensaje]);
    }
}