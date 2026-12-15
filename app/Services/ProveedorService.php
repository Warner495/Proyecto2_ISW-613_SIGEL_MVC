<?php

namespace App\Services;

use App\Models\Proveedor;
use Illuminate\Validation\ValidationException;

class ProveedorService
{
    public function eliminar(Proveedor $proveedor): void
    {
        // No se elimina un proveedor con equipos asociados
        if ($proveedor->equipos()->exists()) {
            throw ValidationException::withMessages(['proveedor' => 'El proveedor tiene equipos asociados.']);
        }

        $proveedor->delete(); // SoftDeletes: solo llena eliminado_en
    }
}