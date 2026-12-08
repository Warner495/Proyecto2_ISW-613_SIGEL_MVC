@extends('layouts.app')

@section('titulo', 'Editar proveedor · SIGEL')

@section('contenido')
    <div class="tarjeta formulario">
        <h1>Editar proveedor</h1>

        <form method="POST" action="{{ route('proveedores.update', $proveedor) }}">
            @csrf
            @method('PUT')
            @include('proveedores._form')

            <button type="submit">Guardar cambios</button>
            <a href="{{ route('proveedores.index') }}">Cancelar</a>
        </form>
    </div>
@endsection