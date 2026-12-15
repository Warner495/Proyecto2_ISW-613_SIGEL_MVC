<?php

namespace App\Http\Requests;

use App\Http\Middleware\PreferenciaFilas;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PreferenciaRequest extends FormRequest
{
    // Cualquier usuario con sesión elige sus filas
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'filas' => ['required', 'integer', Rule::in(PreferenciaFilas::OPCIONES)],
        ];
    }

    public function messages(): array
    {
        return [
            'filas.in' => 'Elija 5, 10, 25 o 50 filas.',
        ];
    }
}