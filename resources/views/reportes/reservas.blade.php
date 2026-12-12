@extends('layouts.app')

@section('titulo', 'Equipos reservados por profesor · SIGEL')

@section('contenido')
    <div class="encabezado">
        <h1>Equipos reservados por profesor</h1>
        <a href="{{ route('reportes.index') }}" class="no-imprimir">Volver a reportes</a>
    </div>

    <p class="solo-imprimir">Del {{ $desde }} al {{ $hasta }}</p>

    @if ($errors->any())
        <div class="alerta error no-imprimir">{{ $errors->first() }}</div>
    @endif

    <form method="GET" action="{{ route('reportes.reservas') }}" class="filtros no-imprimir">
        <label>Profesor
            <select name="usuario_id">
                <option value="">Todos</option>
                @foreach ($profesores as $profesor)
                    <option value="{{ $profesor->id }}" @selected($usuarioId === $profesor->id)>{{ $profesor->nombre }}</option>
                @endforeach
            </select>
        </label>
        <label>Desde <input type="date" name="desde" value="{{ $desde }}"></label>
        <label>Hasta <input type="date" name="hasta" value="{{ $hasta }}"></label>
        <button type="submit">Filtrar</button>
        <button type="button" data-imprimir>Imprimir</button>
        {{-- Mismos filtros que la pantalla --}}
        <a href="{{ route('reportes.reservas.csv', ['desde' => $desde, 'hasta' => $hasta, 'usuario_id' => $usuarioId]) }}" class="boton">Exportar CSV</a>
    </form>

    <table class="tabla">
        <thead>
            <tr><th>Profesor</th><th>Código</th><th>Equipo</th><th>Inicio</th><th>Fin</th><th>Estado</th></tr>
        </thead>
        <tbody>
            @forelse ($filas as $fila)
                <tr>
                    <td>{{ $fila->profesor }}</td>
                    <td>{{ $fila->codigo }}</td>
                    <td>{{ $fila->equipo }}</td>
                    <td>{{ $fila->fecha_inicio->format('d/m/Y H:i') }}</td>
                    <td>{{ $fila->fecha_fin->format('d/m/Y H:i') }}</td>
                    <td>{{ ucfirst($fila->estado) }}</td>
                </tr>
            @empty
                <tr><td colspan="6">No hay reservas en ese rango.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="no-imprimir">{{ $filas->links('pagination::simple-default') }}</div>
@endsection