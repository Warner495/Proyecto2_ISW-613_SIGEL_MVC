<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReporteRequest extends FormRequest
{
    // La ruta ya está protegida con rol:admin
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'desde' => ['nullable', 'date'],
            'hasta' => ['nullable', 'date', 'after_or_equal:desde'],
            'usuario_id' => ['nullable', 'integer', Rule::exists('usuarios', 'id')],
        ];
    }

    public function messages(): array
    {
        return [
            'desde.date' => 'La fecha inicial no es válida.',
            'hasta.date' => 'La fecha final no es válida.',
            'hasta.after_or_equal' => 'La fecha final debe ser igual o posterior a la inicial.',
            'usuario_id.exists' => 'El profesor seleccionado no es válido.',
        ];
    }

    // Por defecto: desde el inicio del mes hasta hoy
    public function desde(): string
    {
        return $this->input('desde') ?: now()->startOfMonth()->toDateString();
    }

    public function hasta(): string
    {
        return $this->input('hasta') ?: now()->toDateString();
    }

        // Profesor opcional: vacío = todos
    public function usuarioId(): ?int
    {
        return $this->filled('usuario_id') ? (int) $this->input('usuario_id') : null;
    }
}