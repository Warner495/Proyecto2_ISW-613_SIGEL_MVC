<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Proveedor extends Model
{
    use SoftDeletes;

    // Obligatorio ya que Laravel pluraliza en inglés y buscaría "proveedors"
    protected $table = 'proveedores';

    public const CREATED_AT = 'creado_en';
    public const UPDATED_AT = 'actualizado_en';
    public const DELETED_AT = 'eliminado_en';

    protected $fillable = ['nombre', 'contacto', 'telefono', 'correo', 'direccion', 'descripcion'];

    public function equipos(): HasMany
    {
        return $this->hasMany(Equipo::class);
    }
}