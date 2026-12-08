<?php

namespace App\Services;

use App\Models\Equipo;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EquipoService
{
    public function actualizar(Equipo $equipo, array $datos): void
    {
        DB::transaction(function () use ($equipo, $datos) {
            // Bloqueo de fila: nadie más modifica este equipo hasta terminar la transacción
            $actual = Equipo::lockForUpdate()->findOrFail($equipo->id);

            // Concurrencia optimista: si la versión cambió, otro usuario lo editó mientras tanto
            if ((int) $datos['version'] !== $actual->version) {
                throw ValidationException::withMessages(['version' => 'Otro usuario modificó este equipo. Recargue la página e intente de nuevo.']);
            }

            // Un equipo prestado no puede pasar a mantenimiento o baja
            if ($datos['estado'] !== 'disponible' && $actual->prestamos()->activos()->exists()) {
                throw ValidationException::withMessages(['estado' => 'El equipo tiene préstamos activos; no puede pasar a ' . $datos['estado'] . '.']);
            }

            $actual->fill($datos);                // categoria, proveedor, codigo, nombre, descripcion
            $actual->estado = $datos['estado'];   // asignación explícita: no es fillable
            $actual->version++;
            $actual->save();
        });
    }

    public function eliminar(Equipo $equipo): void
    {
        // Igual que en el Proyecto 1: no se elimina un equipo con préstamos activos
        if ($equipo->prestamos()->activos()->exists()) {
            throw ValidationException::withMessages(['equipo' => 'El equipo tiene préstamos activos.']);
        }

        $equipo->delete(); // SoftDeletes: el historial de préstamos se conserva
    }
}