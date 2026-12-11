<h2>Hola, {{ $prestamo->usuario->nombre }}</h2>

<p>Su préstamo <strong>#{{ $prestamo->id }}</strong> cambió de estado:
    <strong>{{ $estadoAnterior }}</strong> → <strong>{{ $prestamo->estado }}</strong>.</p>

<p>Del {{ $prestamo->fecha_inicio->format('d/m/Y H:i') }} al {{ $prestamo->fecha_fin->format('d/m/Y H:i') }}.</p>

<p>Equipos:</p>
<ul>
    @foreach ($prestamo->equipos as $equipo)
        <li>{{ $equipo->codigo }} · {{ $equipo->nombre }}</li>
    @endforeach
</ul>

<p>SIGEL · Laboratorio</p>