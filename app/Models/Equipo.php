<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Equipo extends Model
{
    use SoftDeletes;

    protected $table = 'equipos';

    public const CREATED_AT = 'creado_en';
    public const UPDATED_AT = 'actualizado_en';
    public const DELETED_AT = 'eliminado_en';

    public const ESTADOS = ['disponible', 'mantenimiento', 'baja'];

    // estado y version no son asignables: los cambia el servicio
    protected $fillable = ['categoria_id', 'proveedor_id', 'codigo', 'nombre', 'descripcion'];

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function proveedor(): BelongsTo
    {
        return $this->belongsTo(Proveedor::class);
    }

    public function imagenes(): HasMany
    {
        return $this->hasMany(EquipoImagen::class);
    }

    public function prestamos(): BelongsToMany
    {
        return $this->belongsToMany(Prestamo::class, 'prestamo_detalle')
            ->withPivot('fecha_devolucion');
    }
}
