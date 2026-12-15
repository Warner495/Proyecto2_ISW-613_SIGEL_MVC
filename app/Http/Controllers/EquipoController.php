<?php

namespace App\Http\Controllers;

use App\Http\Requests\EquipoRequest;
use App\Models\Categoria;
use App\Models\Equipo;
use App\Models\Proveedor;
use App\Services\EquipoService;

class EquipoController extends Controller
{

    public function __construct(private EquipoService $equipoService)
    {
    }

   public function index()
    {
        // with('categoria'): carga anticipada para no hacer una consulta por fila
        $equipos = Equipo::with('categoria', 'proveedor')->orderBy('codigo')->paginate(10);

        return view('equipos.index', compact('equipos'));
    }

   public function create()
    {
        $categorias = Categoria::orderBy('nombre')->get(['id', 'nombre']);
        $proveedores = Proveedor::orderBy('nombre')->get(['id', 'nombre']);

        return view('equipos.create', compact('categorias', 'proveedores'));
    }

   public function store(EquipoRequest $request)
    {
        Equipo::create($request->validated()); // el estado queda 'disponible' por defecto en la BD

        return redirect()->route('equipos.index')->with('exito', 'Equipo creado.');
    }

    public function edit(Equipo $equipo)
    {
        $categorias = Categoria::orderBy('nombre')->get(['id', 'nombre']);
        $proveedores = Proveedor::orderBy('nombre')->get(['id', 'nombre']);

        return view('equipos.edit', compact('equipo', 'categorias', 'proveedores'));
    }

    public function update(EquipoRequest $request, Equipo $equipo)
    {
        $this->equipoService->actualizar($equipo, $request->validated());

        return redirect()->route('equipos.index')->with('exito', 'Equipo actualizado.');
    }

    public function destroy(Equipo $equipo)
    {
        $this->equipoService->eliminar($equipo);

        return redirect()->route('equipos.index')->with('exito', 'Equipo eliminado.');
    }
}
