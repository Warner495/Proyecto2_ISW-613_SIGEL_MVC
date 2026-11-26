<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categoria_id')->constrained('categorias')->cascadeOnUpdate()->restrictOnDelete();
            $table->string('codigo', 30)->unique();
            $table->string('nombre', 100);
            $table->string('descripcion', 500)->nullable();
            $table->enum('estado', ['disponible', 'mantenimiento', 'baja'])->default('disponible');
            $table->unsignedInteger('version')->default(1); // concurrencia optimista
            $table->dateTime('creado_en')->useCurrent();
            $table->dateTime('actualizado_en')->useCurrent()->useCurrentOnUpdate();
            $table->dateTime('eliminado_en')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipos');
    }
};
