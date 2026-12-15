<?php

namespace App\Http\Controllers;

use App\Http\Requests\ConfiguracionRequest;
use App\Services\ConfiguracionService;

class ConfiguracionController extends Controller
{
    public function __construct(private ConfiguracionService $configuracion)
    {
    }

    public function edit()
    {
        $valores = $this->configuracion->valores();

        return view('configuracion.edit', compact('valores'));
    }

    public function update(ConfiguracionRequest $request)
    {
        $this->configuracion->actualizar($request->validated());

        return redirect()->route('configuracion.edit')->with('exito', 'Configuración actualizada.');
    }
}