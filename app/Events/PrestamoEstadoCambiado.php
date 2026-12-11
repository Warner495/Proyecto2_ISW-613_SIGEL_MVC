<?php

namespace App\Events;

use App\Models\Prestamo;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

// Se dispara desde PrestamoService en cada transición de estado
class PrestamoEstadoCambiado
{
    use Dispatchable, SerializesModels;

    public function __construct(public Prestamo $prestamo, public string $estadoAnterior)
    {
    }
}