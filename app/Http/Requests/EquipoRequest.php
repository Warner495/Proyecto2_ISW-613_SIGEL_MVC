<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EquipoRequest extends FormRequest
{
    // La ruta ya está protegida con rol:admin
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Solo categorías no eliminadas
            'categoria_id' => ['required', Rule::exists('categorias', 'id')->whereNull('eliminado_en')],
            'codigo' => ['required', 'string', 'max:30', 'regex:/^[A-Z0-9-]+$/', Rule::unique('equipos', 'codigo')->ignore($this->route('equipo'))],
            'nombre' => ['required', 'string', 'max:100'],
            'descripcion' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'categoria_id.required' => 'Seleccione una categoría.',
            'categoria_id.exists' => 'La categoría seleccionada no existe.',
            'codigo.required' => 'Ingrese el código.',
            'codigo.regex' => 'El código solo puede tener letras mayúsculas, números y guiones (ej.: LAP-004).',
            'codigo.unique' => 'Ya existe un equipo con ese código.',
            'nombre.required' => 'Ingrese el nombre.',
            'descripcion.max' => 'La descripción no puede tener más de 500 caracteres.',
        ];
    }
}
