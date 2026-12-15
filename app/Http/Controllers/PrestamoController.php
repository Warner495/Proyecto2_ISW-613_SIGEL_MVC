<?php

namespace App\Http\Controllers;

use App\Http\Requests\PrestamoRequest;
use App\Models\Equipo;
use App\Models\Prestamo;
use App\Models\Rol;
use App\Models\Usuario;
use App\Services\PrestamoService;
use Illuminate\Http\Request;

class PrestamoController extends Controller
{
    public function __construct(private PrestamoService $prestamoService)
    {
    }

    public function index()
    {
        $this->authorize('viewAny', Prestamo::class);
        
        $prestamos = Prestamo::with('usuario', 'equipos')->latest('fecha_inicio')->paginate(10);

        return view('prestamos.index', compact('prestamos'));
    }

    public function create(Request $request)
    {
        $this->authorize('create', Prestamo::class);
        
        $profesores = Usuario::whereHas('rol', fn ($q) => $q->where('nombre', Rol::PROFESOR))
            ->where('activo', true)->orderBy('nombre')->get(['id', 'nombre', 'suspendido_hasta']);
        $equipos = Equipo::with('categoria')->where('estado', 'disponible')->orderBy('codigo')->get();

        // Precarga desde el calendario (?equipo=3&fecha=2026-12-14); la validación real la hace PrestamoRequest
        $equipoId = $request->integer('equipo') ?: null;
        [$fechaInicio, $fechaFin] = $this->prestamoService->fechasSugeridas($request->query('fecha'));

        return view('prestamos.create', compact('profesores', 'equipos', 'equipoId', 'fechaInicio', 'fechaFin'));
    }

    public function store(PrestamoRequest $request)
    {
        $this->authorize('create', Prestamo::class); 
        
        $prestamo = $this->prestamoService->crear($request->validated());

        return redirect()->route('prestamos.index')->with('exito', "Préstamo #{$prestamo->id} registrado.");
    }
    public function show(Prestamo $prestamo)
    {
        $this->authorize('view', $prestamo); 
        
        $prestamo->load('usuario', 'operador', 'equipos.categoria');
        $acciones = $this->prestamoService->accionesDisponibles($prestamo);

        return view('prestamos.show', compact('prestamo', 'acciones'));
    }

    public function cambiarEstado(Prestamo $prestamo, string $accion)
    {
        $this->authorize('cambiarEstado', $prestamo); 
        
        $this->prestamoService->cambiarEstado($prestamo, $accion);

        return redirect()->route('prestamos.show', $prestamo)->with('exito', 'Estado actualizado.');
    }
}