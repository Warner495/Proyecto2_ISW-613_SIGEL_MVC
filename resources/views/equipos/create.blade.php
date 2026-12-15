@extends('layouts.app')

@section('titulo', 'Nuevo equipo · SIGEL')

@section('contenido')
    <div class="tarjeta formulario">
        <h1>Nuevo equipo</h1>

        <form method="POST" action="{{ route('equipos.store') }}">
            @csrf
            @include('equipos._form')

            <button type="submit">Guardar</button>
            <a href="{{ route('equipos.index') }}">Cancelar</a>
        </form>
    </div>
@endsection