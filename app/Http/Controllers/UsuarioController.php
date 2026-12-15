<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use App\Http\Requests\UsuarioRequest;
use App\Models\Rol;
use App\Services\UsuarioService;

class UsuarioController extends Controller
{
    public function __construct(private UsuarioService $usuarios)
    {
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Filas por página: validadas por el middleware PreferenciaFilas
        $usuarios = Usuario::with('rol')->orderBy('nombre')->paginate($request->attributes->get('filas'));

        return view('usuarios.index', compact('usuarios'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = Rol::orderBy('nombre')->get();

        return view('usuarios.create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UsuarioRequest $request)
    {
        $this->usuarios->crear($request->validated());

        return redirect()->route('usuarios.index')->with('exito', 'Usuario creado.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Usuario $usuario)
    {
        $roles = Rol::orderBy('nombre')->get();

        return view('usuarios.edit', compact('usuario', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UsuarioRequest $request, Usuario $usuario)
    {
        $this->usuarios->actualizar($usuario, $request->validated());

        return redirect()->route('usuarios.index')->with('exito', 'Usuario actualizado.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Usuario $usuario)
    {
        $this->usuarios->eliminar($usuario);

        return redirect()->route('usuarios.index')->with('exito', 'Usuario eliminado.');
    }
}
