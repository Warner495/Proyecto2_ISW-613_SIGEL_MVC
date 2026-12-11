<?php

namespace App\Http\Controllers;

use App\Http\Requests\EquipoImagenRequest;
use App\Models\Equipo;
use App\Models\EquipoImagen;
use App\Services\EquipoImagenService;
use Illuminate\Support\Facades\Storage;

class EquipoImagenController extends Controller
{
    public function __construct(private EquipoImagenService $imagenService)
    {
    }

    // Galería de un equipo
    public function index(Equipo $equipo)
    {
        $equipo->load('imagenes', 'categoria');

        return view('imagenes.index', compact('equipo'));
    }

    public function store(EquipoImagenRequest $request, Equipo $equipo)
    {
        $this->imagenService->subir($equipo, $request->file('imagen'));

        return redirect()->route('equipos.imagenes.index', $equipo)->with('exito', 'Imagen subida.');
    }

    // Entrega el archivo privado solo a usuarios con sesión
    public function mostrar(EquipoImagen $imagen)
    {
        return response()->file(Storage::disk('local')->path($imagen->archivo), [
            'Content-Type' => $imagen->mime,
            'X-Content-Type-Options' => 'nosniff', // el navegador no adivina otro tipo
        ]);
    }

        public function destroy(EquipoImagen $imagen)
    {
        $equipoId = $imagen->equipo_id; // se guarda antes de borrar para poder volver a la galería
        $this->imagenService->eliminar($imagen);

        return redirect()->route('equipos.imagenes.index', $equipoId)->with('exito', 'Imagen eliminada.');
    }
}