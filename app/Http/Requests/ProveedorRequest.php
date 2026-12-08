<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProveedorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:120', Rule::unique('proveedores', 'nombre')->ignore($this->route('proveedor'))],
            'contacto' => ['nullable', 'string', 'max:100'],
            'telefono' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s()]+$/'], // solo dígitos, +, -, espacios y paréntesis
            'correo' => ['nullable', 'email', 'max:150'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'Ingrese el nombre del proveedor.',
            'nombre.unique' => 'Ya existe un proveedor con ese nombre.',
            'nombre.max' => 'El nombre no puede tener más de 120 caracteres.',
            'telefono.regex' => 'El teléfono solo puede tener números, espacios, guiones, paréntesis y +.',
            'correo.email' => 'El correo no tiene un formato válido.',
            'descripcion.max' => 'La descripción no puede tener más de 500 caracteres.',
        ];
    }
}