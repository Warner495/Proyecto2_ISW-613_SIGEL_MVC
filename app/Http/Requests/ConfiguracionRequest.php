<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConfiguracionRequest extends FormRequest
{
    // La ruta ya está protegida con rol admin
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Regla 5: HH:MM de 24 horas y el inicio antes que el fin
            'hora_inicio' => ['required', 'date_format:H:i'],
            'hora_fin' => ['required', 'date_format:H:i', 'after:hora_inicio'],
            // Regla 17
            'dias_suspension' => ['required', 'integer', 'between:1,30'],
        ];
    }

    public function messages(): array
    {
        return [
            'hora_inicio.required' => 'Ingrese la hora de inicio.',
            'hora_inicio.date_format' => 'La hora de inicio debe tener formato HH:MM.',
            'hora_fin.required' => 'Ingrese la hora de fin.',
            'hora_fin.date_format' => 'La hora de fin debe tener formato HH:MM.',
            'hora_fin.after' => 'La hora de fin debe ser posterior a la de inicio.',
            'dias_suspension.required' => 'Ingrese los días de suspensión.',
            'dias_suspension.integer' => 'Los días de suspensión deben ser un número entero.',
            'dias_suspension.between' => 'Los días de suspensión deben estar entre 1 y 30.',
        ];
    }
}