<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProveedorRequest;
use App\Models\Proveedor;
use App\Services\ProveedorService;

class ProveedorController extends Controller
{
    public function __construct(private ProveedorService $proveedorService)
    {
    }
    
    public function index()
    {
        $proveedores = Proveedor::withCount('equipos')->orderBy('nombre')->paginate(10);

        return view('proveedores.index', compact('proveedores'));
    }

    public function create()
    {
        return view('proveedores.create');
    }

    public function store(ProveedorRequest $request)
    {
        Proveedor::create($request->validated());

        return redirect()->route('proveedores.index')->with('exito', 'Proveedor creado.');
    }

    public function edit(Proveedor $proveedor)
    {
        return view('proveedores.edit', compact('proveedor'));
    }

    public function update(ProveedorRequest $request, Proveedor $proveedor)
    {
        $proveedor->update($request->validated());

        return redirect()->route('proveedores.index')->with('exito', 'Proveedor actualizado.');
    }

    public function destroy(Proveedor $proveedor)
    {
        $this->proveedorService->eliminar($proveedor);

        return redirect()->route('proveedores.index')->with('exito', 'Proveedor eliminado.');
    }
}
