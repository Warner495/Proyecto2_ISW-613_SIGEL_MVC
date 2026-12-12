@extends('layouts.app')

@section('titulo', 'Calendario · SIGEL')

@section('contenido')
    <h1>Calendario de disponibilidad</h1>

    {{-- Navegación entre semanas con rutas con nombre --}}
    <div class="navegacion-semana">
        <a href="{{ route('calendario', $anterior) }}">&larr; Semana anterior</a>
        <strong>Semana del {{ $lunes->format('d/m/Y') }} al {{ $dias[4]->format('d/m/Y') }}</strong>
        <a href="{{ route('calendario', $siguiente) }}">Semana siguiente &rarr;</a>
        <a href="{{ route('calendario') }}">Esta semana</a>
    </div>

    <x-calendario-semana :dias="$dias" :filas="$filas" />
@endsection