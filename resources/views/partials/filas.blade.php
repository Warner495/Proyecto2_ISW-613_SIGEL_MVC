{{-- Selector de filas por página; se guarda en una cookie --}}
<form method="POST" action="{{ route('preferencias.filas') }}" class="filtros">
    @csrf
    <label>Filas por página
        <select name="filas">
            @foreach (App\Http\Middleware\PreferenciaFilas::OPCIONES as $opcion)
                <option value="{{ $opcion }}" @selected($filasPorPagina === $opcion)>{{ $opcion }}</option>
            @endforeach
        </select>
    </label>
    <button type="submit">Aplicar</button>
</form>