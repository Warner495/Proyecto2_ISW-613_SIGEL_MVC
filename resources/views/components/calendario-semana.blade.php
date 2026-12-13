@props(['dias', 'filas', 'puedeSolicitar' => false])

{{-- Componente reutilizable: solo muestra la matriz que arma CalendarioService --}}
<table class="tabla calendario">
    <thead>
        <tr>
            <th>Equipo</th>
            @foreach ($dias as $dia)
                <th @class(['hoy' => $dia->isToday()])>{{ ['Lun', 'Mar', 'Mié', 'Jue', 'Vie'][$loop->index] }} {{ $dia->format('d/m') }}</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @forelse ($filas as $fila)
            <tr>
                <td>{{ $fila['equipo']->codigo }}<br><small>{{ $fila['equipo']->nombre }}</small></td>
                @foreach ($fila['celdas'] as $i => $prestamo)
                    @if ($prestamo)
                        <td class="ocupado">{{ ucfirst($prestamo->estado) }}<br><small>{{ $prestamo->usuario->nombre }}</small></td>
                    @elseif ($fila['equipo']->estado !== 'disponible')
                        <td class="no-disponible">{{ ucfirst($fila['equipo']->estado) }}</td>
                    @else
                        <td class="libre">
                            {{-- Celda libre: abre la solicitud con equipo y fecha cargados (no días pasados) --}}
                            @if ($puedeSolicitar && $dias[$i]->gte(today()))
                                <a href="{{ route('prestamos.create', ['equipo' => $fila['equipo']->id, 'fecha' => $dias[$i]->toDateString()]) }}">Solicitar</a>
                            @else
                                Libre
                            @endif
                        </td>
                    @endif
                @endforeach
            </tr>
        @empty
            <tr><td colspan="6">No hay equipos.</td></tr>
        @endforelse
    </tbody>
</table>
