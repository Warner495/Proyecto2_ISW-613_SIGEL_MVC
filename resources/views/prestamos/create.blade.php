@extends('layouts.app')

@section('titulo', 'Nuevo préstamo · SIGEL')

@section('contenido')
    <div class="tarjeta formulario">
        <h1>Nuevo préstamo</h1>

        <form method="POST" action="{{ route('prestamos.store') }}">
            @csrf

            <label for="usuario_id">Profesor</label>
            <select id="usuario_id" name="usuario_id" required>
                <option value="">Seleccione…</option>
                @foreach ($profesores as $profesor)
                    <option value="{{ $profesor->id }}" @selected(old('usuario_id') == $profesor->id)>
                        {{ $profesor->nombre }}{{ $profesor->estaSuspendido() ? ' (suspendido)' : '' }}
                    </option>
                @endforeach
            </select>
            @error('usuario_id') <span class="error-campo">{{ $message }}</span> @enderror

            <label>Equipos</label>
            <div class="lista-check">
                @forelse ($equipos as $equipo)
                    <label class="check">
                        <input type="checkbox" name="equipos[]" value="{{ $equipo->id }}" @checked(in_array($equipo->id, old('equipos', $equipoId ? [$equipoId] : [])))>
                        {{ $equipo->codigo }} · {{ $equipo->nombre }} <small>({{ $equipo->categoria->nombre }}, máx. {{ $equipo->categoria->dias_max_prestamo }} días)</small>
                    </label>
                @empty
                    <p>No hay equipos disponibles.</p>
                @endforelse
            </div>
            @error('equipos') <span class="error-campo">{{ $message }}</span> @enderror
            @error('equipos.*') <span class="error-campo">{{ $message }}</span> @enderror

            <label for="fecha_inicio">Inicio</label>
            <input type="datetime-local" id="fecha_inicio" name="fecha_inicio" value="{{ old('fecha_inicio', $fechaInicio) }}" required>
            @error('fecha_inicio') <span class="error-campo">{{ $message }}</span> @enderror

            <label for="fecha_fin">Fin (devolución)</label>
            <input type="datetime-local" id="fecha_fin" name="fecha_fin" value="{{ old('fecha_fin', $fechaFin) }}" required>
            @error('fecha_fin') <span class="error-campo">{{ $message }}</span> @enderror

            <label for="observaciones">Observaciones</label>
            <textarea id="observaciones" name="observaciones" rows="2" maxlength="500">{{ old('observaciones') }}</textarea>
            @error('observaciones') <span class="error-campo">{{ $message }}</span> @enderror

            <button type="submit">Registrar préstamo</button>
            <a href="{{ route('prestamos.index') }}">Cancelar</a>
        </form>
    </div>
@endsection