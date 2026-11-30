<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'correo' => ['required', 'email', 'max:150'],
            'password' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'correo.required' => 'Ingrese el correo.',
            'correo.email' => 'El correo no tiene un formato válido.',
            'password.required' => 'Ingrese la contraseña.',
        ];
    }
}
