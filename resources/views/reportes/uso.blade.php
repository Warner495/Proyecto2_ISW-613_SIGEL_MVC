@extends('layouts.app')

@section('titulo', 'Equipos de mayor uso · SIGEL')

@section('contenido')
    <div class="encabezado">
        <h1>Equipos de mayor uso</h1>
        <a href="{{ route('reportes.index') }}" class="no-imprimir">Volver a reportes</a>
    </div>

    <p class="solo-imprimir">Del {{ $desde }} al {{ $hasta }}</p>

    @if ($errors->any())
        <div class="alerta error no-imprimir">{{ $errors->first() }}</div>
    @endif

    {{-- GET: el filtro solo consulta, no modifica datos --}}
    <form method="GET" action="{{ route('reportes.uso') }}" class="filtros no-imprimir">
        <label>Desde <input type="date" name="desde" value="{{ $desde }}"></label>
        <label>Hasta <input type="date" name="hasta" value="{{ $hasta }}"></label>
        <button type="submit">Filtrar</button>
        <button type="button" data-imprimir>Imprimir</button>
        <a href="{{ route('reportes.uso.csv', ['desde' => $desde, 'hasta' => $hasta]) }}" class="boton">Exportar CSV</a>
    </form>

    <table class="tabla">
        <thead>
            <tr><th>#</th><th>Código</th><th>Equipo</th><th>Categoría</th><th>Solicitudes</th></tr>
        </thead>
        <tbody>
            @forelse ($filas as $fila)
                <tr>
                    <td>{{ $filas->firstItem() + $loop->index }}</td>
                    <td>{{ $fila->codigo }}</td>
                    <td>{{ $fila->nombre }}</td>
                    <td>{{ $fila->categoria }}</td>
                    <td>{{ $fila->solicitudes }}</td>
                </tr>
            @empty
                <tr><td colspan="5">No hay solicitudes en ese rango.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="no-imprimir">{{ $filas->links('pagination::simple-default') }}</div>
@endsection