@extends('layouts.app')

@section('titulo', 'Editar categoría · SIGEL')

@section('contenido')
    <div class="tarjeta formulario">
        <h1>Editar categoría</h1>

        <form method="POST" action="{{ route('categorias.update', $categoria) }}">
            @csrf
            @method('PUT')
            @include('categorias._form')

            <button type="submit">Guardar cambios</button>
            <a href="{{ route('categorias.index') }}">Cancelar</a>
        </form>
    </div>
@endsection