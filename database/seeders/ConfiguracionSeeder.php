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
        ]);
    }
}
