@extends('layouts.app')

@section('titulo', 'Tipos de equipo')

@section('contenido')
<style>
    .tipos-pagina .tipo-encabezado {
        padding: 28px;
        margin-bottom: 24px;
        border: 1px solid #dce8f2;
        border-radius: 20px;
        background:
            radial-gradient(circle at top right, #d6eaf8, transparent 60%),
            linear-gradient(135deg, #f4f8fc, #e8f1f8);
    }

    .tipos-pagina .tipo-encabezado h1 {
        color: #17496b;
        font-weight: 700;
    }

    .tipos-pagina .tipo-encabezado p {
        color: #526f83;
        line-height: 1.7;
    }

    .tipos-pagina .tipo-boton {
        padding: 11px 18px;
        border: 1px solid #1d628f;
        border-radius: 10px;
        background: #1d628f;
        color: #ffffff;
        font-weight: 600;
    }

    .tipos-pagina .tipo-boton:hover {
        border-color: #164d72;
        background: #164d72;
        color: #ffffff;
    }

    .tipos-pagina .tipo-card {
        border: 1px solid #dce8f2;
        border-radius: 18px;
        overflow: hidden;
        background: #ffffff;
        box-shadow: 0 7px 24px rgba(23, 73, 107, 0.06);
    }

    .tipos-pagina .tipo-indicador {
        border-left: 5px solid #17496b;
        background: linear-gradient(135deg, #ffffff, #f3f8fc);
    }

    .tipos-pagina .tipo-indicador-uso {
        border-left-color: #347eac;
    }

    .tipos-pagina .tipo-indicador-equipos {
        border-left-color: #83b7d8;
    }

    .tipos-pagina .tipo-numero {
        margin-top: 8px;
        color: #17496b;
        font-size: 2.3rem;
        font-weight: 700;
        line-height: 1.2;
    }

    .tipos-pagina .tipo-titulo {
        color: #17496b;
        font-weight: 600;
    }

    .tipos-pagina .tipo-grafica {
        position: relative;
        width: 100%;
        height: 320px;
    }

    .tipos-pagina .tipo-vacio {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 320px;
        padding: 24px;
        border: 1px dashed #c8dce9;
        border-radius: 12px;
        background: #f5f9fc;
        color: #637c90;
        text-align: center;
    }

    .tipos-pagina .tipo-datos {
        padding-top: 14px;
        border-top: 1px solid #edf2f7;
    }

    .tipos-pagina .tipo-datos summary {
        color: #1d628f;
        cursor: pointer;
    }

    .tipos-pagina .tipo-datos ul {
        color: #526f83;
        line-height: 1.9;
    }

    .tipos-pagina .tipo-tabla thead th {
        padding: 14px 16px;
        border-bottom: 1px solid #dce8f2;
        background: #eef5fa;
        color: #17496b;
        font-size: 0.85rem;
        white-space: nowrap;
    }

    .tipos-pagina .tipo-tabla tbody td {
        padding: 13px 16px;
        border-color: #edf2f7;
        color: #435d70;
    }

    .tipos-pagina .tipo-tabla tbody tr:last-child td {
        border-bottom: 0;
    }

    .tipos-pagina .tipo-cantidad {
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
        .tipos-pagina .tipo-encabezado {
            padding: 22px;
        }

        .tipos-pagina .tipo-numero {
            font-size: 2rem;
        }
    }
</style>

<div class="tipos-pagina">
    <div class="tipo-encabezado">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="h3 mb-2">Tipos de equipo</h1>

                <p class="mb-0">
                    Consulta las categorías del inventario
                    y la cantidad de equipos registrados en cada una.
                </p>
            </div>

            @if(auth()->user()->esAdmin())
                <a
                    href="{{ route('tipos.create') }}"
                    class="btn tipo-boton"
                >
                    + Nuevo tipo
                </a>
            @endif
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4">
            <div class="card tipo-card tipo-indicador h-100">
                <div class="card-body p-4">
                    <div class="small text-muted">
                        Tipos registrados
                    </div>

                    <div class="tipo-numero">
                        {{ $totalTipos }}
                    </div>

                    <div class="small text-muted mt-2">
                        Categorías disponibles en el catálogo.
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card tipo-card tipo-indicador tipo-indicador-uso h-100">
                <div class="card-body p-4">
                    <div class="small text-muted">
                        Tipos con equipos
                    </div>

                    <div class="tipo-numero">
                        {{ $tiposConEquipos }}
                    </div>

                    <div class="small text-muted mt-2">
                        Categorías con al menos un equipo asociado.
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card tipo-card tipo-indicador tipo-indicador-equipos h-100">
                <div class="card-body p-4">
                    <div class="small text-muted">
                        Equipos clasificados
                    </div>

                    <div class="tipo-numero">
                        {{ $totalEquipos }}
                    </div>

                    <div class="small text-muted mt-2">
                        Suma de los equipos de los tipos listados.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div
        id="tipos-aviso-graficas"
        class="alert alert-warning"
        role="alert"
        hidden
    >
        No se pudo cargar la librería de gráficas.
        Revisa la conexión a internet.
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
            <section class="card tipo-card h-100">
                <div class="card-body p-4">
                    <h2 class="h5 tipo-titulo mb-1">
                        Cantidad de equipos por tipo
                    </h2>

                    <p class="small text-muted mb-4">
                        Categorías ordenadas de mayor a menor cantidad.
                    </p>

                    @if($totalEquipos > 0)
                        <div class="tipo-grafica">
                            <canvas
                                id="tipos-grafica-barras"
                                role="img"
                                aria-label="Cantidad de equipos por tipo"
                                aria-describedby="tipos-datos-barras"
                            ></canvas>
                        </div>
                    @else
                        <div class="tipo-vacio">
                            Todavía no hay equipos asociados
                            a los tipos registrados.
                        </div>
                    @endif

                    <details class="tipo-datos mt-3">
                        <summary class="small">
                            Ver cantidades
                        </summary>

                        <ul id="tipos-datos-barras" class="small mt-2 mb-0">
                            @forelse($datosGraficasTipos['etiquetas'] as $indice => $etiqueta)
                                <li>
                                    {{ $etiqueta }}:
                                    {{ $datosGraficasTipos['cantidades'][$indice] }}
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
            <section class="card tipo-card h-100">
                <div class="card-body p-4">
                    <h2 class="h5 tipo-titulo mb-1">
                        Distribución por tipo
                    </h2>

                    <p class="small text-muted mb-4">
                        Participación de cada categoría
                        en los equipos clasificados.
                    </p>

                    @if($totalEquipos > 0)
                        <div class="tipo-grafica">
                            <canvas
                                id="tipos-grafica-circular"
                                role="img"
                                aria-label="Distribución porcentual de equipos por tipo"
                                aria-describedby="tipos-datos-porcentajes"
                            ></canvas>
                        </div>
                    @else
                        <div class="tipo-vacio">
                            No hay equipos para calcular la distribución.
                        </div>
                    @endif

                    <details class="tipo-datos mt-3">
                        <summary class="small">
                            Ver porcentajes
                        </summary>

                        <ul id="tipos-datos-porcentajes" class="small mt-2 mb-0">
                            @forelse($datosGraficasTipos['etiquetas'] as $indice => $etiqueta)
                                <li>
                                    {{ $etiqueta }}:
                                    {{ $totalEquipos > 0
                                        ? number_format(
                                            $datosGraficasTipos['cantidades'][$indice]
                                            / $totalEquipos * 100,
                                            1,
                                            ',',
                                            '.'
                                        )
                                        : '0,0' }}%
                                </li>
                            @empty
                                <li>Sin datos.</li>
                            @endforelse
                        </ul>
                    </details>
                </div>
            </section>
        </div>
    </div>

    <div class="card tipo-card">
        <div class="card-header bg-white p-3">
            <h2 class="h6 tipo-titulo mb-1">
                Listado de tipos de equipo
            </h2>

            <p class="small text-muted mb-0">
                {{ $totalTipos }} tipos registrados.
            </p>
        </div>

        <div class="table-responsive">
           <table class="table table-hover align-middle mb-0 tipo-tabla">
                <thead>
                    <tr>
                        <th scope="col">Nombre</th>

                        <th scope="col" class="text-end">
                            Equipos
                        </th>

                        <th scope="col" class="text-end">
                            Acciones
                        </th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($tipos as $t)
                        <tr>
                            <td class="fw-semibold">
                                {{ $t->nombre }}
                            </td>

                            <td class="text-end">
                                <span class="tipo-cantidad">
                                    {{ $t->equipos_count }}
                                </span>
                            </td>

                            <td class="text-end text-nowrap">
                                <a
                                    href="{{ route('tipos.show', $t) }}"
                                    class="btn btn-sm btn-outline-primary"
                                >
                                    Ver
                                </a>
                            </td>
                        </tr>
                     @empty
                        <tr>
                            <td
                                colspan="3"
                                class="text-center text-muted py-4"
                            >
                                No hay tipos registrados.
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
    const datos = @json($datosGraficasTipos);

    if (typeof Chart === 'undefined') {
        document.getElementById('tipos-aviso-graficas').hidden = false;
        return;
    }

    const paleta = [
        '#17496b',
        '#347eac',
        '#68a5cc',
        '#83b7d8',
        '#526f83',
        '#a2c2d8',
        '#386785',
        '#c4d9e7'
    ];

    const fondos = datos.etiquetas.map(
        (_, indice) => paleta[indice % paleta.length]
    );

    const fuente = 'system-ui, -apple-system, "Segoe UI", sans-serif';

    const total = datos.cantidades.reduce(
        (suma, valor) => suma + Number(valor),
        0
    );

    const tooltip = {
        callbacks: {
            label: function (contexto) {
                const cantidad = Number(
                    contexto.dataset.data[contexto.dataIndex]
                );

                const porcentaje = total
                    ? (cantidad / total * 100).toFixed(1)
                    : '0.0';

                return `${contexto.label}: ${cantidad} equipos (${porcentaje}%)`;
            }
        }
    };

    const canvasBarras = document.getElementById(
        'tipos-grafica-barras'
    );

    if (canvasBarras) {
        canvasBarras.parentElement.style.height =
            Math.max(320, datos.etiquetas.length * 38 + 65) + 'px';

        new Chart(canvasBarras, {
            type: 'bar',
            data: {
                labels: datos.etiquetas,
                datasets: [{
                    label: 'Equipos',
                    data: datos.cantidades,
                    backgroundColor: fondos,
                    borderRadius: 7,
                    maxBarThickness: 30
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                indexAxis: 'y',
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: tooltip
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

    const canvasCircular = document.getElementById(
        'tipos-grafica-circular'
    );

    if (canvasCircular) {
        new Chart(canvasCircular, {
            type: 'doughnut',
            data: {
                labels: datos.etiquetas,
                datasets: [{
                    data: datos.cantidades,
                    backgroundColor: fondos,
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
                            padding: 16,
                            color: '#526f83',
                            font: {
                                family: fuente
                            }
                        }
                    },
                    tooltip: tooltip
                }
            }
        });
    }
})();
</script>
@endsection 