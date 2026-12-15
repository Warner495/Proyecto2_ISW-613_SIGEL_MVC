@extends('layouts.app')

@section('titulo', 'Nuevo proveedor · SIGEL')

@section('contenido')
    <div class="tarjeta formulario">
        <h1>Nuevo proveedor</h1>

        <form method="POST" action="{{ route('proveedores.store') }}">
            @csrf
            @include('proveedores._form')

            <button type="submit">Guardar</button>
            <a href="{{ route('proveedores.index') }}">Cancelar</a>
        </form>
    </div>
@endsection