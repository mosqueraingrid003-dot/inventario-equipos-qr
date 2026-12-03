@extends('layouts.app')

@section('titulo', 'Inicio')

@section('contenido')
@include('partials.estilos-panel')

<div class="panel-ti">
    <div class="panel-encabezado">
        <h1 class="h3">Resumen del inventario</h1>

        <p>
            Consulta el estado general de los equipos,
            las alertas de obsolescencia y su distribución por ubicación.
        </p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card panel-card panel-indicador h-100">
                <div class="card-body p-4">
                    <div class="small text-muted">
                        Total de equipos
                    </div>

                    <div class="panel-numero">{{ $total }}</div>

                    <div class="small text-muted mt-2">
                        Inventario registrado.
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card panel-card panel-indicador panel-indicador-activos h-100">
                <div class="card-body p-4">
                    <div class="small text-muted">
                        Activos
                    </div>

                    <div class="panel-numero">{{ $activos }}</div>

                    <div class="small text-muted mt-2">
                        Equipos con estado activo.
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card panel-card panel-indicador panel-indicador-mantenimiento h-100">
                <div class="card-body p-4">
                    <div class="small text-muted">
                        En mantenimiento
                    </div>

                    <div class="panel-numero">{{ $enMantenim }}</div>

                    <div class="small text-muted mt-2">
                        Equipos en revisión o reparación.
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <a
                href="{{ route('alertas.index') }}"
                class="panel-tarjeta-enlace"
            >
                <div class="card panel-card panel-indicador panel-indicador-alertas h-100">
                    <div class="card-body p-4">
                        <div class="small text-muted">
                            Con alerta de obsolescencia
                        </div>

                        <div class="panel-numero panel-numero-alerta">
                            {{ $conAlerta }}
                        </div>

                        <div class="small mt-2 panel-enlace">
                            Consultar alertas
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <div class="card panel-card">
        <div class="card-header bg-white p-4">
            <h2 class="h5 panel-card-titulo">
                Equipos por ubicación
            </h2>

            <p class="small text-muted mb-0">
                Selecciona una ubicación para consultar sus equipos.
            </p>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 panel-tabla">
                <thead>
                    <tr>
                        <th scope="col">Sede</th>
                        <th scope="col">Ubicación</th>
                        <th scope="col" class="text-end">Equipos</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($ubicaciones as $u)
                        <tr>
                            <td>
                                <span class="panel-etiqueta panel-azul">
                                    {{ $u->sede }}
                                </span>
                            </td>

                            <td>
                                <a
                                    href="{{ route('equipos.index', ['ubicacion_id' => $u->id]) }}"
                                    class="panel-enlace"
                                >
                                    {{ $u->nombre }}
                                </a>
                            </td>

                            <td class="text-end">
                                <span class="panel-cantidad">
                                    {{ $u->equipos_count }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted py-4">
                                Aún no hay ubicaciones registradas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="panel-nota">
        Equipos dados de baja: {{ $dadosDeBaja }}
    </div>
</div>
@endsection