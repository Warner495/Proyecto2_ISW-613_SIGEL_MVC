<?php

namespace App\Rules;

use App\Services\HorarioAtencionService;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Carbon;

// Regla 5 para fecha_inicio y fecha_fin en el Form Request del préstamo
class DentroDeHorario implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        try {
            $momento = Carbon::parse($value);
        } catch (\Throwable) {
            return; // el formato lo valida la regla 'date'
        }

        $horario = app(HorarioAtencionService::class);

        if (! $horario->dentroDeHorario($momento)) {
            $fail($horario->mensaje());
        }
    }
}
