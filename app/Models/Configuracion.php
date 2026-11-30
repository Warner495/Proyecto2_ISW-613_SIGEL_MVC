<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Configuracion extends Model
{
    protected $table = 'configuracion';

    public const CREATED_AT = null;
    public const UPDATED_AT = 'actualizado_en';

    protected $fillable = ['valor'];

    // Ej.: Configuracion::valor('dias_suspension', 3)
    public static function valor(string $clave, mixed $porDefecto = null): mixed
    {
        return static::where('clave', $clave)->value('valor') ?? $porDefecto;
    }
}
