<?php

namespace App\Http\Requests;

use App\Models\Rol;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UsuarioRequest extends FormRequest
{
    // Ruta ya protegida con rol admin
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:100'],
            // Al editar, ignora el correo del propio usuario
            'correo' => ['required', 'email', 'max:150', Rule::unique('usuarios', 'correo')->ignore($this->route('usuario'))],
            'rol_id' => ['required', 'exists:roles,id'],
            // Obligatoria si no es profesor y se está creando, o si aun el usuario no tiene contraseña
            'password' => [Rule::requiredIf(fn () => ! $this->esProfesor() && ($this->isMethod('post') || $this->route('usuario')?->password_hash === null)), 'nullable', 'string', 'min:8', 'confirmed'],
            'activo' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'Ingrese el nombre.',
            'correo.required' => 'Ingrese el correo.',
            'correo.email' => 'El correo no tiene un formato válido.',
            'correo.unique' => 'Ya existe un usuario con ese correo.',
            'rol_id.required' => 'Seleccione un rol.',
            'rol_id.exists' => 'El rol seleccionado no existe.',
            'password.required' => 'Ingrese una contraseña.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ];
    }

    private function esProfesor(): bool
    {
        return Rol::where('nombre', Rol::PROFESOR)->value('id') == $this->input('rol_id');
    }
}