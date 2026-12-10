<?php

namespace App\Http\Requests;

use App\Models\Rol;
use App\Rules\DentroDeHorario;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PrestamoRequest extends FormRequest
{
    // La ruta ya está protegida con rol:operador
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $idProfesor = Rol::where('nombre', Rol::PROFESOR)->value('id');

        return [
            // Solo profesores activos y no eliminados
            'usuario_id' => ['required', Rule::exists('usuarios', 'id')
                ->where('rol_id', $idProfesor)->where('activo', true)->whereNull('eliminado_en')],
            'equipos' => ['required', 'array', 'min:1'],
            'equipos.*' => ['distinct', Rule::exists('equipos', 'id')->whereNull('eliminado_en')],
            // Regla 5 (Deiner): inicio y fin dentro del horario de atención
            'fecha_inicio' => ['required', 'date', 'after:now', new DentroDeHorario],
            'fecha_fin' => ['required', 'date', 'after:fecha_inicio', new DentroDeHorario],
            'observaciones' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'usuario_id.required' => 'Seleccione el profesor.',
            'usuario_id.exists' => 'El profesor seleccionado no es válido.',
            'equipos.required' => 'Seleccione al menos un equipo.',
            'equipos.*.exists' => 'Uno de los equipos seleccionados no existe.',
            'fecha_inicio.required' => 'Ingrese la fecha de inicio.',
            'fecha_inicio.after' => 'La fecha de inicio debe ser posterior a este momento.',
            'fecha_fin.required' => 'Ingrese la fecha de fin.',
            'fecha_fin.after' => 'La fecha de fin debe ser posterior a la de inicio.',
            'observaciones.max' => 'Las observaciones no pueden tener más de 500 caracteres.',
        ];
    }
}