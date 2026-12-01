<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PrestamoSeeder extends Seeder
{
    // Un préstamo por estado; fechas relativas a hoy para probar traslape, reportes y Regla 17
    public function run(): void
    {
        $dia = fn (int $dias, string $hora) => today()->addDays($dias)->setTimeFromTimeString($hora);

        DB::table('prestamos')->insert([
            ['id' => 1, 'usuario_id' => 3, 'operador_id' => 2, 'estado' => 'devuelto', 'fecha_inicio' => $dia(-10, '08:00'), 'fecha_fin' => $dia(-7, '17:00'), 'observaciones' => 'Práctica de redes del curso de Telemática.'],
            ['id' => 2, 'usuario_id' => 4, 'operador_id' => 2, 'estado' => 'entregado', 'fecha_inicio' => $dia(-1, '08:00'), 'fecha_fin' => $dia(1, '17:00'), 'observaciones' => null],
            ['id' => 3, 'usuario_id' => 5, 'operador_id' => 2, 'estado' => 'aprobado', 'fecha_inicio' => $dia(1, '08:00'), 'fecha_fin' => $dia(2, '17:00'), 'observaciones' => 'Presentación de proyectos finales.'],
            ['id' => 4, 'usuario_id' => 3, 'operador_id' => 2, 'estado' => 'solicitado', 'fecha_inicio' => $dia(3, '08:00'), 'fecha_fin' => $dia(5, '17:00'), 'observaciones' => null],
            // Choca con el 4 en LAP-002, pero cancelado no bloquea
            ['id' => 5, 'usuario_id' => 4, 'operador_id' => 2, 'estado' => 'cancelado', 'fecha_inicio' => $dia(4, '08:00'), 'fecha_fin' => $dia(6, '17:00'), 'observaciones' => 'Cancelado por el profesor.'],
            // Vencido: al devolverlo se aplica la Regla 17
            ['id' => 6, 'usuario_id' => 5, 'operador_id' => 2, 'estado' => 'entregado', 'fecha_inicio' => $dia(-4, '08:00'), 'fecha_fin' => $dia(-2, '17:00'), 'observaciones' => 'Préstamo vencido para probar la suspensión.'],
        ]);

        DB::table('prestamo_detalle')->insert([
            ['prestamo_id' => 1, 'equipo_id' => 1, 'fecha_devolucion' => $dia(-7, '16:00')],
            ['prestamo_id' => 1, 'equipo_id' => 6, 'fecha_devolucion' => $dia(-7, '16:00')],
            ['prestamo_id' => 2, 'equipo_id' => 1, 'fecha_devolucion' => null],
            ['prestamo_id' => 2, 'equipo_id' => 4, 'fecha_devolucion' => null],
            ['prestamo_id' => 3, 'equipo_id' => 5, 'fecha_devolucion' => null],
            ['prestamo_id' => 3, 'equipo_id' => 7, 'fecha_devolucion' => null],
            ['prestamo_id' => 4, 'equipo_id' => 2, 'fecha_devolucion' => null],
            ['prestamo_id' => 4, 'equipo_id' => 8, 'fecha_devolucion' => null],
            ['prestamo_id' => 5, 'equipo_id' => 2, 'fecha_devolucion' => null],
            ['prestamo_id' => 6, 'equipo_id' => 9, 'fecha_devolucion' => null],
        ]);
    }
}
