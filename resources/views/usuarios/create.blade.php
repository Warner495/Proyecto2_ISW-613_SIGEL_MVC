@extends('layouts.app')

@section('titulo', 'Nuevo usuario · SIGEL')

@section('contenido')
    <div class="tarjeta formulario">
        <h1>Nuevo usuario</h1>

        <form method="POST" action="{{ route('usuarios.store') }}">
            @csrf
            @include('usuarios._form')

            <button type="submit">Guardar</button>
            <a href="{{ route('usuarios.index') }}">Cancelar</a>
        </form>
    </div>
@endsection