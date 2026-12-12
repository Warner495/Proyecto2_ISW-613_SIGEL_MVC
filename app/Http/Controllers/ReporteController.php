<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReporteRequest;
use App\Services\ReporteService;
use Illuminate\Database\Eloquent\Builder;
use Symfony\Component\HttpFoundation\StreamedResponse;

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
    public function usoCsv(ReporteRequest $request): StreamedResponse
    {
        $desde = $request->desde();
        $hasta = $request->hasta();

        return $this->csv("equipos_mayor_uso_{$desde}_{$hasta}.csv",
            ['Código', 'Equipo', 'Categoría', 'Solicitudes'],
            $this->reportes->equiposMasUsados($desde, $hasta),
            fn ($f) => [$f->codigo, $f->nombre, $f->categoria, $f->solicitudes]);
    }

    public function reservas(ReporteRequest $request)
    {
        $desde = $request->desde();
        $hasta = $request->hasta();
        $usuarioId = $request->usuarioId();

        $filas = $this->reportes->reservasPorUsuario($desde, $hasta, $usuarioId)->paginate(15)->withQueryString();
        $profesores = $this->reportes->profesores();

        return view('reportes.reservas', compact('filas', 'profesores', 'desde', 'hasta', 'usuarioId'));
    }

    public function reservasCsv(ReporteRequest $request): StreamedResponse
    {
        $desde = $request->desde();
        $hasta = $request->hasta();

        return $this->csv("reservas_por_profesor_{$desde}_{$hasta}.csv",
            ['Profesor', 'Código', 'Equipo', 'Inicio', 'Fin', 'Estado'],
            $this->reportes->reservasPorUsuario($desde, $hasta, $request->usuarioId()),
            fn ($f) => [$f->profesor, $f->codigo, $f->equipo,
                $f->fecha_inicio->format('d/m/Y H:i'), $f->fecha_fin->format('d/m/Y H:i'), $f->estado]);
    }

    // Streaming: el CSV se escribe fila por fila mientras se descarga (cursor no carga todo en memoria)
    private function csv(string $archivo, array $encabezados, Builder $consulta, callable $fila): StreamedResponse
    {
        return response()->streamDownload(function () use ($encabezados, $consulta, $fila) {
            $salida = fopen('php://output', 'w');
            fwrite($salida, "\xEF\xBB\xBF"); // BOM: Excel reconoce las tildes
            fputcsv($salida, $encabezados);

            foreach ($consulta->cursor() as $registro) {
                fputcsv($salida, array_map([$this->reportes, 'csvSeguro'], $fila($registro)));
            }

            fclose($salida);
        }, $archivo, ['Content-Type' => 'text/csv; charset=UTF-8', 'X-Content-Type-Options' => 'nosniff']);
    }
}