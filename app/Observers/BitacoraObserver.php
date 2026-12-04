<?php

namespace App\Observers;

use App\Models\Bitacora;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;


class BitacoraObserver
{
    public function created(Model $modelo): void
    {
        $this->registrar('crear', $modelo, null, $this->limpiar($modelo, $modelo->getAttributes()));
    }

    public function updated(Model $modelo): void
    {
        $despues = $this->limpiar($modelo, $modelo->getChanges());

        if ($despues === []) {
            return; // solo cambiaron columnas ignoradas
        }

        // Antes, solo los campos que cambiaron
        $antes = array_intersect_key($this->limpiar($modelo, $modelo->getOriginal()), $despues);

        $this->registrar('editar', $modelo, $antes, $despues);
    }

    public function deleted(Model $modelo): void
    {
        $this->registrar('eliminar', $modelo, $this->limpiar($modelo, $modelo->getOriginal()), null);
    }

    // Quita fechas automáticas y remember_token; los campos ocultos como contraseña se registran sin su valor
    private function limpiar(Model $modelo, array $valores): array
    {
        $ignorar = array_filter([$modelo->getCreatedAtColumn(), $modelo->getUpdatedAtColumn(), 'remember_token']);
        $valores = array_diff_key($valores, array_flip($ignorar));

        foreach ($modelo->getHidden() as $campo) {
            if (array_key_exists($campo, $valores)) {
                $valores[$campo] = '[oculto]';
            }
        }

        return $valores;
    }

    private function registrar(string $accion, Model $modelo, ?array $antes, ?array $despues): void
    {
        Bitacora::create([
            'usuario_id' => Auth::id(), 
            'accion' => $accion,
            'entidad' => $modelo->getTable(),
            'entidad_id' => $modelo->getKey(),
            'valores_antes' => $antes,
            'valores_despues' => $despues,
            'ip' => request()->ip() ?? '127.0.0.1',
        ]);
    }
}