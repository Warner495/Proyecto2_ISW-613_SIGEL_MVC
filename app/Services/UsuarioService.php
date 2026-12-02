<?php

namespace App\Services;

use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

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

    public function actualizar(Usuario $usuario, array $datos): Usuario
    {
        $activo = (bool) ($datos['activo'] ?? false); // checkbox sin marcar no se envía

        // El admin no puede quitarse su rol ni desactivarse
        if ($usuario->is(Auth::user()) && ($datos['rol_id'] != $usuario->rol_id || ! $activo)) {
            throw ValidationException::withMessages(['rol_id' => 'No puede cambiar su propio rol ni desactivarse.']);
        }

        $usuario->fill($datos); // nombre y correo
        $usuario->rol_id = $datos['rol_id'];
        $usuario->activo = $activo;

        if ($this->esProfesor($datos['rol_id'])) {
            $usuario->password_hash = null;
        } elseif (! empty($datos['password'])) {
            $usuario->password_hash = $datos['password'];
            // Contraseña nueva = desbloqueo automático
            $usuario->intentos_fallidos = 0;
            $usuario->bloqueado_hasta = null;
        }

        $usuario->save();

        return $usuario;
    }

    public function eliminar(Usuario $usuario): void
    {
        if ($usuario->is(Auth::user())) {
            throw ValidationException::withMessages(['usuario' => 'No puede eliminarse a sí mismo.']);
        }

        // Igual que en el Proyecto 1: no se elimina un profesor con préstamos activos
        if ($usuario->prestamos()->activos()->exists()) {
            throw ValidationException::withMessages(['usuario' => 'El usuario tiene préstamos activos.']);
        }

        $usuario->delete(); // SoftDeletes: solo llena eliminado_en
    }

    // Los profesores no ingresan, nunca tienen contraseña
    private function esProfesor(int|string $rolId): bool
    {
        return Rol::find($rolId)?->nombre === Rol::PROFESOR;
    }
}