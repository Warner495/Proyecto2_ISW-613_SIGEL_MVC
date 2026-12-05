@extends('layouts.app')

@section('titulo', 'Nueva categoría · SIGEL')

@section('contenido')
    <div class="tarjeta formulario">
        <h1>Nueva categoría</h1>

        <form method="POST" action="{{ route('categorias.store') }}">
            @csrf
            @include('categorias._form')

            <button type="submit">Guardar</button>
            <a href="{{ route('categorias.index') }}">Cancelar</a>
        </form>
    </div>
@endsection