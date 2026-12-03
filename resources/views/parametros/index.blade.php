@extends('layouts.app')

@section('titulo', 'Parámetros de obsolescencia')

@section('contenido')
@include('partials.estilos-panel')

@php
    $etiquetas = [
        'vida_util_anios' => 'Vida útil (años)',
        'limite_fallas' => 'Límite de fallas',
        'ventana_meses' => 'Ventana de evaluación (meses)',
    ];

    $ayudas = [
        'vida_util_anios' => 'Antigüedad a partir de la cual un equipo genera una alerta por vida útil.',
        'limite_fallas' => 'Cantidad de fallas que genera una alerta dentro del período de evaluación.',
        'ventana_meses' => 'Cantidad de meses que se revisan para contar las fallas del equipo.',
    ];
@endphp

<div class="panel-ti">
    <div class="panel-encabezado">
        <h1 class="h3">Parámetros de obsolescencia</h1>

        <p>
            Configura los criterios de antigüedad y fallas
            utilizados para generar las alertas de los equipos.
        </p>
    </div>

    <form
        method="POST"
        action="{{ route('parametros.update') }}"
        class="card panel-card"
    >
        @csrf
        @method('PUT')

        <div class="card-header bg-white p-4">
            <h2 class="h5 panel-card-titulo">
                Criterios de evaluación
            </h2>

            <p class="small text-muted mb-0">
                Ajusta los valores y guarda los cambios
                para actualizar la configuración.
            </p>
        </div>

        <div class="card-body p-4">
            <div class="row g-4">
                @foreach($parametros as $p)
                    <div class="col-12 col-lg-4">
                        <div class="h-100 rounded-3 border p-4 bg-light">
                            <label
                                for="parametro-{{ $p->clave }}"
                                class="form-label mb-3"
                            >
                                {{ $etiquetas[$p->clave] ?? \Illuminate\Support\Str::headline($p->clave) }}
                            </label>

                            <input
                                id="parametro-{{ $p->clave }}"
                                type="number"
                                min="1"
                                step="1"
                                name="{{ $p->clave }}"
                                class="form-control @error($p->clave) is-invalid @enderror"
                                value="{{ old($p->clave, $p->valor) }}"
                                aria-describedby="ayuda-{{ $p->clave }}"
                                required
                            >

                            @error($p->clave)
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                            <div
                                id="ayuda-{{ $p->clave }}"
                                class="small text-muted mt-3"
                            >
                                {{ $ayudas[$p->clave] ?? $p->descripcion }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="panel-nota">
                <h3 class="h6 panel-card-titulo mb-2">
                    ¿Cuándo se genera una alerta?
                </h3>

                <p class="mb-0">
                    Un equipo que no esté dado de baja genera una alerta
                    cuando alcanza la vida útil configurada o cuando
                    acumula el límite de fallas dentro de la ventana
                    de evaluación.
                </p>
            </div>
        </div>

        <div class="card-footer bg-white p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <span class="small text-muted">
                    Los valores deben ser números enteros mayores que cero.
                </span>

                <button type="submit" class="btn panel-btn">
                    Guardar parámetros
                </button>
            </div>
        </div>
    </form>
</div>
@endsection