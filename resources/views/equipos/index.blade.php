@extends('layouts.app')

@section('titulo', 'Equipos · SIGEL')

@section('contenido')
    <div class="encabezado">
        <h1>Equipos</h1>
        {{-- Solo comodidad visual: la ruta de crear ya está protegida con rol:admin --}}
        @if (auth()->user()->tieneRol('admin'))
            <a href="{{ route('equipos.create') }}" class="boton">Nuevo equipo</a>
        @endif
    </div>

    <table class="tabla">
        <thead>
            <tr>
                <th>Código</th>
                <th>Nombre</th>
                <th>Categoría</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($equipos as $equipo)
                <tr>
                    <td>{{ $equipo->codigo }}</td>
                    <td>{{ $equipo->nombre }}</td>
                    <td>{{ $equipo->categoria->nombre }}</td>
                    <td>{{ ucfirst($equipo->estado) }}</td>
                </tr>
            @empty
                <tr><td colspan="4">No hay equipos registrados.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $equipos->links('pagination::simple-default') }}
@endsection