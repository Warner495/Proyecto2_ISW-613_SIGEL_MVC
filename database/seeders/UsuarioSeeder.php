<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('usuarios')->insert([
            ['id' => 1, 'rol_id' => 1, 'nombre' => 'Administrador SIGEL', 'correo' => 'admin@sigel.local', 'password_hash' => Hash::make('Admin2026!')],
            ['id' => 2, 'rol_id' => 2, 'nombre' => 'Operador de Laboratorio', 'correo' => 'operador@sigel.local', 'password_hash' => Hash::make('Operador2026!')],
            // Profesores sin contraseña: no ingresan
            ['id' => 3, 'rol_id' => 3, 'nombre' => 'Ana Rodríguez Mora', 'correo' => 'ana.rodriguez@sigel.local', 'password_hash' => null],
            ['id' => 4, 'rol_id' => 3, 'nombre' => 'Carlos Jiménez Solís', 'correo' => 'carlos.jimenez@sigel.local', 'password_hash' => null],
            ['id' => 5, 'rol_id' => 3, 'nombre' => 'María Fernández Quesada', 'correo' => 'maria.fernandez@sigel.local', 'password_hash' => null],
        ]);
    }
}
