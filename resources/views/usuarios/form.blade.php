@extends('layouts.app')

@section('titulo', $usuario->exists ? 'Editar usuario' : 'Nuevo usuario')

@section('contenido')
@php
    $administradorProtegido = $usuario->exists
        && strtolower(trim($usuario->email ?? '')) === 'admin@inventario.test';
@endphp

<h1 class="h3 mb-3">
    {{ $usuario->exists ? 'Editar usuario' : 'Nuevo usuario' }}
</h1>

@if($administradorProtegido)
    <div class="alert alert-info">
        Cuenta administradora principal protegida.
        Puedes actualizar el nombre y la contraseña.
        El correo, el rol y el estado se mantienen fijos.
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form
    method="POST"
    class="card card-body shadow-sm"
    action="{{ $usuario->exists ? route('usuarios.update', $usuario) : route('usuarios.store') }}"
>
    @csrf

    @if($usuario->exists)
        @method('PUT')
    @endif

    <div class="row g-3">
        <div class="col-md-6">
            <label for="nombre" class="form-label">Nombre *</label>

            <input
                id="nombre"
                type="text"
                name="name"
                class="form-control"
                value="{{ old('name', $usuario->name) }}"
                maxlength="100"
                required
            >
        </div>

        <div class="col-md-6">
            <label for="correo" class="form-label">Correo *</label>

            @if($administradorProtegido)
                <input
                    id="correo"
                    type="email"
                    class="form-control bg-light"
                    value="{{ $usuario->email }}"
                    readonly
                >
            @else
                <input
                    id="correo"
                    type="email"
                    name="email"
                    class="form-control"
                    value="{{ old('email', $usuario->email) }}"
                    maxlength="120"
                    required
                >
            @endif
        </div>

        <div class="col-md-6">
            <label for="password" class="form-label">
                Contraseña
                {{ $usuario->exists ? '(déjala vacía para no cambiarla)' : '*' }}
            </label>

            <input
                id="password"
                type="password"
                name="password"
                class="form-control"
                minlength="8"
                autocomplete="new-password"
                {{ $usuario->exists ? '' : 'required' }}
            >
        </div>

        <div class="col-md-6">
            <label for="password-confirmacion" class="form-label">
                Confirmar contraseña
            </label>

            <input
                id="password-confirmacion"
                type="password"
                name="password_confirmation"
                class="form-control"
                minlength="8"
                autocomplete="new-password"
            >
        </div>

        @if(! $administradorProtegido)
            <div class="col-md-6">
                <label for="rol" class="form-label">Rol *</label>

                <select
                    id="rol"
                    name="role_id"
                    class="form-select"
                    required
                >
                    @foreach($roles as $r)
                        <option
                            value="{{ $r->id }}"
                            @selected(old('role_id', $usuario->role_id) == $r->id)
                        >
                            {{ $r->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 d-flex align-items-end">
                <div class="form-check">
                    <input type="hidden" name="activo" value="0">

                    <input
                        class="form-check-input"
                        type="checkbox"
                        id="activo"
                        name="activo"
                        value="1"
                        @checked(old('activo', $usuario->activo))
                    >

                    <label class="form-check-label" for="activo">
                        Usuario activo (puede iniciar sesión)
                    </label>
                </div>
            </div>
        @endif
    </div>

    <div class="mt-4 d-flex gap-2">
        <button class="btn btn-primary" type="submit">
            Guardar
        </button>

        <a
            class="btn btn-outline-secondary"
            href="{{ route('usuarios.index') }}"
        >
            Cancelar
        </a>
    </div>
</form>
@endsection