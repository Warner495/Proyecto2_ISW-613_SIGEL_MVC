<?php

namespace App\Services;

use App\Models\Categoria;
use Illuminate\Validation\ValidationException;

class CategoriaService
{
    public function eliminar(Categoria $categoria): void
    {
        // No se elimina una categoría con equipos activos solo se oculta
        if ($categoria->equipos()->exists()) {
            throw ValidationException::withMessages(['categoria' => 'La categoría tiene equipos registrados.']);
        }

        $categoria->delete(); // SoftDeletes: solo llena eliminado_en
    }
}