<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Prestamo extends Model
{
    protected $table = 'prestamos';

    public const CREATED_AT = 'creado_en';
    public const UPDATED_AT = 'actualizado_en';

    // Estados que bloquean el equipo
    public const ESTADOS_ACTIVOS = ['solicitado', 'aprobado', 'entregado'];

    // estado y operador_id no son asignables: los pone PrestamoService
    protected $fillable = ['usuario_id', 'fecha_inicio', 'fecha_fin', 'observaciones'];

    protected function casts(): array
    {
        return [
            'fecha_inicio' => 'datetime',
            'fecha_fin' => 'datetime',
        ];
    }

    // Profesor que recibe
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function operador(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'operador_id');
    }

    public function equipos(): BelongsToMany
    {
        return $this->belongsToMany(Equipo::class, 'prestamo_detalle')
            ->withPivot('fecha_devolucion');
    }

    public function scopeActivos(Builder $query): void
    {
        $query->whereIn('estado', self::ESTADOS_ACTIVOS);
    }
}
