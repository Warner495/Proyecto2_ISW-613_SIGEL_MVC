<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // N:M préstamos-equipos; la PK compuesta impide repetir un equipo en el mismo préstamo
    public function up(): void
    {
        Schema::create('prestamo_detalle', function (Blueprint $table) {
            $table->foreignId('prestamo_id')->constrained('prestamos')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('equipo_id')->constrained('equipos')->cascadeOnUpdate()->restrictOnDelete(); // el historial no se pierde
            $table->dateTime('fecha_devolucion')->nullable();

            $table->primary(['prestamo_id', 'equipo_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prestamo_detalle');
    }
};
