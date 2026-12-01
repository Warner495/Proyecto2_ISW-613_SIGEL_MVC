<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rol_id')->constrained('roles')->cascadeOnUpdate()->restrictOnDelete();
            $table->string('nombre', 100);
            $table->string('correo', 150)->unique();
            $table->string('password_hash')->nullable(); // NULL: los profesores no ingresan
            $table->rememberToken(); // reemplaza la tabla auth_tokens del Proyecto 1
            $table->boolean('activo')->default(true);
            $table->unsignedTinyInteger('intentos_fallidos')->default(0); // máximo 3
            $table->dateTime('bloqueado_hasta')->nullable();
            $table->dateTime('suspendido_hasta')->nullable(); // Regla 17
            $table->dateTime('creado_en')->useCurrent();
            $table->dateTime('actualizado_en')->useCurrent()->useCurrentOnUpdate();
            $table->dateTime('eliminado_en')->nullable(); // SoftDeletes
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};
