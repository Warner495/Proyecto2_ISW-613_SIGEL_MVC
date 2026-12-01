<?php

namespace App\Services;

use App\Models\Rol;
use App\Models\Usuario;

class UsuarioService
{
    public function crear(array $datos): Usuario
    {
        $usuario = new Usuario($datos); // solo toma nombre y correo ($fillable)
        $usuario->rol_id = $datos['rol_id']; // asignación explícita: rol_id no es fillable
        $usuario->password_hash = $this->esProfesor($datos['rol_id']) ? null : $datos['password']; // el cast 'hashed' lo cifra
        $usuario->save();

        return $usuario;
    }

    // Los profesores no ingresan, nunca tienen contraseña
    private function esProfesor(int|string $rolId): bool
    {
        return Rol::find($rolId)?->nombre === Rol::PROFESOR;
    }
}