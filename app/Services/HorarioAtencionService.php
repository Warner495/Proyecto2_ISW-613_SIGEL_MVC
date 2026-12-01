<?php

namespace App\Services;

use App\Models\Configuracion;
use Carbon\CarbonInterface;
use Illuminate\Validation\ValidationException;

// Regla 5: horario de atención
class HorarioAtencionService
{
    // Se lee en cada validación: el cambio del admin surte efecto sin tocar código
    public function horario(): array
    {
        $valores = Configuracion::whereIn('clave', ['hora_inicio', 'hora_fin'])->pluck('valor', 'clave');

        return [
            'inicio' => $valores['hora_inicio'] ?? '08:00',
            'fin' => $valores['hora_fin'] ?? '17:00',
        ];
    }

    // Lunes a viernes; se compara en H:i, así 17:00:59 entra y 17:01 no
    public function dentroDeHorario(CarbonInterface $momento): bool
    {
        $horario = $this->horario();
        $hora = $momento->format('H:i');

        return $momento->isWeekday() && $hora >= $horario['inicio'] && $hora <= $horario['fin'];
    }

    // Para entregar y devolver; lo llamará PrestamoService
    public function validarAhora(): void
    {
        if (! $this->dentroDeHorario(now())) {
            throw ValidationException::withMessages(['horario' => $this->mensaje()]);
        }
    }

    public function mensaje(): string
    {
        $horario = $this->horario();

        return "Fuera del horario de atención: lunes a viernes de {$horario['inicio']} a {$horario['fin']}.";
    }
}
