@extends('layouts.app')

@section('titulo', 'Detalle del tipo de equipo')

@section('contenido')
@include('partials.estilos-panel')

<div class="panel-ti">
    <div class="panel-encabezado">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="h3">
                    {{ $tipo->nombre }}
                </h1>

                <p>
                    Consulta los datos de esta categoría
                    y sus equipos asociados.
                </p>
            </div>

            <a
                href="{{ route('tipos.index') }}"
                class="btn panel-btn-secundario"
            >
                Volver a tipos de equipo
            </a>
        </div>
    </div>

    <section class="card panel-card mb-4">
        <div class="card-body p-4">
            <h2 class="h5 panel-card-titulo mb-3">
                Información del tipo de equipo
            </h2>

            <dl class="row mb-0">
                <dt class="col-sm-4">
                    Nombre
                </dt>

                <dd class="col-sm-8">
                    {{ $tipo->nombre }}
                </dd>

                <dt class="col-sm-4">
                    Equipos asociados
                </dt>

                <dd class="col-sm-8">
                    {{ $equipos->total() }}
                </dd>
            </dl>

            <p class="small text-muted mt-3 mb-0">
                Esta pantalla es de consulta y no permite modificar
                ni eliminar el tipo de equipo.
            </p>
        </div>
    </section>

    <section class="card panel-card">
        <div class="card-header bg-white p-4">
            <h2 class="h5 panel-card-titulo">
                Equipos de esta categoría
            </h2>

            <p class="small text-muted mb-0">
                {{ $equipos->total() }} equipos asociados.
            </p>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 panel-tabla">
                <thead>
                    <tr>
                        <th scope="col">Código</th>
                        <th scope="col">Equipo</th>
                        <th scope="col">Ubicación</th>
                        <th scope="col">Responsable</th>
                        <th scope="col">Estado</th>
                        <th scope="col" class="text-end">
                            Acciones
                        </th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($equipos as $equipo)
                        @php
                            $claseEstado = [
                                'Activo' => 'panel-verde',
                                'En mantenimiento' => 'panel-amarillo',
                                'Dado de baja' => 'panel-gris',
                            ][$equipo->estado] ?? 'panel-azul';
                        @endphp

                        <tr>
                            <td class="fw-semibold text-nowrap">
                                {{ $equipo->codigo_inventario }}
                            </td>

                            <td>
                                <div class="fw-semibold">
                                    {{ $equipo->marca }}
                                    {{ $equipo->modelo }}
                                </div>

                                <div class="small text-muted mt-1">
                                    {{ $equipo->numero_serie }}
                                </div>
                            </td>

                            <td>
                                @if($equipo->ubicacion)
                                    {{ $equipo->ubicacion->sede }}
                                    — {{ $equipo->ubicacion->nombre }}
                                @else
                                    Sin ubicación
                                @endif
                            </td>

                            <td>
                                {{ $equipo->responsable->nombre_completo ?? 'Sin asignar' }}
                            </td>

                            <td>
                                <span class="panel-etiqueta {{ $claseEstado }}">
                                    {{ $equipo->estado }}
                                </span>
                            </td>

                            <td class="text-end text-nowrap">
                                <a
                                    href="{{ route('equipos.show', $equipo) }}"
                                    class="btn panel-accion"
                                >
                                    Ver equipo
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td
                                colspan="6"
                                class="text-center text-muted py-4"
                            >
                                No hay equipos asociados a este tipo.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <div class="mt-4">
        {{ $equipos->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection