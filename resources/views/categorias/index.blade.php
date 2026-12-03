@extends('layouts.app')

@section('titulo', 'Categorías · SIGEL')

@section('contenido')
    <div class="encabezado">
        <h1>Categorías</h1>
        <a href="{{ route('categorias.create') }}" class="boton">Nueva categoría</a>
    </div>

    <table class="tabla">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Días máximos</th>
                <th>Equipos</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($categorias as $categoria)
                <tr>
                    <td>{{ $categoria->nombre }}</td>
                    <td>{{ $categoria->dias_max_prestamo }}</td>
                    <td>{{ $categoria->equipos_count }}</td>
                </tr>
            @empty
                <tr><td colspan="3">No hay categorías registradas.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $categorias->links('pagination::simple-default') }}
@endsection