<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoriaRequest;
use App\Models\Categoria;
use App\Services\CategoriaService;

class CategoriaController extends Controller
{

    public function __construct(private CategoriaService $categorias)
    {
    }

    public function index()
    {
        // withCount agrega equipos_count con una sola consulta (sin N+1)
        $categorias = Categoria::withCount('equipos')->orderBy('nombre')->paginate(10);

        return view('categorias.index', compact('categorias'));
    }

    public function create()
    {
        return view('categorias.create');
    }

    public function store(CategoriaRequest $request)
    {
        Categoria::create($request->validated());

        return redirect()->route('categorias.index')->with('exito', 'Categoría creada.');
    }

    public function edit(categoria $categoria)
    {
        return view('categorias.edit', compact('categoria'));
    }

    public function update(CategoriaRequest $request, Categoria $categoria)
    {
        $categoria->update($request->validated());

        return redirect()->route('categorias.index')->with('exito', 'Categoría actualizada.');
    }

    public function destroy(Categoria $categoria)
    {
        $this->categorias->eliminar($categoria);

        return redirect()->route('categorias.index')->with('exito', 'Categoría eliminada.');
    }
    
}
