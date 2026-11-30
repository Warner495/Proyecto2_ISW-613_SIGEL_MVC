<?php

namespace App\Services;

use App\Models\Usuario;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthService
{
    private const MAX_INTENTOS = 3;
    private const MINUTOS_BLOQUEO = 15;

    public function iniciarSesion(string $correo, string $password, bool $recordar): void
    {
        $usuario = Usuario::where('correo', $correo)->first();

        if ($usuario?->bloqueado_hasta?->isFuture()) {
            $this->fallar('Cuenta bloqueada por intentos fallidos. Intente de nuevo más tarde.');
        }

        // Profesores (sin contraseña) e inactivos no ingresan; mismo mensaje para no revelar cuál falló
        if (! $usuario || ! $usuario->activo || $usuario->password_hash === null) {
            $this->fallar();
        }

        // attempt() verifica el hash y, si $recordar, crea la cookie con remember_token
        if (! Auth::attempt(['correo' => $correo, 'password' => $password], $recordar)) {
            $this->registrarFallo($usuario);
            $this->fallar();
        }

        $usuario->intentos_fallidos = 0;
        $usuario->bloqueado_hasta = null;
        $usuario->saveQuietly(); // saveQuietly: los contadores de login no van a la bitácora
    }

    private function registrarFallo(Usuario $usuario): void
    {
        $usuario->intentos_fallidos++;

        if ($usuario->intentos_fallidos >= self::MAX_INTENTOS) {
            $usuario->bloqueado_hasta = now()->addMinutes(self::MINUTOS_BLOQUEO);
            $usuario->intentos_fallidos = 0;
        }

        $usuario->saveQuietly();
    }

    private function fallar(string $mensaje = 'Correo o contraseña incorrectos.'): never
    {
        throw ValidationException::withMessages(['correo' => $mensaje]);
    }
}
