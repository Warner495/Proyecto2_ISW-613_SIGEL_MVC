<?php

namespace App\Http\Controllers;

use App\Http\Requests\EquipoRequest;
use App\Models\Categoria;
use App\Models\Equipo;

class EquipoController extends Controller
{
   public function index()
    {
        // with('categoria'): carga anticipada para no hacer una consulta por fila
        $equipos = Equipo::with('categoria')->orderBy('codigo')->paginate(10);

        return view('equipos.index', compact('equipos'));
    }

   public function create()
    {
        $categorias = Categoria::orderBy('nombre')->get(['id', 'nombre']);

        return view('equipos.create', compact('categorias'));
    }

   public function store(EquipoRequest $request)
    {
        Equipo::create($request->validated()); // el estado queda 'disponible' por defecto en la BD

        return redirect()->route('equipos.index')->with('exito', 'Equipo creado.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
