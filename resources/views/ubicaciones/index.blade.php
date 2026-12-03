@extends('layouts.app')

@section('titulo', 'Ubicaciones')

@section('contenido')
<style>
    .ubicaciones-pagina .ubi-encabezado {
        padding: 28px;
        margin-bottom: 24px;
        border: 1px solid #dce8f2;
        border-radius: 20px;
        background:
            radial-gradient(circle at top right, #d6eaf8, transparent 60%),
            linear-gradient(135deg, #f4f8fc, #e8f1f8);
    }

    .ubicaciones-pagina .ubi-encabezado h1 {
        color: #17496b;
        font-weight: 700;
    }

    .ubicaciones-pagina .ubi-encabezado p {
        color: #526f83;
        line-height: 1.7;
    }

    .ubicaciones-pagina .ubi-boton {
        padding: 11px 18px;
        border: 1px solid #1d628f;
        border-radius: 10px;
        background: #1d628f;
        color: #ffffff;
        font-weight: 600;
    }

    .ubicaciones-pagina .ubi-boton:hover {
        border-color: #164d72;
        background: #164d72;
        color: #ffffff;
    }

    .ubicaciones-pagina .ubi-card {
        border: 1px solid #dce8f2;
        border-radius: 18px;
        overflow: hidden;
        background: #ffffff;
        box-shadow: 0 7px 24px rgba(23, 73, 107, 0.06);
    }

    .ubicaciones-pagina .ubi-indicador {
        border-left: 5px solid #17496b;
        background: linear-gradient(135deg, #ffffff, #f3f8fc);
    }

    .ubicaciones-pagina .ubi-indicador-sedes {
        border-left-color: #347eac;
    }

    .ubicaciones-pagina .ubi-indicador-equipos {
        border-left-color: #83b7d8;
    }

    .ubicaciones-pagina .ubi-numero {
        margin-top: 8px;
        color: #17496b;
        font-size: 2.3rem;
        font-weight: 700;
        line-height: 1.2;
    }

    .ubicaciones-pagina .ubi-titulo {
        color: #17496b;
        font-weight: 600;
    }

    .ubicaciones-pagina .ubi-grafica {
        position: relative;
        width: 100%;
        height: 320px;
    }

    .ubicaciones-pagina .ubi-vacio {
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

    .ubicaciones-pagina .ubi-datos {
        padding-top: 14px;
        border-top: 1px solid #edf2f7;
    }

    .ubicaciones-pagina .ubi-datos summary {
        color: #1d628f;
        cursor: pointer;
    }

    .ubicaciones-pagina .ubi-datos ul {
        color: #526f83;
        line-height: 1.9;
    }

    .ubicaciones-pagina .ubi-tabla thead th {
        padding: 14px 16px;
        border-bottom: 1px solid #dce8f2;
        background: #eef5fa;
        color: #17496b;
        font-size: 0.85rem;
        white-space: nowrap;
    }

    .ubicaciones-pagina .ubi-tabla tbody td {
        padding: 13px 16px;
        border-color: #edf2f7;
        color: #435d70;
    }

    .ubicaciones-pagina .ubi-tabla tbody tr:last-child td {
        border-bottom: 0;
    }

    .ubicaciones-pagina .ubi-sede {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        background: #e6f1f9;
        color: #1d628f;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .ubicaciones-pagina .ubi-cantidad {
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
        .ubicaciones-pagina .ubi-encabezado {
            padding: 22px;
        }

        .ubicaciones-pagina .ubi-numero {
            font-size: 2rem;
        }
    }
</style>

<div class="ubicaciones-pagina">
    <div class="ubi-encabezado">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="h3 mb-2">Ubicaciones</h1>

                <p class="mb-0">
                    Consulta las sedes, los espacios registrados
                    y la distribución de sus equipos.
                </p>
            </div>

            @if(auth()->user()->esAdmin())
                <a
                    href="{{ route('ubicaciones.create') }}"
                    class="btn ubi-boton"
                >
                    + Nueva ubicación
                </a>
            @endif
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4">
            <div class="card ubi-card ubi-indicador h-100">
                <div class="card-body p-4">
                    <div class="small text-muted">
                        Ubicaciones registradas
                    </div>

                    <div class="ubi-numero">
                        {{ $totalUbicaciones }}
                    </div>

                    <div class="small text-muted mt-2">
                        Espacios registrados en el catálogo.
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card ubi-card ubi-indicador ubi-indicador-sedes h-100">
                <div class="card-body p-4">
                    <div class="small text-muted">
                        Sedes registradas
                    </div>

                    <div class="ubi-numero">
                        {{ $totalSedes }}
                    </div>

                    <div class="small text-muted mt-2">
                        Sedes distintas de las ubicaciones.
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card ubi-card ubi-indicador ubi-indicador-equipos h-100">
                <div class="card-body p-4">
                    <div class="small text-muted">
                        Equipos ubicados
                    </div>

                    <div class="ubi-numero">
                        {{ $totalEquipos }}
                    </div>

                    <div class="small text-muted mt-2">
                        Equipos asociados a estas ubicaciones.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div
        id="ubi-aviso-graficas"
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
        @foreach($graficasUbicaciones as $grafica)
            <div class="col-12 {{ $grafica['tipo'] === 'doughnut' ? 'col-lg-5' : 'col-lg-7' }}">
                <section class="card ubi-card h-100">
                    <div class="card-body p-4">
                        <h2 class="h5 ubi-titulo mb-1">
                            {{ $grafica['titulo'] }}
                        </h2>

                        <p class="small text-muted mb-4">
                            {{ $grafica['descripcion'] }}
                        </p>

                        @if(array_sum($grafica['cantidades']) > 0)
                            <div class="ubi-grafica">
                                <canvas
                                    id="{{ $grafica['id'] }}"
                                    role="img"
                                    aria-label="{{ $grafica['titulo'] }}"
                                    aria-describedby="{{ $grafica['id'] }}-datos"
                                ></canvas>
                            </div>
                        @else
                            <div class="ubi-vacio">
                                No hay equipos asociados
                                a las ubicaciones registradas.
                            </div>
                        @endif

                        <details class="ubi-datos mt-3">
                            <summary class="small">
                                Ver cantidades
                            </summary>

                            <ul
                                id="{{ $grafica['id'] }}-datos"
                                class="small mt-2 mb-0"
                            >
                                @forelse($grafica['etiquetas'] as $indice => $etiqueta)
                                    <li>
                                        {{ $etiqueta }}:
                                        {{ $grafica['cantidades'][$indice] }}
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
        @endforeach
    </div>

    <div class="card ubi-card">
        <div class="card-header bg-white p-3">
            <h2 class="h6 ubi-titulo mb-1">
                Listado de ubicaciones
            </h2>

            <p class="small text-muted mb-0">
                {{ $totalUbicaciones }} ubicaciones registradas.
            </p>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 ubi-tabla">
                <thead>
                    <tr>
                        <th scope="col">Sede</th>
                        <th scope="col">Nombre</th>
                        <th scope="col">Descripción</th>
                        <th scope="col" class="text-end">Equipos</th>

                        @if(auth()->user()->esAdmin())
                            <th scope="col" class="text-end">
                                Acciones
                            </th>
                        @endif
                    </tr>
                </thead>

                <tbody>
                    @forelse($ubicaciones as $u)
                        <tr>
                            <td>
                                <span class="ubi-sede">
                                    {{ $u->sede ?: 'Sin sede' }}
                                </span>
                            </td>

                            <td class="fw-semibold">
                                {{ $u->nombre }}
                            </td>

                            <td>
                                {{ $u->descripcion ?: '—' }}
                            </td>

                            <td class="text-end">
                                <span class="ubi-cantidad">
                                    {{ $u->equipos_count }}
                                </span>
                            </td>

                            @if(auth()->user()->esAdmin())
                                <td class="text-end text-nowrap">
                                    <a
                                        href="{{ route('ubicaciones.edit', $u) }}"
                                        class="btn btn-sm btn-outline-secondary"
                                    >
                                        Editar
                                    </a>

                                    <form
                                        method="POST"
                                        action="{{ route('ubicaciones.destroy', $u) }}"
                                        class="d-inline"
                                        onsubmit="return confirm('¿Eliminar esta ubicación?')"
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
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td
                                colspan="{{ auth()->user()->esAdmin() ? 5 : 4 }}"
                                class="text-center text-muted py-4"
                            >
                                No hay ubicaciones registradas.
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
    const graficas = @json($graficasUbicaciones);

    if (typeof Chart === 'undefined') {
        document.getElementById('ubi-aviso-graficas').hidden = false;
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

    const fuente = 'system-ui, -apple-system, "Segoe UI", sans-serif';

    graficas.forEach(function (grafica) {
        const canvas = document.getElementById(grafica.id);

        if (!canvas) {
            return;
        }

        const circular = grafica.tipo === 'doughnut';

        const opciones = {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: circular,
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        padding: 18,
                        color: '#526f83',
                        font: {
                            family: fuente
                        }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function (contexto) {
                            const cantidad = Number(
                                contexto.dataset.data[contexto.dataIndex]
                            );

                            const total = grafica.cantidades.reduce(
                                (suma, valor) => suma + Number(valor),
                                0
                            );

                            const porcentaje = total
                                ? (cantidad / total * 100).toFixed(1)
                                : '0.0';

                            return `${contexto.label}: ${cantidad} equipos (${porcentaje}%)`;
                        }
                    }
                }
            }
        };

        if (circular) {
            opciones.cutout = '72%';
        } else {
            canvas.parentElement.style.height =
                Math.max(320, grafica.etiquetas.length * 40 + 65) + 'px';

            opciones.indexAxis = 'y';

            opciones.scales = {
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
            };
        }

        new Chart(canvas, {
            type: grafica.tipo,
            data: {
                labels: grafica.etiquetas,
                datasets: [{
                    label: 'Equipos',
                    data: grafica.cantidades,
                    backgroundColor: grafica.etiquetas.map(
                        (_, indice) => paleta[indice % paleta.length]
                    ),
                    borderColor: '#ffffff',
                    borderWidth: circular ? 4 : 0,
                    borderRadius: circular ? 5 : 7,
                    hoverOffset: circular ? 6 : 0,
                    maxBarThickness: 30
                }]
            },
            options: opciones
        });
    });
})();
</script>
@endsection