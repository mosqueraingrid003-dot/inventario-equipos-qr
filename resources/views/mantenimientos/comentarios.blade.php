@extends('layouts.app')

@section('titulo', 'Comentarios del mantenimiento')

@section('contenido')
@include('partials.estilos-panel')

<div class="panel-ti">
    <div class="panel-encabezado">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="h3">Detalle del mantenimiento</h1>
                <p>
                    Consulta la información original y agrega comentarios
                    de seguimiento.
                </p>
            </div>

            <a
                href="{{ route('mantenimientos.index') }}"
                class="btn panel-btn-secundario"
            >
                Volver
            </a>
        </div>
    </div>

    @if(session('exito'))
        <div class="alert alert-success" role="status">
            {{ session('exito') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger" role="alert">
            {{ session('error') }}
        </div>
    @endif

    <section class="card panel-card mb-4">
        <div class="card-body p-4">
            <h2 class="h5 panel-card-titulo mb-3">
                Información original
            </h2>

            <div class="alert alert-info">
                Este mantenimiento es de solo lectura.
                Los comentarios no modifican sus datos originales.
            </div>

            <dl class="row mb-0">
                <dt class="col-sm-4 col-lg-3">Equipo</dt>
                <dd class="col-sm-8 col-lg-9">
                    {{ $mantenimiento->equipo?->codigo_inventario ?? 'Sin equipo' }}
                    — {{ $mantenimiento->equipo?->marca }}
                    {{ $mantenimiento->equipo?->modelo }}
                </dd>

                <dt class="col-sm-4 col-lg-3">Fecha</dt>
                <dd class="col-sm-8 col-lg-9">
                    {{ $mantenimiento->fecha?->format('d/m/Y') }}
                </dd>

                <dt class="col-sm-4 col-lg-3">Tipo</dt>
                <dd class="col-sm-8 col-lg-9">
                    {{ $mantenimiento->tipo }}
                </dd>

                <dt class="col-sm-4 col-lg-3">Técnico responsable</dt>
                <dd class="col-sm-8 col-lg-9">
                    {{ $mantenimiento->responsable_mantenimiento
                        ?: 'No registrado' }}
                </dd>

                <dt class="col-sm-4 col-lg-3">Registrado por</dt>
                <dd class="col-sm-8 col-lg-9">
                    {{ $mantenimiento->tecnico?->name ?? 'Usuario no disponible' }}
                </dd>

                <dt class="col-sm-4 col-lg-3">Descripción del trabajo</dt>
                <dd class="col-sm-8 col-lg-9">
                    <div style="white-space: pre-wrap; overflow-wrap: anywhere;">{{ $mantenimiento->descripcion }}</div>
                </dd>

                <dt class="col-sm-4 col-lg-3">Costo</dt>
                <dd class="col-sm-8 col-lg-9">
                    ${{ number_format($mantenimiento->costo, 0, ',', '.') }} COP
                </dd>

                <dt class="col-sm-4 col-lg-3">Fue una falla</dt>
                <dd class="col-sm-8 col-lg-9">
                    {{ $mantenimiento->es_falla ? 'Sí' : 'No' }}
                </dd>
            </dl>
        </div>
    </section>

@if(auth()->user()->puedeEscribir())
    <section class="card panel-card mb-4">
        <div class="card-body p-4">
            <h2 class="h5 panel-card-titulo mb-3">
                Agregar comentario
            </h2>

            {{-- Aquí conserva tu formulario completo actual --}}
        </div>
    </section>
@endif

        <form
            method="POST"
            action="{{ route('mantenimientos.comentar', $mantenimiento) }}"
        >
            @csrf

            <div class="mb-3">
                <label for="usuario_comentario" class="form-label">
                    Cuenta que registra el comentario
                </label>

                <input
                    type="text"
                    id="usuario_comentario"
                    class="form-control bg-light"
                    value="{{ auth()->user()->name }}"
                    readonly
                >

                <div class="form-text">
                    Usuario con el que iniciaste sesión.
                </div>
            </div>

            <div class="mb-3">
                <label for="autor_nombre" class="form-label">
                    Nombre de quien realiza el comentario *
                </label>

                <input
                    type="text"
                    id="autor_nombre"
                    name="autor_nombre"
                    class="form-control @error('autor_nombre') is-invalid @enderror"
                    value="{{ old('autor_nombre') }}"
                    placeholder="Escribe tu nombre completo"
                    maxlength="255"
                    autocomplete="name"
                    required
                >

                @error('autor_nombre')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="comentario" class="form-label">
                    Comentario de seguimiento *
                </label>

                <textarea
                    id="comentario"
                    name="comentario"
                    rows="5"
                    maxlength="3000"
                    class="form-control @error('comentario') is-invalid @enderror"
                    style="display: block; width: 100%; min-height: 150px; resize: vertical;"
                    placeholder="Describe lo que realizaste, verificaste u observaste..."
                    required
                >{{ old('comentario') }}</textarea>

                @error('comentario')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

                <div class="form-text">
                    Se guardará con el nombre indicado, la fecha y la hora.
                    No cambiará la información original del mantenimiento.
                </div>
            </div>

            <button type="submit" class="btn panel-btn">
                Publicar comentario
            </button>
        </form>
    </div>
</section>

    <section class="card panel-card">
        <div class="card-body p-4">
            <h2 class="h5 panel-card-titulo mb-4">
                Historial de comentarios ({{ $comentarios->total() }})
            </h2>

            @forelse($comentarios as $comentario)
                <article class="border rounded p-3 mb-3">
                    <div class="d-flex flex-wrap justify-content-between gap-2 mb-2">
                        <span class="fw-semibold">
                            {{ $comentario->autor_nombre }}
                        </span>

                        <span class="small text-muted">
                            {{ $comentario->created_at?->format('d/m/Y H:i') }}
                        </span>
                    </div>

                    <div style="white-space: pre-wrap; overflow-wrap: anywhere;">{{ $comentario->comentario }}</div>
                </article>
            @empty
                <p class="text-muted mb-0">
                    Este mantenimiento todavía no tiene comentarios.
                </p>
            @endforelse

            <div class="mt-3">
                {{ $comentarios->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </section>
</div>
@endsection