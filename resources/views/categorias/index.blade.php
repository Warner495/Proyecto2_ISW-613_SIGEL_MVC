@extends('layouts.app')

@section('titulo', 'Categorías · SIGEL')

@section('contenido')
    <div class="encabezado">
        @if ($errors->any())
    <div class="alerta error">{{ $errors->first() }}</div>
    @endif
        <h1>Categorías</h1>
        <a href="{{ route('categorias.create') }}" class="boton">Nueva categoría</a>
    </div>

    <table class="tabla">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Días máximos</th>
                <th>Equipos</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($categorias as $categoria)
                <tr>
                    <td>{{ $categoria->nombre }}</td>
                    <td>{{ $categoria->dias_max_prestamo }}</td>
                    <td>{{ $categoria->equipos_count }}</td>
                    <td class="acciones">
                        <a href="{{ route('categorias.edit', $categoria) }}">Editar</a>
                        <form method="POST" action="{{ route('categorias.destroy', $categoria) }}" data-confirmar="¿Eliminar la categoría {{ $categoria->nombre }}?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="enlace-peligro">Eliminar</button>
                        </form>
                </tr>
            @empty
                <tr><td colspan="4">No hay categorías registradas.</td></tr>
            @endforelse
        </tbody>
            
    </table>

    {{ $categorias->links('pagination::simple-default') }}
@endsection