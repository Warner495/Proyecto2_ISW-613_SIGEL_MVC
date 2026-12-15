@extends('layouts.app')

@section('titulo', 'Préstamos · SIGEL')

@section('contenido')
    <div class="encabezado">
        <h1>Préstamos</h1>
        @can('create', App\Models\Prestamo::class)
            <a href="{{ route('prestamos.create') }}" class="boton">Nuevo préstamo</a>
        @endcan
    </div>

    <table class="tabla">
        <thead>
            <tr>
                <th>#</th>
                <th>Profesor</th>
                <th>Equipos</th>
                <th>Inicio</th>
                <th>Fin</th>
                <th>Estado</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($prestamos as $prestamo)
                <tr>
                    <td>{{ $prestamo->id }}</td>
                    <td>{{ $prestamo->usuario->nombre }}</td>
                    <td>{{ $prestamo->equipos->pluck('codigo')->join(', ') }}</td>
                    <td>{{ $prestamo->fecha_inicio->format('d/m/Y H:i') }}</td>
                    <td>{{ $prestamo->fecha_fin->format('d/m/Y H:i') }}</td>
                    <td>
                        {{ ucfirst($prestamo->estado) }}
                        @if ($prestamo->estado === 'entregado' && $prestamo->fecha_fin->isPast())
                            <strong class="vencido">(vencido)</strong>
                        @endif
                    </td>
                    <td><a href="{{ route('prestamos.show', $prestamo) }}">Ver</a></td>
                </tr>
            @empty
                <tr><td colspan="7">No hay préstamos registrados.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $prestamos->links('pagination::simple-default') }}
@endsection