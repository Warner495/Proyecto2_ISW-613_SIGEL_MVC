@extends('layouts.app')

@section('titulo', 'Préstamo #' . $prestamo->id . ' · SIGEL')

@section('contenido')
    <div class="encabezado">
        <h1>Préstamo #{{ $prestamo->id }}</h1>
        <a href="{{ route('prestamos.index') }}">Volver a préstamos</a>
    </div>

    @if ($errors->any())
        <div class="alerta error">{{ $errors->first() }}</div>
    @endif

    <div class="tarjeta">
        <p><strong>Estado:</strong> {{ ucfirst($prestamo->estado) }}
            @if ($prestamo->estado === 'entregado' && $prestamo->fecha_fin->isPast())
                <strong class="vencido">(vencido)</strong>
            @endif
        </p>
        <p><strong>Profesor:</strong> {{ $prestamo->usuario->nombre }}
            @if ($prestamo->usuario->estaSuspendido())
                <strong class="vencido">· suspendido hasta {{ $prestamo->usuario->suspendido_hasta->format('d/m/Y H:i') }}</strong>
            @endif
        </p>
        <p><strong>Registrado por:</strong> {{ $prestamo->operador->nombre }}</p>
        <p><strong>Del</strong> {{ $prestamo->fecha_inicio->format('d/m/Y H:i') }}
           <strong>al</strong> {{ $prestamo->fecha_fin->format('d/m/Y H:i') }}</p>
        @if ($prestamo->observaciones)
            <p><strong>Observaciones:</strong> {{ $prestamo->observaciones }}</p>
        @endif

        <table class="tabla">
            <thead>
                <tr><th>Código</th><th>Equipo</th><th>Categoría</th><th>Devuelto</th></tr>
            </thead>
            <tbody>
                @foreach ($prestamo->equipos as $equipo)
                    <tr>
                        <td>{{ $equipo->codigo }}</td>
                        <td>{{ $equipo->nombre }}</td>
                        <td>{{ $equipo->categoria->nombre }}</td>
                        <td>{{ $equipo->pivot->fecha_devolucion ?? '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{-- La Policy decide si ve botones; las acciones posibles vienen del servicio --}}
        @if (auth()->user()->can('cambiarEstado', $prestamo) && count($acciones) > 0)
            <div class="acciones">
                @foreach ($acciones as $accion)
                    <form method="POST" action="{{ route('prestamos.estado', [$prestamo, $accion]) }}" data-confirmar="¿{{ ucfirst($accion) }} el préstamo #{{ $prestamo->id }}?">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="{{ $accion === 'cancelar' ? 'enlace-peligro' : 'boton' }}">{{ ucfirst($accion) }}</button>
                    </form>
                @endforeach
            </div>
        @endif
    </div>
@endsection