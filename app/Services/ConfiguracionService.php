<?php

namespace App\Services;

use App\Models\Configuracion;
use Illuminate\Support\Facades\DB;

class ConfiguracionService
{
    private const CLAVES = ['hora_inicio', 'hora_fin', 'dias_suspension'];

    public function valores(): array
    {
        return Configuracion::whereIn('clave', self::CLAVES)->pluck('valor', 'clave')->all();
    }

    public function actualizar(array $datos): void
    {
        // Todo o nada, no puede quedar la hora de inicio nueva con la de fin vieja
        DB::transaction(function () use ($datos) {
            foreach (self::CLAVES as $clave) {
                $fila = Configuracion::where('clave', $clave)->firstOrFail();
                $fila->update(['valor' => $datos[$clave]]); // por el modelo, para que el Observer lo registre en la bitácora
            }
        });
    }
}