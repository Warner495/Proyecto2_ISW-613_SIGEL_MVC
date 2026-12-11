<h2>Hola, {{ $prestamo->usuario->nombre }}</h2>

<p>Su préstamo <strong>#{{ $prestamo->id }}</strong> venció el
    <strong>{{ $prestamo->fecha_fin->format('d/m/Y H:i') }}</strong>
    ({{ $diasAtraso }} {{ $diasAtraso === 1 ? 'día' : 'días' }} de atraso).</p>

<p>Equipos pendientes de devolver:</p>
<ul>
    @foreach ($prestamo->equipos as $equipo)
        <li>{{ $equipo->codigo }} · {{ $equipo->nombre }}</li>
    @endforeach
</ul>

<p>Devolver con atraso genera una suspensión según la configuración del sistema.</p>

<p>SIGEL · Laboratorio</p>