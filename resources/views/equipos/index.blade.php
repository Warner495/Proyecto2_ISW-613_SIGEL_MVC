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

        @if ($errors->any())
    <div class="alerta error">{{ $errors->first() }}</div>
    @endif

    <table class="tabla">
        <thead>
            <tr>
                <th>Código</th>
                <th>Nombre</th>
                <th>Categoría</th>
                <th>Proveedor</th>
                <th>Estado</th>
                <th>Imágenes</th>
                @if (auth()->user()->tieneRol('admin'))
                    <th>Acciones</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse ($equipos as $equipo)
                <tr>
                    <td>{{ $equipo->codigo }}</td>
                    <td>{{ $equipo->nombre }}</td>
                    <td>{{ $equipo->categoria->nombre }}</td>
                    <td>{{ $equipo->proveedor->nombre ?? '—' }}</td>
                    <td>{{ ucfirst($equipo->estado) }}</td>
                    <td><a href="{{ route('equipos.imagenes.index', $equipo) }}">Ver</a></td>
                    @if (auth()->user()->tieneRol('admin'))
                    <td class="acciones">
                        <a href="{{ route('equipos.edit', $equipo) }}">Editar</a>
                        <form method="POST" action="{{ route('equipos.destroy', $equipo) }}" data-confirmar="¿Eliminar el equipo {{ $equipo->codigo }}?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="enlace-peligro">Eliminar</button>
                        </form>
                    </td>
            @endif
                </tr>
            @empty
                <tr><td colspan="7">No hay equipos registrados.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $equipos->links('pagination::simple-default') }}
@endsection