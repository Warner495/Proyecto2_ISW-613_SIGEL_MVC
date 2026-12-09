@extends('layouts.app')

@section('titulo', 'Editar equipo · SIGEL')

@section('contenido')
    <div class="tarjeta formulario">
        <h1>Editar equipo {{ $equipo->codigo }}</h1>

        <form method="POST" action="{{ route('equipos.update', $equipo) }}">
            @csrf
            @method('PUT')
            @include('equipos._form')

            <button type="submit">Guardar cambios</button>
            <a href="{{ route('equipos.index') }}">Cancelar</a>
        </form>
    </div>
@endsection