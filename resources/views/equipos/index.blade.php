@extends('layouts.app')

@section('titulo', 'Equipos')

@section('contenido')
@include('partials.estilos-panel')

<div class="panel-ti">
    <div class="panel-encabezado">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="h3">Equipos</h1>

                <p>
                    Consulta el inventario, sus ubicaciones,
                    responsables y estados.
                </p>
            </div>

            @if(auth()->user()->puedeEscribir())
                <a
                    href="{{ route('equipos.create') }}"
                    class="btn panel-btn no-imprimir"
                >
                    + Registrar equipo
                </a>
            @endif
        </div>
    </div>

    <form
        method="GET"
        action="{{ route('equipos.index') }}"
        class="card panel-card panel-filtros mb-4 no-imprimir"
    >
        <h2 class="h6 panel-card-titulo mb-3">
            Buscar y filtrar equipos
        </h2>

        <div class="row g-3 align-items-end">
            <div class="col-12 col-lg-4">
                <label for="equipo-busqueda" class="form-label">
                    Buscar equipo
                </label>

                <input
                    id="equipo-busqueda"
                    type="text"
                    name="q"
                    value="{{ request('q') }}"
                    class="form-control"
                    placeholder="Código, serie, marca o modelo"
                >
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
                <label for="equipo-ubicacion" class="form-label">
                    Ubicación
                </label>

                <select
                    id="equipo-ubicacion"
                    name="ubicacion_id"
                    class="form-select"
                >
                    <option value="">Todas las ubicaciones</option>

                    @foreach($ubicaciones as $u)
                        <option
                            value="{{ $u->id }}"
                            @selected(request('ubicacion_id') == $u->id)
                        >
                            {{ $u->sede }} · {{ $u->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
                <label for="equipo-tipo" class="form-label">
                    Tipo de equipo
                </label>

                <select
                    id="equipo-tipo"
                    name="tipo_equipo_id"
                    class="form-select"
                >
                    <option value="">Todos los tipos</option>

                    @foreach($tipos as $t)
                        <option
                            value="{{ $t->id }}"
                            @selected(request('tipo_equipo_id') == $t->id)
                        >
                            {{ $t->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-sm-6 col-lg-2">
                <label for="equipo-estado" class="form-label">
                    Estado
                </label>

                <select
                    id="equipo-estado"
                    name="estado"
                    class="form-select"
                >
                    <option value="">Todos los estados</option>

                    @foreach($estados as $estado)
                        <option
                            value="{{ $estado }}"
                            @selected(request('estado') == $estado)
                        >
                            {{ $estado }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 d-flex flex-wrap justify-content-end gap-2">
                <a
                    href="{{ route('equipos.index') }}"
                    class="btn panel-btn-secundario"
                >
                    Limpiar
                </a>

                <button class="btn panel-btn" type="submit">
                    Aplicar filtros
                </button>
            </div>
        </div>
    </form>

    <div class="card panel-card">
        <div class="card-header bg-white p-4">
            <h2 class="h5 panel-card-titulo">
                Inventario de equipos
            </h2>

            <p class="small text-muted mb-0">
                {{ $equipos->total() }} equipos encontrados.
            </p>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 panel-tabla">
                <thead>
                    <tr>
                        <th scope="col">Código</th>
                        <th scope="col">Equipo</th>
                        <th scope="col">Tipo</th>
                        <th scope="col">Ubicación</th>
                        <th scope="col">Responsable</th>
                        <th scope="col">Estado</th>
                        <th scope="col" class="text-end no-imprimir">
                            Acciones
                        </th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($equipos as $e)
                        @php
                            $claseEstado = [
                                'Activo' => 'panel-verde',
                                'En mantenimiento' => 'panel-amarillo',
                                'Dado de baja' => 'panel-gris',
                            ][$e->estado] ?? 'panel-azul';
                        @endphp

                        <tr>
                            <td class="fw-semibold text-nowrap">
                                {{ $e->codigo_inventario }}
                            </td>

                            <td>
                                <div class="fw-semibold">
                                    {{ $e->marca }} {{ $e->modelo }}
                                </div>

                                <div class="small text-muted mt-1">
                                    {{ $e->numero_serie }}
                                </div>
                            </td>

                            <td>
                                {{ $e->tipo->nombre ?? 'Sin tipo' }}
                            </td>

                            <td>
                                {{ $e->ubicacion->nombre ?? 'Sin ubicación' }}
                            </td>

                            <td>
                                {{ $e->responsable->nombre_completo ?? 'Sin asignar' }}
                            </td>

                            <td>
                                <span class="panel-etiqueta {{ $claseEstado }}">
                                    {{ $e->estado }}
                                </span>
                            </td>

                            <td class="text-end text-nowrap no-imprimir">
                                <a
                                    href="{{ route('equipos.show', $e) }}"
                                    class="btn panel-accion"
                                >
                                    Ver
                                </a>

                                <a
                                    href="{{ route('equipos.pdf', $e) }}"
                                    class="btn panel-accion"
                                    aria-label="Descargar PDF del equipo {{ $e->codigo_inventario }}"
                                >
                                    Descargar PDF
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td
                                colspan="7"
                                class="text-center text-muted py-5"
                            >
                                No se encontraron equipos con los criterios seleccionados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4 no-imprimir">
        {{ $equipos->withQueryString()->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection