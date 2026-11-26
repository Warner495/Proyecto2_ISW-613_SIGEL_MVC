<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categorias', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 80)->unique();
            $table->unsignedTinyInteger('dias_max_prestamo')->default(7);
            $table->dateTime('creado_en')->useCurrent();
            $table->dateTime('actualizado_en')->useCurrent()->useCurrentOnUpdate();
            $table->dateTime('eliminado_en')->nullable();
        });

        // El Schema Builder no tiene CHECK; respaldo en la BD además del Form Request
        DB::statement('ALTER TABLE categorias ADD CONSTRAINT chk_categorias_dias CHECK (dias_max_prestamo BETWEEN 1 AND 90)');
    }

    public function down(): void
    {
        Schema::dropIfExists('categorias');
    }
};
