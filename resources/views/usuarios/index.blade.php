@extends('layouts.app')

@section('titulo', 'Usuarios · SIGEL')

@section('contenido')
    <div class="encabezado">
        <h1>Usuarios</h1>
        <a href="{{ route('usuarios.create') }}" class="boton">Nuevo usuario</a>
    </div>

    @include('partials.filas')

    @if ($errors->any())
        <div class="alerta error">{{ $errors->first() }}</div>
    @endif

    <table class="tabla">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Rol</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($usuarios as $usuario)
                <tr>
                    <td>{{ $usuario->nombre }}</td>
                    <td>{{ $usuario->correo }}</td>
                    <td>{{ $usuario->rol->nombre }}</td>
                    <td>{{ $usuario->activo ? 'Activo' : 'Inactivo' }}</td>
                    <td class="acciones">
                    <a href="{{ route('usuarios.edit', $usuario) }}">Editar</a>

                    {{-- El admin no ve el botón para eliminarse a sí mismo; el servicio igual lo impide --}}
                    @unless ($usuario->is(auth()->user()))
                        <form method="POST" action="{{ route('usuarios.destroy', $usuario) }}" data-confirmar="¿Eliminar a {{ $usuario->nombre }}?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="enlace-peligro">Eliminar</button>
                        </form>
                    @endunless
                </td>
                </tr>
            @empty
                <tr><td colspan="5">No hay usuarios registrados.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $usuarios->links('pagination::simple-default') }}
@endsection