@extends('layouts.app')

@section('titulo', 'Responsables')

@section('contenido')
<style>
    .responsables-pagina {
        --resp-azul-oscuro: #17496b;
        --resp-azul: #347eac;
        --resp-celeste: #83b7d8;
        --resp-borde: #dce8f2;
    }

    .responsables-pagina .resp-encabezado {
        padding: 28px;
        margin-bottom: 24px;
        border: 1px solid var(--resp-borde);
        border-radius: 20px;
        background:
            radial-gradient(circle at top right, #d6eaf8, transparent 60%),
            linear-gradient(135deg, #f4f8fc, #e8f1f8);
    }

    .responsables-pagina .resp-encabezado h1 {
        color: var(--resp-azul-oscuro);
        font-weight: 700;
    }

    .responsables-pagina .resp-encabezado p {
        color: #526f83;
        line-height: 1.7;
    }

    .responsables-pagina .resp-boton {
        padding: 11px 18px;
        border: 1px solid #1d628f;
        border-radius: 10px;
        background: #1d628f;
        color: #ffffff;
        font-weight: 600;
    }

    .responsables-pagina .resp-boton:hover {
        border-color: #164d72;
        background: #164d72;
        color: #ffffff;
    }

    .responsables-pagina .resp-card {
        border: 1px solid var(--resp-borde);
        border-radius: 18px;
        overflow: hidden;
        background: #ffffff;
        box-shadow: 0 7px 24px rgba(23, 73, 107, 0.06);
    }

    .responsables-pagina .resp-indicador {
        border-left: 5px solid var(--resp-azul-oscuro);
        background: linear-gradient(135deg, #ffffff, #f3f8fc);
    }

    .responsables-pagina .resp-indicador-activos {
        border-left-color: var(--resp-azul);
    }

    .responsables-pagina .resp-indicador-equipos {
        border-left-color: var(--resp-celeste);
    }

    .responsables-pagina .resp-numero {
        margin-top: 8px;
        color: var(--resp-azul-oscuro);
        font-size: 2.3rem;
        font-weight: 700;
        line-height: 1.2;
    }

    .responsables-pagina .resp-titulo {
        color: var(--resp-azul-oscuro);
        font-weight: 600;
    }

    .responsables-pagina .resp-grafica {
        position: relative;
        width: 100%;
        height: 300px;
    }

    .responsables-pagina .resp-vacio {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 300px;
        padding: 24px;
        border: 1px dashed #c8dce9;
        border-radius: 12px;
        background: #f5f9fc;
        color: #637c90;
        text-align: center;
    }

    .responsables-pagina .resp-datos {
        padding-top: 14px;
        border-top: 1px solid #edf2f7;
    }

    .responsables-pagina .resp-datos summary {
        color: #1d628f;
        cursor: pointer;
    }

    .responsables-pagina .resp-datos ul {
        color: #526f83;
        line-height: 1.9;
    }

    .responsables-pagina .resp-tabla thead th {
        padding: 14px 16px;
        border-bottom: 1px solid var(--resp-borde);
        background: #eef5fa;
        color: var(--resp-azul-oscuro);
        font-size: 0.85rem;
        white-space: nowrap;
    }

    .responsables-pagina .resp-tabla tbody td {
        padding: 13px 16px;
        border-color: #edf2f7;
        color: #435d70;
    }

    .responsables-pagina .resp-tabla tbody tr:last-child td {
        border-bottom: 0;
    }

    .responsables-pagina .resp-estado {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        white-space: nowrap;
    }

    .responsables-pagina .resp-estado-activo {
        background: #e6f1f9;
        color: #1d628f;
    }

    .responsables-pagina .resp-estado-inactivo {
        background: #edf0f3;
        color: #647785;
    }

    .responsables-pagina .resp-cantidad {
        display: inline-block;
        min-width: 32px;
        padding: 5px 9px;
        border-radius: 9px;
        background: #eef5fa;
        color: #17496b;
        font-weight: 600;
        text-align: center;
    }

    @media (max-width: 575px) {
        .responsables-pagina .resp-encabezado {
            padding: 22px;
        }

        .responsables-pagina .resp-numero {
            font-size: 2rem;
        }
    }
</style>

<div class="responsables-pagina">
    <div class="resp-encabezado">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="h3 mb-2">Responsables</h1>

                <p class="mb-0">
                    Consulta las personas responsables de los equipos
                    y su distribución por dependencia.
                </p>
            </div>

            @if(auth()->user()->esAdmin())
                <a
                    href="{{ route('responsables.create') }}"
                    class="btn panel-btn"
                >
                    + Registrar responsable
                </a>
            @endif
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4">
            <div class="card resp-card resp-indicador h-100">
                <div class="card-body p-4">
                    <div class="small text-muted">
                        Total de responsables
                    </div>

                    <div class="resp-numero">
                        {{ $totalResponsables }}
                    </div>

                    <div class="small text-muted mt-2">
                        Personas registradas en el catálogo.
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card resp-card resp-indicador resp-indicador-activos h-100">
                <div class="card-body p-4">
                    <div class="small text-muted">
                        Responsables activos
                    </div>

                    <div class="resp-numero">
                        {{ $totalActivos }}
                    </div>

                    <div class="small text-muted mt-2">
                        Registros marcados como activos.
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card resp-card resp-indicador resp-indicador-equipos h-100">
                <div class="card-body p-4">
                    <div class="small text-muted">
                        Equipos asignados
                    </div>

                    <div class="resp-numero">
                        {{ $equiposAsignados }}
                    </div>

                    <div class="small text-muted mt-2">
                        Suma de los equipos de los responsables listados.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div
        id="resp-aviso-graficas"
        class="alert alert-warning"
        role="alert"
        hidden
    >
        No se pudo cargar la librería de gráficas.
        Revisa tu conexión a internet.
        Las cantidades y la tabla siguen disponibles.
    </div>

    <noscript>
        <div class="alert alert-info">
            Activa JavaScript para ver las gráficas.
            Puedes consultar las cantidades y la tabla.
        </div>
    </noscript>

    <div class="row g-4 mb-4">
        <div class="col-12 col-lg-7">
            <section class="card resp-card h-100">
                <div class="card-body p-4">
                    <h2 class="h5 resp-titulo mb-1">
                        Equipos por dependencia
                    </h2>

                    <p class="small text-muted mb-4">
                        Agrupados por la dependencia del responsable,
                        no por la ubicación física del equipo.
                    </p>

                    @if($equiposAsignados > 0)
                        <div class="resp-grafica">
                            <canvas
                                id="resp-grafica-dependencias"
                                role="img"
                                aria-label="Cantidad de equipos por dependencia del responsable"
                                aria-describedby="resp-datos-dependencias"
                            ></canvas>
                        </div>
                    @else
                        <div class="resp-vacio">
                            Todavía no hay equipos asignados
                            a los responsables.
                        </div>
                    @endif

                    <details class="resp-datos mt-3">
                        <summary class="small">Ver cantidades</summary>

                        <ul id="resp-datos-dependencias" class="small mt-2 mb-0">
                            @forelse($datosGraficas['dependencias']['etiquetas'] as $indice => $etiqueta)
                                <li>
                                    {{ $etiqueta }}:
                                    {{ $datosGraficas['dependencias']['cantidades'][$indice] }}
                                    equipos
                                </li>
                            @empty
                                <li>Sin datos.</li>
                            @endforelse
                        </ul>
                    </details>
                </div>
            </section>
        </div>

        <div class="col-12 col-lg-5">
            <section class="card resp-card h-100">
                <div class="card-body p-4">
                    <h2 class="h5 resp-titulo mb-1">
                        Estado de los responsables
                    </h2>

                    <p class="small text-muted mb-4">
                        Distribución de registros activos e inactivos.
                    </p>

                    @if($totalResponsables > 0)
                        <div class="resp-grafica">
                            <canvas
                                id="resp-grafica-estados"
                                role="img"
                                aria-label="Cantidad de responsables activos e inactivos"
                                aria-describedby="resp-datos-estados"
                            ></canvas>
                        </div>
                    @else
                        <div class="resp-vacio">
                            Todavía no hay responsables registrados.
                        </div>
                    @endif

                    <details class="resp-datos mt-3">
                        <summary class="small">Ver cantidades</summary>

                        <ul id="resp-datos-estados" class="small mt-2 mb-0">
                            @foreach($datosGraficas['estados']['etiquetas'] as $indice => $etiqueta)
                                <li>
                                    {{ $etiqueta }}:
                                    {{ $datosGraficas['estados']['cantidades'][$indice] }}
                                </li>
                            @endforeach
                        </ul>
                    </details>
                </div>
            </section>
        </div>
    </div>

    <div class="card resp-card">
        <div class="card-header bg-white p-3">
            <h2 class="h6 resp-titulo mb-1">
                Listado de responsables
            </h2>

            <p class="small text-muted mb-0">
                {{ $totalResponsables }} responsables registrados.
            </p>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 resp-tabla">
                <thead>
                    <tr>
                        <th scope="col">Nombre</th>
                        <th scope="col">Identificación</th>
                        <th scope="col">Cargo</th>
                        <th scope="col">Dependencia</th>
                        <th scope="col">Estado</th>
                        <th scope="col" class="text-end">Equipos</th>
                        <th scope="col" class="text-end">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($responsables as $r)
                        <tr>
                            <td class="fw-semibold">
                                {{ $r->nombre_completo }}
                            </td>

                            <td>{{ $r->identificacion }}</td>

                            <td>{{ $r->cargo ?: '—' }}</td>

                            <td>{{ $r->dependencia ?: 'Sin dependencia' }}</td>

                            <td>
                                @if($r->activo)
                                    <span class="resp-estado resp-estado-activo">
                                        Activo
                                    </span>
                                @else
                                    <span class="resp-estado resp-estado-inactivo">
                                        Inactivo
                                    </span>
                                @endif
                            </td>

                            <td class="text-end">
                                <span class="resp-cantidad">
                                    {{ $r->equipos_count }}
                                </span>
                            </td>

                            <td class="text-end text-nowrap">
                                <a
                                    href="{{ route('responsables.edit', $r) }}"
                                    class="btn btn-sm btn-outline-secondary"
                                >
                                    Editar
                                </a>

                                @if(auth()->user()->esAdmin())
                                    <form
                                        method="POST"
                                        action="{{ route('responsables.destroy', $r) }}"
                                        class="d-inline"
                                        onsubmit="return confirm('¿Eliminar este responsable? Sus equipos quedarán sin responsable.')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            class="btn btn-sm btn-outline-danger"
                                            type="submit"
                                        >
                                            Eliminar
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                No hay responsables registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>

<script>
(function () {
    const datos = @json($datosGraficas);

    if (typeof Chart === 'undefined') {
        document.getElementById('resp-aviso-graficas').hidden = false;
        return;
    }

    const paleta = [
        '#17496b',
        '#347eac',
        '#68a5cc',
        '#83b7d8',
        '#526f83',
        '#a2c2d8'
    ];

    const fuente = 'system-ui, -apple-system, "Segoe UI", sans-serif';

    const canvasDependencias = document.getElementById(
        'resp-grafica-dependencias'
    );

    if (canvasDependencias) {
        canvasDependencias.parentElement.style.height =
            Math.max(
                300,
                datos.dependencias.etiquetas.length * 38 + 60
            ) + 'px';

        new Chart(canvasDependencias, {
            type: 'bar',
            data: {
                labels: datos.dependencias.etiquetas,
                datasets: [{
                    label: 'Equipos asignados',
                    data: datos.dependencias.cantidades,
                    backgroundColor: datos.dependencias.etiquetas.map(
                        (_, indice) => paleta[indice % paleta.length]
                    ),
                    borderRadius: 7,
                    maxBarThickness: 30
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                indexAxis: 'y',
                font: {
                    family: fuente
                },
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            color: '#526f83',
                            font: {
                                family: fuente
                            }
                        },
                        grid: {
                            color: '#edf2f7'
                        },
                        title: {
                            display: true,
                            text: 'Cantidad de equipos'
                        }
                    },
                    y: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            autoSkip: false,
                            color: '#526f83',
                            font: {
                                family: fuente
                            }
                        }
                    }
                }
            }
        });
    }

    const canvasEstados = document.getElementById(
        'resp-grafica-estados'
    );

    if (canvasEstados) {
        new Chart(canvasEstados, {
            type: 'doughnut',
            data: {
                labels: datos.estados.etiquetas,
                datasets: [{
                    data: datos.estados.cantidades,
                    backgroundColor: ['#347eac', '#c4d3de'],
                    borderColor: '#ffffff',
                    borderWidth: 4,
                    borderRadius: 5,
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '72%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            padding: 20,
                            color: '#526f83',
                            font: {
                                family: fuente
                            }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function (contexto) {
                                const cantidad = Number(contexto.raw);

                                const total = datos.estados.cantidades.reduce(
                                    (suma, valor) => suma + Number(valor),
                                    0
                                );

                                const porcentaje = total
                                    ? (cantidad / total * 100).toFixed(1)
                                    : '0.0';

                                return `${contexto.label}: ${cantidad} (${porcentaje}%)`;
                            }
                        }
                    }
                }
            }
        });
    }
})();
</script>
@endsection