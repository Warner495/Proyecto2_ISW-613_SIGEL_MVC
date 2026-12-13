@extends('layouts.app')

@section('titulo', 'Calendario · SIGEL')

@section('contenido')
    <h1>Calendario de disponibilidad</h1>

    @if ($errors->any())
        <div class="alerta error">{{ $errors->first() }}</div>
    @endif

    {{-- GET: el filtro solo consulta; se queda en la misma semana --}}
    <form method="GET" action="{{ route('calendario', $lunes->toDateString()) }}" class="filtros">
        <label>Categoría
            <select name="categoria">
                <option value="">Todas</option>
                @foreach ($categorias as $categoria)
                    <option value="{{ $categoria->id }}" @selected($categoriaId === $categoria->id)>{{ $categoria->nombre }}</option>
                @endforeach
            </select>
        </label>
        <button type="submit">Filtrar</button>
    </form>

    {{-- Navegación con rutas con nombre; conserva el filtro --}}
    <div class="navegacion-semana">
        <a href="{{ route('calendario', ['semana' => $anterior, 'categoria' => $categoriaId]) }}">&larr; Semana anterior</a>
        <strong>Semana del {{ $lunes->format('d/m/Y') }} al {{ $dias[4]->format('d/m/Y') }}</strong>
        <a href="{{ route('calendario', ['semana' => $siguiente, 'categoria' => $categoriaId]) }}">Semana siguiente &rarr;</a>
        <a href="{{ route('calendario', ['categoria' => $categoriaId]) }}">Esta semana</a>
    </div>

    <x-calendario-semana :dias="$dias" :filas="$filas" :puede-solicitar="$puedeSolicitar" />
@endsection