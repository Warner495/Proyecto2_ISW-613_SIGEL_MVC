<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Bitacora extends Model
{
    protected $table = 'bitacora';

    public const CREATED_AT = 'creado_en';
    public const UPDATED_AT = null; // solo inserción

    protected $fillable = ['usuario_id', 'accion', 'entidad', 'entidad_id', 'valores_antes', 'valores_despues', 'ip'];

    protected function casts(): array
    {
        return [
            'valores_antes' => 'array',
            'valores_despues' => 'array',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class);
    }
}
