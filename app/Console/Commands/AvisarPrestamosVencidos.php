<?php

namespace App\Console\Commands;

use App\Mail\PrestamoVencidoMail;
use App\Models\Prestamo;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class AvisarPrestamosVencidos extends Command
{
    protected $signature = 'prestamos:avisar-vencidos';

    protected $description = 'Encola un correo para cada profesor con un préstamo entregado y vencido';

    public function handle(): int
    {
        // Vencido = sigue entregado y la fecha de fin ya pasó
        $vencidos = Prestamo::with('usuario', 'equipos')
            ->where('estado', 'entregado')
            ->where('fecha_fin', '<', now())
            ->get();

        foreach ($vencidos as $prestamo) {
            // queue(): el envío va a la tabla jobs, no se hace aquí
            Mail::to($prestamo->usuario->correo)->queue(new PrestamoVencidoMail($prestamo));
        }

        $this->info("Avisos encolados: {$vencidos->count()}");

        return self::SUCCESS;
    }
}