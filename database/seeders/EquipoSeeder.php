<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EquipoSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('equipos')->insert([
            ['id' => 1, 'categoria_id' => 1, 'codigo' => 'LAP-001', 'nombre' => 'Laptop Dell Latitude 5440', 'descripcion' => 'Intel Core i5, 16 GB RAM, 512 GB SSD.', 'estado' => 'disponible'],
            ['id' => 2, 'categoria_id' => 1, 'codigo' => 'LAP-002', 'nombre' => 'Laptop Lenovo ThinkPad E14', 'descripcion' => 'AMD Ryzen 5, 16 GB RAM, 512 GB SSD.', 'estado' => 'disponible'],
            ['id' => 3, 'categoria_id' => 1, 'codigo' => 'LAP-003', 'nombre' => 'Laptop HP ProBook 450', 'descripcion' => 'Teclado en revisión técnica.', 'estado' => 'mantenimiento'],
            ['id' => 4, 'categoria_id' => 2, 'codigo' => 'PRO-001', 'nombre' => 'Proyector Epson PowerLite X49', 'descripcion' => '3600 lúmenes, entrada HDMI y VGA.', 'estado' => 'disponible'],
            ['id' => 5, 'categoria_id' => 2, 'codigo' => 'PRO-002', 'nombre' => 'Proyector BenQ MS560', 'descripcion' => '4000 lúmenes, incluye control remoto.', 'estado' => 'disponible'],
            ['id' => 6, 'categoria_id' => 3, 'codigo' => 'RED-001', 'nombre' => 'Router Cisco ISR 1100', 'descripcion' => 'Para prácticas de enrutamiento.', 'estado' => 'disponible'],
            ['id' => 7, 'categoria_id' => 3, 'codigo' => 'RED-002', 'nombre' => 'Switch Cisco Catalyst 2960', 'descripcion' => '24 puertos, administrable.', 'estado' => 'disponible'],
            ['id' => 8, 'categoria_id' => 4, 'codigo' => 'ELE-001', 'nombre' => 'Kit Arduino Uno R3', 'descripcion' => 'Incluye protoboard, cables y sensores básicos.', 'estado' => 'disponible'],
            ['id' => 9, 'categoria_id' => 4, 'codigo' => 'ELE-002', 'nombre' => 'Multímetro digital Fluke 117', 'descripcion' => null, 'estado' => 'disponible'],
        ]);
    }
}
