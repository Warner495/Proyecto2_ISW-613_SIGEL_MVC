<?php

namespace App\Policies;

use App\Models\Prestamo;
use App\Models\Rol;
use App\Models\Usuario;

// Quién puede hacer qué con un préstamo: todas las reglas de permiso en un solo lugar
class PrestamoPolicy
{
    // Ver el listado: admin y operador
    public function viewAny(Usuario $usuario): bool
    {
        return $usuario->tieneRol(Rol::ADMIN, Rol::OPERADOR);
    }

    public function view(Usuario $usuario, Prestamo $prestamo): bool
    {
        return $this->viewAny($usuario);
    }

    // Solo el operador registra préstamos
    public function create(Usuario $usuario): bool
    {
        return $usuario->tieneRol(Rol::OPERADOR);
    }

    // Aprobar, entregar, devolver y cancelar: solo el operador
    public function cambiarEstado(Usuario $usuario, Prestamo $prestamo): bool
    {
        return $usuario->tieneRol(Rol::OPERADOR);
    }
}