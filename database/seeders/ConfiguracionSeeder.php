<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ConfiguracionSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('configuracion')->insert([
            ['clave' => 'dias_suspension', 'valor' => '3'], // Regla 17
            ['clave' => 'hora_inicio', 'valor' => '08:00'], // Regla 5
            ['clave' => 'hora_fin', 'valor' => '17:00'],    // Regla 5
        ]);
    }
}
