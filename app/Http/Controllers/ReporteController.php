<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\TipoEquipo;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReporteController extends Controller
{
    /**
     * Aplica los mismos filtros a cualquier consulta de equipos.
     */
    public function exportarPdf(Request $request)
{
    $filtros = $this->obtenerFiltros($request);

    $equipos = $this->aplicarFiltros(
        Equipo::query(),
        $filtros
    )
        ->with(['tipo', 'ubicacion', 'responsable'])
        ->orderBy('equipos.codigo_inventario')
        ->orderBy('equipos.id')
        ->get();

    $nombreTipo = 'Todos los tipos';

    if (($filtros['tipo'] ?? '') !== '') {
        $nombreTipo = optional(
            TipoEquipo::find($filtros['tipo'])
        )->nombre ?? 'Tipo no encontrado';
    }

    $fechaGeneracion = now();

    return Pdf::loadView('reportes.pdf', [
        'equipos' => $equipos,
        'total' => $equipos->count(),
        'filtros' => $filtros,
        'nombreTipo' => $nombreTipo,
        'fechaGeneracion' => $fechaGeneracion,
    ])
        ->setPaper('a4', 'landscape')
        ->download(
            'inventario_equipos_'
            . $fechaGeneracion->format('Ymd_His')
            . '.pdf'
        );
}

    private function aplicarFiltros($consulta, array $filtros)
    {
        if (($filtros['sede'] ?? '') !== '') {
            $consulta->whereHas('ubicacion', function ($ubicacion) use ($filtros) {
                $ubicacion->where('sede', $filtros['sede']);
            });
        }

        if (($filtros['estado'] ?? '') !== '') {
            $consulta->where('equipos.estado', $filtros['estado']);
        }

        if (($filtros['tipo'] ?? '') !== '') {
            $consulta->whereHas('tipo', function ($tipo) use ($filtros) {
                $tipo->whereKey($filtros['tipo']);
            });
        }

        return $consulta;
    }

    /**
     * Valida los filtros del reporte y de la exportación.
     */
    private function obtenerFiltros(Request $request): array
    {
        return $request->validate([
            'sede' => ['nullable', 'string', 'max:255'],
            'estado' => ['nullable', 'string', 'max:255'],
            'tipo' => ['nullable', 'integer', 'min:1'],
        ]);
    }

    public function index(Request $request)
    {
        $filtros = $this->obtenerFiltros($request);

        $base = $this->aplicarFiltros(
            Equipo::query(),
            $filtros
        );

        // Opciones de los filtros: no dependen de la selección actual.
        $sedes = Equipo::query()
            ->join(
                'ubicaciones',
                'ubicaciones.id',
                '=',
                'equipos.ubicacion_id'
            )
            ->whereNotNull('ubicaciones.sede')
            ->where('ubicaciones.sede', '<>', '')
            ->select('ubicaciones.sede')
            ->distinct()
            ->orderBy('ubicaciones.sede')
            ->pluck('ubicaciones.sede');

        $estados = Equipo::query()
            ->whereNotNull('estado')
            ->where('estado', '<>', '')
            ->select('estado')
            ->distinct()
            ->orderBy('estado')
            ->pluck('estado');

        $tipos = TipoEquipo::orderBy('nombre')->get();

        // Existencias filtradas por ubicación y estado.
        $existencias = (clone $base)
            ->leftJoin(
                'ubicaciones',
                'ubicaciones.id',
                '=',
                'equipos.ubicacion_id'
            )
            ->selectRaw(
                'ubicaciones.sede,
                 ubicaciones.nombre as ubicacion,
                 equipos.estado,
                 COUNT(*) as total'
            )
            ->groupBy(
                'ubicaciones.sede',
                'ubicaciones.nombre',
                'equipos.estado'
            )
            ->orderBy('ubicaciones.sede')
            ->orderBy('ubicaciones.nombre')
            ->get();

        // Tipos con conteos sujetos a los mismos filtros.
        $consultaTipos = TipoEquipo::query();

        if (($filtros['tipo'] ?? '') !== '') {
            $consultaTipos->whereKey($filtros['tipo']);
        }

        $porTipo = $consultaTipos
            ->withCount([
                'equipos' => function ($consulta) use ($filtros) {
                    $this->aplicarFiltros($consulta, $filtros);
                },
            ])
            ->orderBy('nombre')
            ->get();

        // Totales filtrados por estado.
        $porEstado = (clone $base)
            ->selectRaw('equipos.estado, COUNT(*) as total')
            ->groupBy('equipos.estado')
            ->orderBy('equipos.estado')
            ->pluck('total', 'estado')
            ->map(fn ($cantidad) => (int) $cantidad);

        // Totales filtrados por sede.
        $porSede = $existencias
            ->groupBy(
                fn ($fila) => trim($fila->sede ?? '') ?: 'Sin sede'
            )
            ->map(fn ($filas) => (int) $filas->sum('total'))
            ->sortDesc();

        // Totales filtrados por propiedad.
        $porPropiedad = (clone $base)
            ->selectRaw('equipos.propiedad, COUNT(*) as total')
            ->groupBy('equipos.propiedad')
            ->get()
            ->groupBy(
                fn ($fila) => trim($fila->propiedad ?? '') ?: 'Sin registrar'
            )
            ->map(fn ($filas) => (int) $filas->sum('total'));

        $total = (int) $porEstado->sum();

        $graficas = [
            [
                'id' => 'grafica-estados',
                'titulo' => 'Equipos por estado',
                'descripcion' => 'Distribución según los filtros seleccionados.',
                'tipo' => 'doughnut',
                'labels' => $porEstado->keys()->values()->all(),
                'valores' => $porEstado->values()->all(),
            ],
            [
                'id' => 'grafica-sedes',
                'titulo' => 'Equipos por sede',
                'descripcion' => 'Cantidad por sede según la selección actual.',
                'tipo' => 'bar',
                'labels' => $porSede->keys()->values()->all(),
                'valores' => $porSede->values()->all(),
            ],
            [
                'id' => 'grafica-propiedad',
                'titulo' => 'Propiedad de los equipos',
                'descripcion' => 'Distribución de propiedad del inventario consultado.',
                'tipo' => 'doughnut',
                'labels' => $porPropiedad->keys()->values()->all(),
                'valores' => $porPropiedad->values()->all(),
            ],
            [
                'id' => 'grafica-tipos',
                'titulo' => 'Equipos por tipo',
                'descripcion' => 'Cantidad por tipo según los filtros seleccionados.',
                'tipo' => 'bar',
                'labels' => $porTipo->pluck('nombre')->values()->all(),
                'valores' => $porTipo
                    ->pluck('equipos_count')
                    ->map(fn ($cantidad) => (int) $cantidad)
                    ->values()
                    ->all(),
            ],
        ];

        return view('reportes.index', [
            'existencias' => $existencias,
            'porTipo' => $porTipo,
            'total' => $total,
            'activos' => $porEstado->get('Activo', 0),
            'enMantenimiento' => $porEstado->get('En mantenimiento', 0),
            'dadosDeBaja' => $porEstado->get('Dado de baja', 0),
            'graficas' => $graficas,
            'sedes' => $sedes,
            'estados' => $estados,
            'tipos' => $tipos,
            'filtros' => $filtros,
            'hayFiltros' => collect($filtros)->contains(
                fn ($valor) => $valor !== null && $valor !== ''
            ),
        ]);
    }

    /**
     * Descarga el inventario respetando los filtros seleccionados.
     */
    public function exportarCsv(Request $request)
    {
        $filtros = $this->obtenerFiltros($request);

        $consulta = $this->aplicarFiltros(
            Equipo::query(),
            $filtros
        );

        $nombreArchivo = 'inventario_equipos_'
            . now()->format('Ymd')
            . '.csv';

        return response()->streamDownload(
            function () use ($consulta) {
                $salida = fopen('php://output', 'w');

                // Marca UTF-8 para conservar las tildes al abrir en Excel.
                fwrite($salida, "\xEF\xBB\xBF");

                fputcsv($salida, [
                    'Código',
                    'Serie',
                    'Marca',
                    'Modelo',
                    'Tipo',
                    'Ubicación',
                    'Sede',
                    'Responsable',
                    'Fecha de adquisición',
                    'Estado',
                ], ';', '"', '\\');

                $consulta
                    ->with(['tipo', 'ubicacion', 'responsable'])
                    ->orderBy('equipos.codigo_inventario')
                    ->orderBy('equipos.id')
                    ->chunk(100, function ($equipos) use ($salida) {
                        foreach ($equipos as $equipo) {
                            fputcsv($salida, [
                                $equipo->codigo_inventario,
                                $equipo->numero_serie,
                                $equipo->marca,
                                $equipo->modelo,
                                optional($equipo->tipo)->nombre ?? '',
                                optional($equipo->ubicacion)->nombre ?? '',
                                optional($equipo->ubicacion)->sede ?? '',
                                optional($equipo->responsable)->nombre_completo ?? '',
                                optional($equipo->fecha_adquisicion)
                                    ->format('Y-m-d') ?? '',
                                $equipo->estado,
                            ], ';', '"', '\\');
                        }
                    });

                fclose($salida);
            },
            $nombreArchivo,
            ['Content-Type' => 'text/csv; charset=UTF-8']
        );
    }
}