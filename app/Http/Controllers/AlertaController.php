<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Parametro;
use App\Models\TipoEquipo;
use App\Models\Ubicacion;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AlertaController extends Controller
{
    public function index(Request $request)
    {
        $filtros = $request->validate([
            'equipo_id' => [
                'nullable',
                'integer',
                'exists:equipos,id',
            ],
            'tipo_equipo_id' => [
                'nullable',
                'integer',
                'exists:tipos_equipo,id',
            ],
            'ubicacion_id' => [
                'nullable',
                'integer',
                'exists:ubicaciones,id',
            ],
            'propiedad' => [
                'nullable',
                Rule::in(Equipo::PROPIEDADES),
            ],
        ]);

        // Calculamos las alertas de los equipos no dados de baja.
        $todasLasAlertas = Equipo::with(['tipo', 'ubicacion'])
            ->where('estado', '!=', 'Dado de baja')
            ->orderBy('fecha_adquisicion')
            ->get()
            ->map(fn ($equipo) => [
                'equipo' => $equipo,
                'alerta' => $equipo->alertaObsolescencia(),
            ])
            ->filter(fn ($fila) => $fila['alerta']['obsoleto'])
            ->values();

        // El desplegable mantiene todos los equipos con alerta.
        $equiposParaBuscar = $todasLasAlertas
            ->pluck('equipo')
            ->sortBy('codigo_inventario')
            ->values();

        // Aplicamos los filtros a los resultados.
        $alertas = $todasLasAlertas
            ->filter(function ($fila) use ($filtros) {
                $equipo = $fila['equipo'];

                if (
                    !empty($filtros['equipo_id']) &&
                    (int) $equipo->id !== (int) $filtros['equipo_id']
                ) {
                    return false;
                }

                if (
                    !empty($filtros['tipo_equipo_id']) &&
                    (int) $equipo->tipo_equipo_id !==
                        (int) $filtros['tipo_equipo_id']
                ) {
                    return false;
                }

                if (
                    !empty($filtros['ubicacion_id']) &&
                    (int) $equipo->ubicacion_id !==
                        (int) $filtros['ubicacion_id']
                ) {
                    return false;
                }

                if (
                    !empty($filtros['propiedad']) &&
                    $equipo->propiedad !== $filtros['propiedad']
                ) {
                    return false;
                }

                return true;
            })
            ->values();

        return view('alertas.index', [
            'alertas' => $alertas,
            'equiposParaBuscar' => $equiposParaBuscar,

            'vidaUtil' => Parametro::numero('vida_util_anios', 5),
            'fallas' => Parametro::numero('limite_fallas', 3),
            'ventana' => Parametro::numero('ventana_meses', 12),

            'tipos' => TipoEquipo::orderBy('nombre')->get(),

            'ubicaciones' => Ubicacion::orderBy('sede')
                ->orderBy('nombre')
                ->get(),

            'propiedades' => Equipo::PROPIEDADES,
        ]);
    }
}