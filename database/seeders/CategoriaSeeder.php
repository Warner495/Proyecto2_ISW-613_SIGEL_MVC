<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('categorias')->insert([
            ['id' => 1, 'nombre' => 'Computadoras portátiles', 'dias_max_prestamo' => 7],
            ['id' => 2, 'nombre' => 'Proyectores', 'dias_max_prestamo' => 3],
            ['id' => 3, 'nombre' => 'Redes y comunicaciones', 'dias_max_prestamo' => 14],
            ['id' => 4, 'nombre' => 'Electrónica', 'dias_max_prestamo' => 10],
        ]);
    }
}
