@extends('layouts.app')

@section('titulo', 'Proveedores · SIGEL')

@section('contenido')
    <div class="encabezado">
        <h1>Proveedores</h1>
        <a href="{{ route('proveedores.create') }}" class="boton">Nuevo proveedor</a>
    </div>

    @include('partials.filas')

    @if ($errors->any())
    <div class="alerta error">{{ $errors->first() }}</div>
    @endif

    <table class="tabla">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Contacto</th>
                <th>Teléfono</th>
                <th>Correo</th>
                <th>Equipos</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($proveedores as $proveedor)
                <tr>
                    <td>{{ $proveedor->nombre }}</td>
                    <td>{{ $proveedor->contacto ?? '—' }}</td>
                    <td>{{ $proveedor->telefono ?? '—' }}</td>
                    <td>{{ $proveedor->correo ?? '—' }}</td>
                    <td>{{ $proveedor->equipos_count }}</td>
                    <td class="acciones">
                        <a href="{{ route('proveedores.edit', $proveedor) }}">Editar</a>
                        <form method="POST" action="{{ route('proveedores.destroy', $proveedor) }}" data-confirmar="¿Eliminar el proveedor {{ $proveedor->nombre }}?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="enlace-peligro">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">No hay proveedores registrados.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $proveedores->links('pagination::simple-default') }}
@endsection