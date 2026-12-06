@extends('layouts.app')

@section('titulo', 'Proveedores · SIGEL')

@section('contenido')
    <div class="encabezado">
        <h1>Proveedores</h1>
        <a href="{{ route('proveedores.create') }}" class="boton">Nuevo proveedor</a>
    </div>

    <table class="tabla">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Contacto</th>
                <th>Teléfono</th>
                <th>Correo</th>
                <th>Equipos</th>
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
                </tr>
            @empty
                <tr><td colspan="5">No hay proveedores registrados.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $proveedores->links('pagination::simple-default') }}
@endsection