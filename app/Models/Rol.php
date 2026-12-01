<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rol extends Model
{
    protected $table = 'roles';

    public $timestamps = false;

    public const ADMIN = 'admin';
    public const OPERADOR = 'operador';
    public const PROFESOR = 'profesor';

    public function usuarios(): HasMany
    {
        return $this->hasMany(Usuario::class);
    }
}
