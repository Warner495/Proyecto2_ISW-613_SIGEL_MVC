<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CalendarioRequest extends FormRequest
{
    // Cualquier usuario con sesión puede ver el calendario
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'categoria' => ['nullable', 'integer', Rule::exists('categorias', 'id')],
        ];
    }

    public function messages(): array
    {
        return [
            'categoria.exists' => 'La categoría seleccionada no existe.',
        ];
    }

    // Vacío = todas las categorías
    public function categoriaId(): ?int
    {
        return $this->filled('categoria') ? (int) $this->input('categoria') : null;
    }
}