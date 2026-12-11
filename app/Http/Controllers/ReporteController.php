<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReporteRequest;
use App\Services\ReporteService;

class ReporteController extends Controller
{
    public function __construct(private ReporteService $reportes)
    {
    }

    public function index()
    {
        return view('reportes.index');
    }

    public function uso(ReporteRequest $request)
    {
        $desde = $request->desde();
        $hasta = $request->hasta();

        // withQueryString: los enlaces de página conservan los filtros
        $filas = $this->reportes->equiposMasUsados($desde, $hasta)->paginate(10)->withQueryString();

        return view('reportes.uso', compact('filas', 'desde', 'hasta'));
    }
}