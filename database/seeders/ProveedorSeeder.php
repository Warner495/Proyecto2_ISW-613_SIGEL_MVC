<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProveedorSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('proveedores')->insert([
            ['id' => 1, 'nombre' => 'SuministrosTecnologicos B.R.', 'contacto' => 'Julian Brenes', 'telefono' => '2460-1122', 'correo' => 'ventas@tecnosuministros.com', 'direccion' => 'Ciudad Quesada, San Carlos', 'descripcion' => 'Computadoras y proyectores.'],
            ['id' => 2, 'nombre' => 'Redes del Norte', 'contacto' => 'Maria Alfaro', 'telefono' => '2475-3344', 'correo' => 'info@redesdelnorte.com', 'direccion' => 'El Tanque, San Carlos', 'descripcion' => 'Equipo de redes y comunicaciones.'],
            ['id' => 3, 'nombre' => 'ElectroLab', 'contacto' => null, 'telefono' => '8888-0000', 'correo' => null, 'direccion' => null, 'descripcion' => 'Kits de electrónica e instrumentos de medición.'],
        ]);

        // Asigna proveedor a los equipos del EquipoSeeder
        DB::table('equipos')->whereIn('id', [1, 2, 3, 4, 5])->update(['proveedor_id' => 1]);
        DB::table('equipos')->whereIn('id', [6, 7])->update(['proveedor_id' => 2]);
        DB::table('equipos')->whereIn('id', [8, 9])->update(['proveedor_id' => 3]);
    }
}