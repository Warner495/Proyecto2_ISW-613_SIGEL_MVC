<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoriaRequest extends FormRequest
{
    // La ruta ya está protegida con rol:admin
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Al editar, ignora el nombre de la propia categoría
            'nombre' => ['required', 'string', 'max:80', Rule::unique('categorias', 'nombre')->ignore($this->route('categoria'))],
            // Mismo rango que el CHECK de la migración
            'dias_max_prestamo' => ['required', 'integer', 'between:1,90'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'Ingrese el nombre.',
            'nombre.max' => 'El nombre no puede tener más de 80 caracteres.',
            'nombre.unique' => 'Ya existe una categoría con ese nombre.',
            'dias_max_prestamo.required' => 'Ingrese los días máximos de préstamo.',
            'dias_max_prestamo.integer' => 'Los días deben ser un número entero.',
            'dias_max_prestamo.between' => 'Los días deben estar entre 1 y 90.',
        ];
    }
}