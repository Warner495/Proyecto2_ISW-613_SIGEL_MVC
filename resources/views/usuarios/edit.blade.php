@extends('layouts.app')

@section('titulo', 'Editar usuario · SIGEL')

@section('contenido')
    <div class="tarjeta formulario">
        <h1>Editar usuario</h1>

        <form method="POST" action="{{ route('usuarios.update', $usuario) }}">
            @csrf
            @method('PUT')
            @include('usuarios._form')

            <button type="submit">Guardar cambios</button>
            <a href="{{ route('usuarios.index') }}">Cancelar</a>
        </form>
    </div>
@endsection