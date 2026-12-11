@extends('layouts.app')

@section('titulo', 'Reportes · SIGEL')

@section('contenido')
    <h1>Reportes</h1>

    <div class="tarjeta">
        <h2><a href="{{ route('reportes.uso') }}">Equipos de mayor uso</a></h2>
        <p>Cantidad de solicitudes de cada equipo en un rango de fechas.</p>
    </div>
@endsection