@extends('layouts.app')

@section('titulo', 'Alertas de obsolescencia')

@section('contenido')
<style>
    .alertas-header {
        padding: 26px;
        margin-bottom: 22px;
        border-radius: 18px;
        background: linear-gradient(120deg, #17496b, #347eac);
        color: #ffffff;
    }

    .alertas-header p {
        color: #e2eff8;
    }

    .alertas-card {
        border: 1px solid #e0e8f0;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(23, 73, 107, 0.06);
    }

    .alertas-card .form-select {
        min-height: 44px;
        border-radius: 9px;
    }

    .alertas-tabla thead th {
        padding: 14px;
        background: #eef5fa;
        color: #17496b;
        white-space: nowrap;
    }

    .alertas-tabla tbody td {
        padding: 14px;
    }

    .alerta-motivo {
        display: block;
        padding: 6px 9px;
        margin-bottom: 5px;
        border-radius: 7px;
        background: #fff0f0;
        color: #a12936;
        font-size: 0.8rem;
    }
</style>

<div class="alertas-header">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h1 class="h3 mb-2">Alertas de obsolescencia</h1>

            <p class="mb-0">
                Consulta los equipos que requieren evaluación
                según su antigüedad o sus fallas registradas.
            </p>
        </div>

        <a
            href="{{ route('equipos.index') }}"
            class="btn btn-outline-light"
        >
            Ver inventario
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card alertas-card h-100">
            <div class="card-body">
                <div class="text-muted small">
                    Equipos encontrados con alerta
                </div>

                <div class="fs-2 fw-bold text-danger">
                    {{ $alertas->count() }}
                </div>

                <div class="small text-muted">
                    Resultado según los filtros seleccionados.
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card alertas-card h-100">
            <div class="card-body">
                <div class="text-muted small">
                    Umbral de antigüedad
                </div>

                <div class="fs-2 fw-bold text-primary">
                    {{ $vidaUtil }} años
                </div>

                <div class="small text-muted">
                    Genera alerta al alcanzar o superar este valor.
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card alertas-card h-100">
            <div class="card-body">
                <div class="text-muted small">
                    Umbral de fallas
                </div>

                <div class="fs-2 fw-bold text-primary">
                    {{ $fallas }} fallas
                </div>

                <div class="small text-muted">
                    O más, durante los últimos {{ $ventana }} meses.
                </div>
            </div>
        </div>
    </div>
</div>

<form
    method="GET"
    action="{{ route('alertas.index') }}"
    class="card alertas-card mb-4"
>
    <div class="card-body p-4">
        <h2 class="h6 mb-3">Filtrar alertas</h2>

        <div class="row g-3">
            <div class="col-12 col-lg-4">
                <label for="filtro-equipo" class="form-label">
                    Buscar equipo
                </label>

                <select
                    id="filtro-equipo"
                    name="equipo_id"
                    class="form-select"
                >
                    <option value="">
                        Todos los equipos con alerta
                    </option>

                    @foreach($equiposParaBuscar as $equipoOpcion)
                        <option
                            value="{{ $equipoOpcion->id }}"
                            @selected(
                                request('equipo_id') == $equipoOpcion->id
                            )
                        >
                            {{ $equipoOpcion->codigo_inventario }}
                            — {{ $equipoOpcion->marca }}
                            {{ $equipoOpcion->modelo }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-4 col-lg-3">
                <label for="filtro-tipo" class="form-label">
                    Tipo de equipo
                </label>

                <select
                    id="filtro-tipo"
                    name="tipo_equipo_id"
                    class="form-select"
                >
                    <option value="">Todos los tipos</option>

                    @foreach($tipos as $tipo)
                        <option
                            value="{{ $tipo->id }}"
                            @selected(
                                request('tipo_equipo_id') == $tipo->id
                            )
                        >
                            {{ $tipo->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-4 col-lg-3">
                <label for="filtro-ubicacion" class="form-label">
                    Ubicación / sede
                </label>

                <select
                    id="filtro-ubicacion"
                    name="ubicacion_id"
                    class="form-select"
                >
                    <option value="">Todas las ubicaciones</option>

                    @foreach($ubicaciones as $ubicacion)
                        <option
                            value="{{ $ubicacion->id }}"
                            @selected(
                                request('ubicacion_id') == $ubicacion->id
                            )
                        >
                            {{ $ubicacion->sede }}
                            — {{ $ubicacion->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-4 col-lg-2">
                <label for="filtro-propiedad" class="form-label">
                    Propiedad
                </label>

                <select
                    id="filtro-propiedad"
                    name="propiedad"
                    class="form-select"
                >
                    <option value="">Todas</option>

                    @foreach($propiedades as $propiedad)
                        <option
                            value="{{ $propiedad }}"
                            @selected(
                                request('propiedad') === $propiedad
                            )
                        >
                            {{ $propiedad }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2 mt-3">
            <button type="submit" class="btn btn-primary">
                Filtrar
            </button>

            <a
                href="{{ route('alertas.index') }}"
                class="btn btn-outline-secondary"
            >
                Limpiar filtros
            </a>
        </div>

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
</form>

<div class="card alertas-card">
    <div class="card-header bg-white p-3">
        <h2 class="h6 mb-1">Equipos con alerta</h2>

        <p class="small text-muted mb-0">
            Basta cumplir uno de los dos umbrales.
            Los equipos dados de baja no se incluyen.
        </p>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 alertas-tabla">
            <thead>
                <tr>
                    <th scope="col">Código</th>
                    <th scope="col">Equipo</th>
                    <th scope="col">Ubicación</th>
                    <th scope="col">Propiedad</th>
                    <th scope="col">Antigüedad</th>
                    <th scope="col">Fallas recientes</th>
                    <th scope="col">Motivo</th>
                    <th scope="col">Acciones</th>
                </tr>
            </thead>

            <tbody>
                @forelse($alertas as $fila)
                    @php($e = $fila['equipo'])

                    <tr>
                        <td class="fw-semibold">
                            {{ $e->codigo_inventario }}
                        </td>

                        <td>
                            {{ $e->marca }} {{ $e->modelo }}

                            <div class="small text-muted">
                                {{ $e->tipo?->nombre ?? 'Sin tipo' }}
                            </div>
                        </td>

                        <td>
                            {{ $e->ubicacion?->nombre ?? 'Sin ubicación' }}

                            <div class="small text-muted">
                                {{ $e->ubicacion?->sede }}
                            </div>
                        </td>

                        <td>
                            {{ $e->propiedad ?: 'Sin registrar' }}
                        </td>

                        <td>
                            {{ $fila['alerta']['antiguedad'] }} años
                        </td>

                        <td>
                            {{ $fila['alerta']['fallas'] }}
                        </td>

                        <td>
                            @foreach($fila['alerta']['motivos'] as $motivo)
                                <span class="alerta-motivo">
                                    {{ $motivo }}
                                </span>
                            @endforeach
                        </td>

                        <td>
                            <a
                                href="{{ route('equipos.show', $e) }}"
                                class="btn btn-sm btn-outline-primary text-nowrap"
                            >
                                Ver equipo
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td
                            colspan="8"
                            class="text-center text-muted py-5"
                        >
                            No se encontraron equipos con alerta
                            para los filtros seleccionados.

                            <div class="small mt-2">
                                Prueba con otra selección o pulsa
                                “Limpiar filtros”.
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection