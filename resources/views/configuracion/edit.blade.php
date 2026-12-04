@extends('layouts.app')

@section('titulo', 'Configuración · SIGEL')

@section('contenido')
    <div class="tarjeta formulario">
        <h1>Configuración</h1>

        <form method="POST" action="{{ route('configuracion.update') }}">
            @csrf
            @method('PUT')

            <h2>Horario de atención</h2>
            <p><small>Lunes a viernes. Las fechas de los préstamos, las entregas y las devoluciones deben caer dentro de este horario.</small></p>

            <label for="hora_inicio">Hora de inicio</label>
            <input type="time" id="hora_inicio" name="hora_inicio" value="{{ old('hora_inicio', $valores['hora_inicio'] ?? '08:00') }}" required>
            @error('hora_inicio') <span class="error-campo">{{ $message }}</span> @enderror

            <label for="hora_fin">Hora de fin</label>
            <input type="time" id="hora_fin" name="hora_fin" value="{{ old('hora_fin', $valores['hora_fin'] ?? '17:00') }}" required>
            @error('hora_fin') <span class="error-campo">{{ $message }}</span> @enderror

            <h2>Suspensión por mora</h2>
            <p><small>Días que queda suspendido un profesor que devuelve tarde.</small></p>

            <label for="dias_suspension">Días de suspensión</label>
            <input type="number" id="dias_suspension" name="dias_suspension" min="1" max="30" value="{{ old('dias_suspension', $valores['dias_suspension'] ?? 3) }}" required>
            @error('dias_suspension') <span class="error-campo">{{ $message }}</span> @enderror

            <button type="submit">Guardar</button>
        </form>
    </div>
@endsection