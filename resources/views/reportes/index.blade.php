@extends('layouts.app')

@section('titulo', 'Reportes')

@section('contenido')
<style>
    .reportes-header {
        padding: 30px;
        margin-bottom: 26px;
        border: 1px solid #dce8f2;
        border-radius: 22px;
        background:
            radial-gradient(circle at top right, #d6eaf8, transparent 60%),
            linear-gradient(135deg, #f4f8fc, #e8f1f8);
        color: #17496b;
    }

    .reportes-header h1 {
        font-weight: 700;
        letter-spacing: -0.5px;
    }

    .reportes-header p {
        max-width: 620px;
        color: #50677a;
        line-height: 1.7;
    }

    .reportes-header .small {
        color: #637c90;
    }

    .reportes-header .btn {
        padding: 11px 16px;
        border-radius: 10px;
        font-weight: 600;
    }

    .reportes-header .btn-light {
        border: 1px solid #1d628f;
        background: #1d628f;
        color: #ffffff;
    }

    .reportes-header .btn-light:hover {
        border-color: #164d72;
        background: #164d72;
    }

    .reportes-header .btn-outline-light {
        border-color: #adc8dc;
        background: #ffffff;
        color: #17496b;
    }

    .reportes-header .btn-outline-light:hover {
        border-color: #347eac;
        background: #e7f1f8;
        color: #17496b;
    }

    .reporte-card {
        border: 1px solid #e0eaf2;
        border-radius: 18px;
        overflow: hidden;
        background: #ffffff;
        box-shadow: 0 8px 26px rgba(23, 73, 107, 0.06);
    }

    .reporte-card h2 {
        color: #17496b;
        font-weight: 600;
    }

    .reporte-indicador {
        position: relative;
        border-top: 0;
        border-left: 5px solid #17496b;
        background: linear-gradient(135deg, #ffffff, #f3f8fc);
    }

    .reporte-indicador.activos {
        border-left-color: #347eac;
    }

    .reporte-indicador.mantenimiento {
        border-left-color: #68a5cc;
    }

    .reporte-indicador.bajas {
        border-left-color: #8fa5b5;
    }

    .reporte-indicador .card-body {
        padding: 22px;
    }

    .reporte-indicador .small {
        font-weight: 500;
    }

    .reporte-numero {
        color: #17496b;
        font-size: 2.4rem;
        font-weight: 700;
        letter-spacing: -1px;
        line-height: 1.2;
    }

    .reporte-grafica {
        position: relative;
        width: 100%;
        height: 310px;
    }

    .reporte-card details {
        padding-top: 14px;
        border-top: 1px solid #edf2f7;
    }

    .reporte-card summary {
        color: #1d628f !important;
        cursor: pointer;
    }

    .reporte-card details ul {
        padding-left: 20px;
        color: #50677a;
        line-height: 1.9;
    }

    .reporte-card .card-header {
        border-bottom: 1px solid #e6eef5;
        background: #ffffff;
    }

    .reporte-tabla thead th {
        padding: 15px 18px;
        border-bottom: 1px solid #dce8f2;
        background: #eef5fa;
        color: #17496b;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .reporte-tabla tbody td {
        padding: 14px 18px;
        border-color: #eef3f7;
        color: #435d70;
    }

    .reporte-tabla tbody tr:last-child td {
        border-bottom: 0;
    }

    .reporte-vacio {
        height: 310px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 24px;
        border: 1px dashed #c8dce9;
        border-radius: 14px;
        background: #f5f9fc;
        color: #637c90;
        text-align: center;
    }

    @media (max-width: 575px) {
        .reportes-header {
            padding: 22px;
        }

        .reporte-indicador .card-body {
            padding: 18px 14px;
        }

        .reporte-numero {
            font-size: 2rem;
        }
    }

    @media print {
        .no-imprimir {
            display: none !important;
        }

        .reportes-header {
            border: 1px solid #dce6ef;
            background: #ffffff;
            color: #17496b;
        }

        .reportes-header p {
            color: #495057;
        }

        .reporte-card {
            box-shadow: none;
            break-inside: avoid;
        }

        .reporte-grafica {
            height: 260px;
        }
    }
</style>

<div class="reportes-header">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h1 class="h3 mb-2">Reportes del inventario</h1>

            <p class="mb-0">
                Consulta la distribución de los equipos por estado,
                sede, propiedad y tipo.
            </p>

            <div class="small mt-2">
                Sin filtros se incluyen todos los equipos, también los dados de baja.
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2 no-imprimir">
            <a
                href="{{ route('reportes.pdf', $filtros) }}"
                class="btn btn-light"
            >
                Descargar (PDF)
            </a>

            <button
                type="button"
                class="btn btn-outline-light"
                onclick="window.print()"
            >
                Imprimir
            </button>
        </div>
    </div>
</div>

<div class="card reporte-card mb-4 no-imprimir">
    <div class="card-body p-4">
        <h2 class="h6 mb-1">Filtrar inventario</h2>

        <p class="small text-muted mb-3">
            Selecciona uno o varios criterios para consultar los equipos.
        </p>

        <form method="GET" action="{{ url()->current() }}">
            <div class="row g-3 align-items-end">
                <div class="col-12 col-md-4 col-xl-3">
                    <label for="filtro-sede" class="form-label small">
                        Sede
                    </label>

                    <select
                        id="filtro-sede"
                        name="sede"
                        class="form-select"
                    >
                        <option value="">Todas las sedes</option>

                        @foreach($sedes as $sede)
                            <option
                                value="{{ $sede }}"
                                {{ ($filtros['sede'] ?? '') === $sede ? 'selected' : '' }}
                            >
                                {{ $sede }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-4 col-xl-3">
                    <label for="filtro-estado" class="form-label small">
                        Estado
                    </label>

                    <select
                        id="filtro-estado"
                        name="estado"
                        class="form-select"
                    >
                        <option value="">Todos los estados</option>

                        @foreach($estados as $estado)
                            <option
                                value="{{ $estado }}"
                                {{ ($filtros['estado'] ?? '') === $estado ? 'selected' : '' }}
                            >
                                {{ $estado }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-4 col-xl-3">
                    <label for="filtro-tipo" class="form-label small">
                        Tipo de equipo
                    </label>

                    <select
                        id="filtro-tipo"
                        name="tipo"
                        class="form-select"
                    >
                        <option value="">Todos los tipos</option>

                        @foreach($tipos as $tipo)
                            <option
                                value="{{ $tipo->id }}"
                                {{ (string) ($filtros['tipo'] ?? '') === (string) $tipo->id ? 'selected' : '' }}
                            >
                                {{ $tipo->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-xl-3">
                    <div class="d-flex gap-2">
                        <button
                            type="submit"
                            class="btn flex-grow-1"
                            style="background: #1d628f; color: #ffffff; border-radius: 10px;"
                        >
                            Aplicar filtros
                        </button>

                        <a
                            href="{{ url()->current() }}"
                            class="btn btn-outline-secondary"
                            style="border-radius: 10px;"
                        >
                            Limpiar
                        </a>
                    </div>
                </div>
            </div>
        </form>

        @if($errors->any())
            <div class="alert alert-danger mt-3 mb-0" role="alert">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
</div>

<div class="small text-muted mb-3">
    @if($hayFiltros)
        Resultados filtrados:
    @else
        Inventario completo:
    @endif

    {{ $total }} equipos.

    @if(($filtros['sede'] ?? '') !== '')
        Sede: {{ $filtros['sede'] }}.
    @endif

    @if(($filtros['estado'] ?? '') !== '')
        Estado: {{ $filtros['estado'] }}.
    @endif

    @if(($filtros['tipo'] ?? '') !== '')
        Tipo:
        {{ optional($tipos->firstWhere('id', $filtros['tipo']))->nombre ?? 'No encontrado' }}.
    @endif
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card reporte-card reporte-indicador h-100">
            <div class="card-body">
                <div class="small text-muted mb-2">
                    Total de equipos
                </div>

                <div class="reporte-numero">{{ $total }}</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card reporte-card reporte-indicador activos h-100">
            <div class="card-body">
                <div class="small text-muted mb-2">
                    Activos
                </div>

                <div class="reporte-numero">{{ $activos }}</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card reporte-card reporte-indicador mantenimiento h-100">
            <div class="card-body">
                <div class="small text-muted mb-2">
                    En mantenimiento
                </div>

                <div class="reporte-numero">
                    {{ $enMantenimiento }}
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card reporte-card reporte-indicador bajas h-100">
            <div class="card-body">
                <div class="small text-muted mb-2">
                    Dados de baja
                </div>

                <div class="reporte-numero">{{ $dadosDeBaja }}</div>
            </div>
        </div>
    </div>
</div>

<div
    id="aviso-graficas"
    class="alert alert-warning"
    role="alert"
    hidden
>
    No se pudo cargar la librería de gráficas.
    Revisa la conexión a internet. Puedes consultar las tablas inferiores.
</div>

<noscript>
    <div class="alert alert-info">
        Activa JavaScript para visualizar las gráficas.
        Las tablas del reporte están disponibles más abajo.
    </div>
</noscript>

<div class="row g-4 mb-4">
    @foreach($graficas as $grafica)
        <div class="col-12 col-xl-6">
            <section
                class="card reporte-card h-100"
                aria-labelledby="{{ $grafica['id'] }}-titulo"
            >
                <div class="card-body p-4">
                    <h2
                        id="{{ $grafica['id'] }}-titulo"
                        class="h5 mb-1"
                    >
                        {{ $grafica['titulo'] }}
                    </h2>

                    <p class="small text-muted mb-4">
                        {{ $grafica['descripcion'] }}
                    </p>

                    @if(array_sum($grafica['valores']) > 0)
                        <div class="reporte-grafica">
                            <canvas
                                id="{{ $grafica['id'] }}"
                                role="img"
                                aria-label="{{ $grafica['titulo'] }}"
                                aria-describedby="{{ $grafica['id'] }}-datos"
                            >
                                {{ $grafica['titulo'] }}
                            </canvas>
                        </div>
                    @else
                        <div class="reporte-vacio">
                            No hay equipos registrados para esta gráfica.
                        </div>
                    @endif

                    <details class="mt-3">
                        <summary class="small text-primary">
                            Ver cantidades
                        </summary>

                        <ul
                            id="{{ $grafica['id'] }}-datos"
                            class="small mt-2 mb-0"
                        >
                            @forelse($grafica['labels'] as $indice => $etiqueta)
                                <li>
                                    {{ $etiqueta }}:
                                    {{ $grafica['valores'][$indice] }}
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

<div class="card reporte-card mb-4">
    <div class="card-header bg-white p-3">
        <h2 class="h6 mb-1">Existencias por ubicación y estado</h2>

        <p class="small text-muted mb-0">
            Total {{ $hayFiltros ? 'de la selección' : 'del inventario' }}:
                {{ $total }} equipos.
        </p>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 reporte-tabla">
            <thead>
                <tr>
                    <th scope="col">Sede</th>
                    <th scope="col">Ubicación</th>
                    <th scope="col">Estado</th>
                    <th scope="col" class="text-end">Cantidad</th>
                </tr>
            </thead>

            <tbody>
                @forelse($existencias as $fila)
                    <tr>
                        <td>{{ $fila->sede ?: 'Sin sede' }}</td>
                        <td>{{ $fila->ubicacion ?: 'Sin ubicación' }}</td>
                        <td>{{ $fila->estado }}</td>
                        <td class="text-end fw-semibold">
                            {{ $fila->total }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">
                            No hay equipos registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card reporte-card">
    <div class="card-header bg-white p-3">
        <h2 class="h6 mb-0">Existencias por tipo de equipo</h2>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 reporte-tabla">
            <thead>
                <tr>
                    <th scope="col">Tipo</th>
                    <th scope="col" class="text-end">Cantidad</th>
                </tr>
            </thead>

            <tbody>
                @forelse($porTipo as $tipo)
                    <tr>
                        <td>{{ $tipo->nombre }}</td>
                        <td class="text-end fw-semibold">
                            {{ $tipo->equipos_count }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="text-center text-muted py-4">
                            No hay tipos de equipo registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>

<script>
(function () {
    const graficas = @json($graficas);
    const instancias = [];

    if (typeof Chart === 'undefined') {
        document.getElementById('aviso-graficas').hidden = false;
        return;
    }

const colores = [
    '#17496b',
    '#347eac',
    '#68a5cc',
    '#7c9fb8',
    '#386785',
    '#a2c2d8',
    '#526f83',
    '#c4d9e7'
];

    const coloresEstado = {
        'Activo': '#198754',
        'En mantenimiento': '#e3a323',
        'Dado de baja': '#6c757d'
    };

    const coloresPropiedad = {
        'Propio': '#347eac',
        'Alquilado': '#7957a8',
        'Sin registrar': '#a1a9b1'
    };

    Chart.defaults.font.family =
        'system-ui, -apple-system, "Segoe UI", sans-serif';

    Chart.defaults.color = '#526778';

    graficas.forEach(function (grafica) {
        const canvas = document.getElementById(grafica.id);

        if (!canvas) {
            return;
        }

        const esCircular = grafica.tipo === 'doughnut';

        const fondos = grafica.labels.map(function (etiqueta, indice) {
            if (grafica.id === 'grafica-estados') {
                return coloresEstado[etiqueta] ||
                    colores[indice % colores.length];
            }

            if (grafica.id === 'grafica-propiedad') {
                return coloresPropiedad[etiqueta] ||
                    colores[indice % colores.length];
            }

            return colores[indice % colores.length];
        });

        const opciones = {
            responsive: true,
            maintainAspectRatio: false,
            animation: false,
            plugins: {
                legend: {
                    display: esCircular,
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        padding: 18
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function (contexto) {
                            const cantidad = Number(
                                contexto.dataset.data[contexto.dataIndex]
                            );

                            const total = contexto.dataset.data.reduce(
                                (suma, valor) => suma + Number(valor),
                                0
                            );

                            const porcentaje = total > 0
                                ? ((cantidad / total) * 100).toFixed(1)
                                : '0.0';

                            return `${contexto.label}: ${cantidad} equipos (${porcentaje}%)`;
                        }
                    }
                }
            }
        };

        if (esCircular) {
            opciones.cutout = '72%';
        } else {
            opciones.indexAxis = 'y';
            opciones.scales = {
                x: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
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
                        autoSkip: false
                    }
                }
            };

            canvas.parentElement.style.height =
                Math.max(310, grafica.labels.length * 36 + 60) + 'px';
        }

        instancias.push(new Chart(canvas, {
            type: grafica.tipo,
            data: {
                labels: grafica.labels,
                datasets: [{
                    label: 'Equipos',
                    data: grafica.valores,
                    backgroundColor: fondos,
                    borderWidth: esCircular ? 4 : 0,
                    borderColor: '#ffffff',
                    borderRadius: esCircular ? 5 : 8,
                    hoverOffset: esCircular ? 6 : 0
                }]
            },
            options: opciones
        }));
    });

    window.addEventListener('beforeprint', function () {
        instancias.forEach(function (grafica) {
            const altura = grafica.config.type === 'bar'
                ? Math.max(260, grafica.data.labels.length * 28 + 60)
                : 300;

            grafica.resize(500, altura);
        });
    });

    window.addEventListener('afterprint', function () {
        instancias.forEach(function (grafica) {
            grafica.resize();
        });
    });
})();
</script>
@endsection