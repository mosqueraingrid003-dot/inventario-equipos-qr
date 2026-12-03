@extends('layouts.app')
@section('titulo', $mantenimiento->exists ? 'Editar mantenimiento' : 'Registrar mantenimiento')

@section('contenido')
<h1 class="h3 mb-3">{{ $mantenimiento->exists ? 'Editar mantenimiento' : 'Registrar mantenimiento' }}</h1>

<form method="POST" class="card card-body shadow-sm"
      action="{{ $mantenimiento->exists ? route('mantenimientos.update', $mantenimiento) : route('mantenimientos.store') }}">
    @csrf
    @if($mantenimiento->exists) @method('PUT') @endif

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Equipo *</label>
            <select name="equipo_id" class="form-select" required>
                <option value="">Seleccione...</option>
                @foreach($equipos as $e)
                    <option value="{{ $e->id }}" @selected(old('equipo_id', $mantenimiento->equipo_id) == $e->id)>{{ $e->codigo_inventario }} — {{ $e->marca }} {{ $e->modelo }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Fecha *</label>
            <input type="date" name="fecha" class="form-control"
                   value="{{ old('fecha', optional($mantenimiento->fecha)->format('Y-m-d')) }}" required>
        </div>
       <div class="col-md-3">
            <label class="form-label" for="tipo">
                Tipo de mantenimiento *
            </label>

            <select
                id="tipo"
                name="tipo"
                class="form-select"
                aria-describedby="ayuda-tipo-mantenimiento"
                required
            >
                @foreach($tipos as $t)
                    <option
                        value="{{ $t }}"
                        @selected(old('tipo', $mantenimiento->tipo) == $t)
                    >
                        {{ $t }}
                    </option>
                @endforeach
            </select>

            <details id="ayuda-tipo-mantenimiento" class="mt-2">
                <summary class="small text-primary">
                    <span
                        class="d-inline-flex align-items-center justify-content-center
                            border border-primary rounded-circle me-1"
                    style="width: 20px; height: 20px;"
                    aria-hidden="true"
                >?</span>
                ¿Cuál debo seleccionar?
            </summary>

            <div class="small bg-light border rounded p-3 mt-2">
                 <p class="mb-2">
                    <strong>Preventivo:</strong>
                    trabajo para evitar fallas, como una limpieza
                    o revisión programada de un equipo que funciona.
                </p>

                <p class="mb-2">
                    <strong>Correctivo:</strong>
                    trabajo para corregir una falla detectada,
                    como reemplazar una pieza dañada.
                </p>

                <p class="mb-0 text-muted">
                    Si el mantenimiento corresponde a una falla real,
                    marca también la casilla
                    “Este evento fue una falla del equipo”.
                </p>
            </div>
            </details>
        </div>

    <div class="col-12">
            <label class="form-label" for="tecnico_seleccion">
                Técnico que realizó el mantenimiento *
            </label>

        <select
                id="tecnico_seleccion"
                name="tecnico_seleccion"
                class="form-select @error('tecnico_seleccion') is-invalid @enderror"
                required
        >
            <option value="">Seleccione un técnico...</option>

            @foreach($tecnicos as $tecnico)
                    <option
                        value="{{ $tecnico->id }}"
                        @selected(
                        (string) old('tecnico_seleccion') === (string) $tecnico->id
                    )
                >
                    {{ $tecnico->name }} — Técnico
                </option>
            @endforeach

            <option
                value="externo"
                @selected(old('tecnico_seleccion') === 'externo')
            >
                Técnico externo
            </option>
        </select>

        @error('tecnico_seleccion')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

        <div class="form-text">
            Seleccione un técnico registrado o la opción “Técnico externo”.
        </div>

        @if($mantenimiento->exists && $mantenimiento->responsable_mantenimiento)
            <div class="small text-muted mt-2">
                Responsable guardado:
                {{ $mantenimiento->responsable_mantenimiento }}.
                Confirme quién realizó el trabajo antes de guardar cambios.
            </div>
        @endif
    </div>

    <div class="col-12" id="contenedor-tecnico-interno" hidden>
    <label class="form-label" for="tecnico_interno">
        Nombre completo del técnico interno *
    </label>

    <input
        type="text"
        id="tecnico_interno"
        name="tecnico_interno"
        class="form-control @error('tecnico_interno') is-invalid @enderror"
        value="{{ old('tecnico_interno', $mantenimiento->responsable_mantenimiento) }}"
        placeholder="Nombre completo de quien realizó el mantenimiento"
        maxlength="120"
    >

    @error('tecnico_interno')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>

    <div class="col-12" id="contenedor-tecnico-externo" hidden>
        <label class="form-label" for="tecnico_externo">
            Nombre completo del técnico externo *
    </label>

    <input
        type="text"
        id="tecnico_externo"
        name="tecnico_externo"
        class="form-control @error('tecnico_externo') is-invalid @enderror"
        value="{{ old('tecnico_externo', $mantenimiento->responsable_mantenimiento) }}"
        placeholder="Nombre de quien realizó el mantenimiento"
        maxlength="120"
    >

    @error('tecnico_externo')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>

        </div>
        <div class="col-12">
            <label class="form-label">Descripción del trabajo *</label>
            <textarea name="descripcion" rows="3" class="form-control" required>{{ old('descripcion', $mantenimiento->descripcion) }}</textarea>
        </div>
        <div class="col-md-4">
            <label class="form-label">Costo (COP)</label>
            <input type="number" step="0.01" min="0" name="costo" class="form-control"
                   value="{{ old('costo', $mantenimiento->costo) }}">
        </div>
        <div class="col-md-8 d-flex align-items-end">
            <div class="form-check">
                {{-- El campo oculto envía 0 cuando la casilla está sin marcar --}}
                <input type="hidden" name="es_falla" value="0">
                <input class="form-check-input" type="checkbox" id="es_falla" name="es_falla" value="1"
                       @checked(old('es_falla', $mantenimiento->es_falla))>
                <label class="form-check-label" for="es_falla">Este evento fue una falla del equipo (cuenta para la regla de obsolescencia)</label>
            </div>
        </div>
    </div>

    <div class="mt-4 d-flex gap-2">
        <button class="btn btn-primary" type="submit">Guardar</button>
        <a class="btn btn-outline-secondary" href="{{ route('mantenimientos.index') }}">Cancelar</a>
    </div>
</form>
   <script>
    function prepararSeleccionTecnico() {
        const seleccion = document.getElementById('tecnico_seleccion');

        const contenedorInterno = document.getElementById('contenedor-tecnico-interno');
        const nombreInterno = document.getElementById('tecnico_interno');

        const contenedorExterno = document.getElementById('contenedor-tecnico-externo');
        const nombreExterno = document.getElementById('tecnico_externo');

        if (
            !seleccion ||
            !contenedorInterno ||
            !nombreInterno ||
            !contenedorExterno ||
            !nombreExterno
        ) {
            return;
        }

        function actualizarCamposTecnico() {
            const esExterno = seleccion.value === 'externo';
            const esInterno = seleccion.value !== '' && !esExterno;

            contenedorInterno.hidden = !esInterno;
            nombreInterno.required = esInterno;
            nombreInterno.disabled = !esInterno;

            contenedorExterno.hidden = !esExterno;
            nombreExterno.required = esExterno;
            nombreExterno.disabled = !esExterno;
        }

        seleccion.addEventListener('change', actualizarCamposTecnico);
        actualizarCamposTecnico();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', prepararSeleccionTecnico);
    } else {
        prepararSeleccionTecnico();
    }
</script>
@endsection
