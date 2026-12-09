<?php

namespace App\Listeners;

use App\Events\PrestamoEstadoCambiado;
use App\Mail\EstadoPrestamoMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

// ShouldQueue: no se ejecuta durante la petición, va a la tabla jobs y lo procesa queue:work
class NotificarCambioEstadoPrestamo implements ShouldQueue
{
    public function handle(PrestamoEstadoCambiado $evento): void
    {
        $prestamo = $evento->prestamo->load('usuario', 'equipos');

        Mail::to($prestamo->usuario->correo)
            ->send(new EstadoPrestamoMail($prestamo, $evento->estadoAnterior));
    }
}