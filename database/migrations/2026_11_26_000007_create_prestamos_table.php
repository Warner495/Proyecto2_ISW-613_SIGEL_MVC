<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // usuario_id = profesor que recibe; operador_id = quien registra
    public function up(): void
    {
        Schema::create('prestamos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('usuarios')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('operador_id')->constrained('usuarios')->cascadeOnUpdate()->restrictOnDelete();
            $table->enum('estado', ['solicitado', 'aprobado', 'entregado', 'devuelto', 'cancelado'])->default('solicitado');
            $table->dateTime('fecha_inicio');
            $table->dateTime('fecha_fin');
            $table->string('observaciones', 500)->nullable();
            $table->dateTime('creado_en')->useCurrent();
            $table->dateTime('actualizado_en')->useCurrent()->useCurrentOnUpdate();

            $table->index(['estado', 'fecha_inicio', 'fecha_fin']); // consulta de traslape
        });

        DB::statement('ALTER TABLE prestamos ADD CONSTRAINT chk_prestamos_fechas CHECK (fecha_fin > fecha_inicio)');
    }

    public function down(): void
    {
        Schema::dropIfExists('prestamos');
    }
};
