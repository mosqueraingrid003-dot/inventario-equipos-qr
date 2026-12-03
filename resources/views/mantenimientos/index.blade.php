@extends('layouts.app')

@section('titulo', 'Mantenimientos')

@section('contenido')
@include('partials.estilos-panel')

<div class="panel-ti">
    <div class="panel-encabezado">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="h3">Mantenimientos</h1>

                <p>
                    Consulta las intervenciones realizadas,
                    las fallas registradas y sus costos.
                </p>
            </div>

            @if(auth()->user()->puedeEscribir())
                <a
                    href="{{ route('mantenimientos.create') }}"
                    class="btn panel-btn no-imprimir"
                >
                    + Registrar mantenimiento
                </a>
            @endif
        </div>
    </div>

    <form
        method="GET"
        action="{{ route('mantenimientos.index') }}"
        class="card panel-card panel-filtros mb-4 no-imprimir"
    >
        <h2 class="h6 panel-card-titulo mb-3">
            Filtrar mantenimientos
        </h2>

        <div class="row g-3 align-items-end">
            <div class="col-12 col-lg-6">
                <label for="mantenimiento-equipo" class="form-label">
                    Equipo
                </label>

                <select
                    id="mantenimiento-equipo"
                    name="equipo_id"
                    class="form-select"
                >
                    <option value="">Todos los equipos</option>

                    @foreach($equipos as $e)
                        <option
                            value="{{ $e->id }}"
                            @selected(request('equipo_id') == $e->id)
                        >
                            {{ $e->codigo_inventario }}
                            — {{ $e->marca }} {{ $e->modelo }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-6 col-lg-3">
                <label for="mantenimiento-tipo" class="form-label">
                    Tipo de mantenimiento
                </label>

                <select
                    id="mantenimiento-tipo"
                    name="tipo"
                    class="form-select"
                >
                    <option value="">Todos los tipos</option>

                    @foreach($tipos as $t)
                        <option
                            value="{{ $t }}"
                            @selected(request('tipo') == $t)
                        >
                            {{ $t }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-6 col-lg-3">
                <div class="d-flex gap-2">
                    <a
                        href="{{ route('mantenimientos.index') }}"
                        class="btn panel-btn-secundario"
                    >
                        Limpiar
                    </a>

                    <button
                        class="btn panel-btn flex-grow-1"
                        type="submit"
                    >
                        Filtrar
                    </button>
                </div>
            </div>
        </div>
    </form>

    <div class="card panel-card">
        <div class="card-header bg-white p-4">
            <h2 class="h5 panel-card-titulo">
                Historial de mantenimientos
            </h2>

            <p class="small text-muted mb-0">
                {{ $mantenimientos->total() }} registros encontrados.
            </p>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 panel-tabla">
                <thead>
                    <tr>
                        <th scope="col">Fecha</th>
                        <th scope="col">Equipo</th>
                        <th scope="col">Tipo</th>
                        <th scope="col">Falla</th>
                        <th scope="col">Descripción</th>
                        <th scope="col" class="text-end">Costo</th>
                        <th scope="col">Técnico</th>

                        @if(auth()->user()->puedeEscribir())
                            <th scope="col" class="text-end no-imprimir">
                                Acciones
                            </th>
                        @endif
                    </tr>
                </thead>

                <tbody>
                    @forelse($mantenimientos as $m)
                        <tr>
                            <td class="text-nowrap">
                                {{ $m->fecha->format('d/m/Y') }}
                            </td>

                            <td class="text-nowrap">
                                <a
                                    href="{{ route('equipos.show', $m->equipo_id) }}"
                                    class="panel-enlace"
                                >
                                    {{ $m->equipo->codigo_inventario }}
                                </a>
                            </td>

                            <td>
                                <span class="panel-etiqueta panel-azul">
                                    {{ $m->tipo }}
                                </span>
                            </td>

                            <td>
                                @if($m->es_falla)
                                    <span class="panel-etiqueta panel-rojo">
                                        Sí
                                    </span>
                                @else
                                    <span class="panel-etiqueta panel-gris">
                                        No
                                    </span>
                                @endif
                            </td>

                            <td>
                                {{ \Illuminate\Support\Str::limit($m->descripcion, 60) }}
                            </td>

                            <td class="text-end text-nowrap fw-semibold">
                                ${{ number_format($m->costo, 0, ',', '.') }}
                            </td>

                            <td>
                                {{ $m->tecnico->name ?? 'Sin asignar' }}
                            </td>

                            @if(auth()->user()->puedeEscribir())
                                <td class="text-end text-nowrap no-imprimir">
                                    <a
                                        href="{{ route('mantenimientos.edit', $m) }}"
                                        class="btn panel-accion"
                                    >
                                        Comentar
                                    </a>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td
                                colspan="{{ auth()->user()->puedeEscribir() ? 8 : 7 }}"
                                class="text-center text-muted py-5"
                            >
                                No se encontraron mantenimientos
                                con los criterios seleccionados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4 no-imprimir">
        {{ $mantenimientos->withQueryString()->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection