@extends('layouts.app')

@section('titulo', 'Imágenes · ' . $equipo->codigo)

@section('contenido')
    <div class="encabezado">
        <h1>Imágenes de {{ $equipo->codigo }}</h1>
        <a href="{{ route('equipos.index') }}">Volver a equipos</a>
    </div>
    <p>{{ $equipo->nombre }} · {{ $equipo->categoria->nombre }}</p>

    <div class="galeria">
        @forelse ($equipo->imagenes as $imagen)
            <figure>
                {{-- La imagen pasa por el controlador: no hay URL pública del archivo --}}
                <img src="{{ route('imagenes.mostrar', $imagen) }}" alt="Imagen de {{ $equipo->codigo }}">
                @if (auth()->user()->tieneRol('admin'))
                    <div class="acciones">
                        <form method="POST" action="{{ route('imagenes.destroy', $imagen) }}" data-confirmar="¿Eliminar esta imagen?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="enlace-peligro">Eliminar</button>
                        </form>
                    </div>
                @endif
            </figure>
        @empty
            <p>Este equipo no tiene imágenes.</p>
        @endforelse
    </div>

    @if (auth()->user()->tieneRol('admin'))
        <div class="tarjeta formulario">
            <h2>Subir imagen</h2>
            {{-- enctype multipart: sin esto el archivo no viaja en el formulario --}}
            <form method="POST" action="{{ route('equipos.imagenes.store', $equipo) }}" enctype="multipart/form-data">
                @csrf
                <input type="file" name="imagen" accept="image/jpeg,image/png,image/webp" required>
                @error('imagen') <span class="error-campo">{{ $message }}</span> @enderror
                <button type="submit">Subir</button>
            </form>
        </div>
    @endif
@endsection