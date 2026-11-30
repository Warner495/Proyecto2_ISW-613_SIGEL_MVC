<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EquipoImagen extends Model
{
    protected $table = 'equipo_imagenes';

    public const CREATED_AT = 'creado_en';
    public const UPDATED_AT = null; // la tabla no tiene fecha de actualización

    protected $fillable = ['archivo', 'mime'];

    public function equipo(): BelongsTo
    {
        return $this->belongsTo(Equipo::class);
    }
}
