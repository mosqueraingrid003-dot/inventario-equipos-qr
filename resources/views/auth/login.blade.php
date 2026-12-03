@extends('layouts.app')

@section('titulo', 'Iniciar sesión')

@section('contenido')
<style>
    .login-page {
        min-height: 78vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 32px 16px;
        border-radius: 24px;
        background:
            radial-gradient(circle at top left, #dceefa, transparent 55%),
            linear-gradient(135deg, #f4f8fc, #e8f1f8);
    }

    .login-panel {
        width: 100%;
        max-width: 960px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        overflow: hidden;
        border: 1px solid #dce6ef;
        border-radius: 22px;
        background: #ffffff;
        box-shadow: 0 18px 50px rgba(20, 65, 98, 0.12);
    }

    .login-brand {
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 40px 32px;
        background: #f0f7fc;
        border-right: 1px solid #e0ebf3;
    }

    .login-logo {
        display: block;
        width: 100%;
        max-width: 340px;
        height: auto;
        margin: 0 auto 24px;
        border-radius: 14px;
    }

    .login-description {
        margin-bottom: 22px;
        color: #50677a;
        line-height: 1.7;
    }

    .login-features {
        display: grid;
        gap: 10px;
    }

    .login-feature {
        padding: 11px 14px;
        border: 1px solid #dce8f2;
        border-radius: 10px;
        background: #ffffff;
        color: #204c6c;
        font-size: 0.9rem;
    }

    .login-form-area {
        padding: 46px 36px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .login-heading {
        margin-bottom: 8px;
        color: #17496b;
        font-size: 1.8rem;
        font-weight: 700;
    }

    .login-subtitle {
        margin-bottom: 28px;
        color: #6b7d8d;
    }

    .login-form-area .form-control {
        min-height: 48px;
        border-radius: 10px;
        border-color: #ccdbe7;
    }

    .login-form-area .form-control:focus {
        border-color: #347eac;
        box-shadow: 0 0 0 0.2rem rgba(52, 126, 172, 0.15);
    }

    .login-submit {
        min-height: 48px;
        border: 0;
        border-radius: 10px;
        background: #1d628f;
        color: #ffffff;
        font-weight: 600;
        transition: background-color 0.2s ease;
    }

    .login-submit:hover,
    .login-submit:focus {
        background: #164d72;
        color: #ffffff;
    }

    .login-footer {
        margin: 24px 0 0;
        text-align: center;
        color: #7a8996;
        font-size: 0.8rem;
    }

    @media (max-width: 767px) {
        .login-panel {
            grid-template-columns: 1fr;
        }

        .login-brand {
            padding: 26px 24px;
            border-right: 0;
            border-bottom: 1px solid #e0ebf3;
        }

        .login-logo {
            max-width: 260px;
            margin-bottom: 16px;
        }

        .login-form-area {
            padding: 30px 24px;
        }
    }
</style>

<div class="login-page">
    <div class="login-panel">

        <section class="login-brand" aria-label="Acerca de Inventario TI">
            <img
                src="{{ asset('imagen/logo.png') }}"
                alt="Inventario TI - Sistema de Gestión QR"
                class="login-logo"
            >

            <p class="login-description">
                Centraliza la información de tus equipos de cómputo
                y lleva el control de su ubicación, responsables
                y mantenimientos en un solo lugar.
            </p>

            <div class="login-features">
                <div class="login-feature">
                    Identificación de equipos mediante códigos QR
                </div>

                <div class="login-feature">
                    Registro y seguimiento de mantenimientos
                </div>

                <div class="login-feature">
                    Consulta de inventario y alertas de obsolescencia
                </div>
            </div>
        </section>

        <section class="login-form-area" aria-labelledby="login-heading">
            <h1 id="login-heading" class="login-heading">
                Bienvenido
            </h1>

            <p class="login-subtitle">
                Ingresa tus credenciales para acceder a Inventario TI.
            </p>

            <form method="POST" action="{{ route('login.entrar') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label" for="email">
                        Correo electrónico
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="form-control @error('email') is-invalid @enderror"
                        placeholder="correo@empresa.com"
                        autocomplete="username"
                        required
                        autofocus
                    >

                    @error('email')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="password">
                        Contraseña
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="Ingresa tu contraseña"
                        autocomplete="current-password"
                        required
                    >

                    @error('password')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-check mb-4">
                    <input
                        class="form-check-input"
                        type="checkbox"
                        id="recordar"
                        name="recordar"
                        value="1"
                        {{ old('recordar') ? 'checked' : '' }}
                    >

                    <label class="form-check-label" for="recordar">
                        Mantener la sesión iniciada
                    </label>
                </div>

                <button class="btn login-submit w-100" type="submit">
                    Iniciar sesión
                </button>
            </form>

            <p class="login-footer">
                Inventario TI · Sistema de Gestión QR
            </p>
        </section>

    </div>
</div>
@endsection