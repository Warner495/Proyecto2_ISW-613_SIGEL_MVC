<?php

namespace App\Services;

use App\Models\Equipo;
use App\Models\EquipoImagen;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Storage;

class EquipoImagenService
{
    private const MAX_IMAGENES = 5;

    public function subir(Equipo $equipo, UploadedFile $archivo): EquipoImagen
    {
        if ($equipo->imagenes()->count() >= self::MAX_IMAGENES) {
            throw ValidationException::withMessages(['imagen' => 'El equipo ya tiene el máximo de ' . self::MAX_IMAGENES . ' imágenes.']);
        }

        // store(): disco privado (storage/app/private) y nombre aleatorio generado por el servidor
        $ruta = $archivo->store('equipos');

        $imagen = new EquipoImagen([
            'archivo' => $ruta,
            'mime' => $archivo->getMimeType(), // tipo real detectado, no el que manda el navegador
        ]);
        $equipo->imagenes()->save($imagen);

        return $imagen;
    }

        // Primero el registro y después el archivo, si falla la BD el archivo no se pierde
    public function eliminar(EquipoImagen $imagen): void
    {
        $ruta = $imagen->archivo;
        $imagen->delete();
        Storage::disk('local')->delete($ruta);
    }
}