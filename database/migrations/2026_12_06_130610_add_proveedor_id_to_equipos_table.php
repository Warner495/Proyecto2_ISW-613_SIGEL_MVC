<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('equipos', function (Blueprint $table) {
            // Opcional: un equipo puede no tener proveedor registrado
            $table->foreignId('proveedor_id')->nullable()->after('categoria_id')
                ->constrained('proveedores')->cascadeOnUpdate()->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('equipos', function (Blueprint $table) {
            $table->dropConstrainedForeignId('proveedor_id'); // borra la FK y la columna
        });
    }
};
