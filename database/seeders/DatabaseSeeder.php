<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // Orden según las llaves foráneas
    public function run(): void
    {
        $this->call([
            RolSeeder::class,
            UsuarioSeeder::class,
            CategoriaSeeder::class,
            EquipoSeeder::class,
            PrestamoSeeder::class,
            ConfiguracionSeeder::class,
        ]);
    }
}
