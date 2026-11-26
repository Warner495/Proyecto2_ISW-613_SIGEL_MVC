<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Auditoría de solo inserción; la llenan los Observers
    public function up(): void
    {
        Schema::create('bitacora', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->nullable()->constrained('usuarios')->cascadeOnUpdate()->restrictOnDelete();
            $table->enum('accion', ['crear', 'editar', 'eliminar']);
            $table->string('entidad', 50);
            $table->unsignedBigInteger('entidad_id');
            $table->json('valores_antes')->nullable();
            $table->json('valores_despues')->nullable();
            $table->string('ip', 45);
            $table->dateTime('creado_en')->useCurrent();

            $table->index(['entidad', 'entidad_id']);
            $table->index('creado_en');
        });

        // Los triggers bloquean UPDATE y DELETE incluso fuera de Laravel
        DB::unprepared("
            CREATE TRIGGER trg_bitacora_no_update BEFORE UPDATE ON bitacora FOR EACH ROW
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La bitácora es de solo inserción'
        ");
        DB::unprepared("
            CREATE TRIGGER trg_bitacora_no_delete BEFORE DELETE ON bitacora FOR EACH ROW
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La bitácora es de solo inserción'
        ");
    }

    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS trg_bitacora_no_update');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_bitacora_no_delete');
        Schema::dropIfExists('bitacora');
    }
};
