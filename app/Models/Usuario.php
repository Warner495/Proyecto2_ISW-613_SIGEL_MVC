<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Usuario extends Authenticatable
{
    use SoftDeletes;

    protected $table = 'usuarios';

    // Columnas en español en lugar de created_at, updated_at y deleted_at
    public const CREATED_AT = 'creado_en';
    public const UPDATED_AT = 'actualizado_en';
    public const DELETED_AT = 'eliminado_en';

    // rol_id, activo, bloqueos y suspensión se asignan a mano en los servicios
    protected $fillable = ['nombre', 'correo'];

    protected $hidden = ['password_hash', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password_hash' => 'hashed',
            'activo' => 'boolean',
            'bloqueado_hasta' => 'datetime',
            'suspendido_hasta' => 'datetime',
        ];
    }

    // Auth::attempt compara contra esta columna
    public function getAuthPasswordName(): string
    {
        return 'password_hash';
    }

    public function rol(): BelongsTo
    {
        return $this->belongsTo(Rol::class);
    }

    // Préstamos que recibe como profesor
    public function prestamos(): HasMany
    {
        return $this->hasMany(Prestamo::class, 'usuario_id');
    }

    // Préstamos que registró como operador
    public function prestamosRegistrados(): HasMany
    {
        return $this->hasMany(Prestamo::class, 'operador_id');
    }

    public function tieneRol(string ...$roles): bool
    {
        return in_array($this->rol->nombre, $roles, true);
    }

    // Regla 17: la suspensión termina sola cuando la fecha pasa
    public function estaSuspendido(): bool
    {
        return $this->suspendido_hasta?->isFuture() ?? false;
    }
}
