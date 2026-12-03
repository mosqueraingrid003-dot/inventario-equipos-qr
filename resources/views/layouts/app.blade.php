<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <title>@yield('titulo', 'Inventario TI') · Inventario TI</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>
        body {
            background: #f5f7fb;
            color: #344e62;
        }

        .app-navbar {
            padding: 12px 0;
            background: linear-gradient(115deg, #17496b, #256d9a);
            box-shadow: 0 4px 18px rgba(23, 73, 107, 0.15);
        }

        .app-navbar .navbar-brand {
            margin-right: 24px;
            color: #ffffff;
            font-size: 1.25rem;
            font-weight: 700;
            letter-spacing: -0.4px;
        }

        .app-navbar .navbar-nav {
            gap: 4px;
        }

        .app-navbar .nav-link {
            padding: 10px 12px;
            border-radius: 10px;
            color: #deedf7;
            font-size: 0.92rem;
            transition:
                background-color 0.15s ease,
                color 0.15s ease;
        }

        .app-navbar .nav-link:hover,
        .app-navbar .nav-link:focus-visible {
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
        }

        .app-navbar .nav-link.active,
        .app-navbar .nav-link.active:hover {
            background: #ffffff;
            color: #17496b;
            font-weight: 600;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
        }

        .app-navbar .dropdown-menu {
            padding: 7px;
            margin-top: 10px;
            border: 1px solid #dce8f2;
            border-radius: 13px;
            box-shadow: 0 10px 28px rgba(23, 73, 107, 0.14);
        }

        .app-navbar .dropdown-item {
            padding: 10px 13px;
            border-radius: 8px;
            color: #435d70;
            font-size: 0.92rem;
        }

        .app-navbar .dropdown-item:hover,
        .app-navbar .dropdown-item:focus {
            background: #eef5fa;
            color: #17496b;
        }

        .app-navbar .dropdown-item.active,
        .app-navbar .dropdown-item.active:hover {
            background: #e2eff8;
            color: #17496b;
            font-weight: 600;
            box-shadow: inset 3px 0 0 #347eac;
        }

        .app-navbar .navbar-toggler {
            border-color: rgba(255, 255, 255, 0.4);
        }

        .app-usuario {
            padding-left: 14px;
            margin-left: 12px;
            border-left: 1px solid rgba(255, 255, 255, 0.25);
        }

        .app-usuario-nombre {
            color: #ffffff;
            font-size: 0.85rem;
        }

        .app-usuario-rol {
            display: inline-block;
            padding: 3px 8px;
            margin-top: 3px;
            border-radius: 20px;
            background: #e7f2fa;
            color: #17496b;
            font-size: 0.7rem;
            font-weight: 600;
        }

        .app-salir {
            padding: 7px 12px;
            border-radius: 9px;
            font-size: 0.85rem;
        }

        .app-ubicacion {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            padding: 0;
            margin-bottom: 20px;
            list-style: none;
            color: #637c90;
            font-size: 0.85rem;
        }

        .app-ubicacion li + li::before {
            content: "/";
            padding-right: 8px;
            color: #9aafbf;
        }

        .app-ubicacion a {
            color: #347eac;
            text-decoration: none;
        }

        .app-ubicacion a:hover {
            text-decoration: underline;
        }

        .app-ubicacion [aria-current="page"] {
            color: #17496b;
            font-weight: 600;
        }

        .tarjeta-dato {
            border-left: 4px solid #347eac;
        }

        @media (max-width: 1199.98px) {
            .app-navbar .navbar-collapse {
                padding-top: 14px;
            }

            .app-navbar .navbar-nav {
                gap: 5px;
            }

            .app-navbar .dropdown-menu {
                margin-top: 5px;
                box-shadow: none;
            }

            .app-usuario {
                justify-content: space-between;
                padding: 15px 0 0;
                margin: 15px 0 0;
                border-left: 0;
                border-top: 1px solid rgba(255, 255, 255, 0.25);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .app-navbar .nav-link {
                transition: none;
            }
        }

        @media print {
            .no-imprimir {
                display: none !important;
            }

            body {
                background: #ffffff;
            }
        }
    </style>

    @stack('styles')
</head>

<body>
@auth
    @php
        $menuPrincipal = [
            [
                'texto' => 'Inicio',
                'ruta' => 'dashboard',
                'patron' => 'dashboard',
            ],
            [
                'texto' => 'Equipos',
                'ruta' => 'equipos.index',
                'patron' => 'equipos.*',
            ],
            [
                'texto' => 'Mantenimientos',
                'ruta' => 'mantenimientos.index',
                'patron' => 'mantenimientos.*',
            ],
            [
                'texto' => 'Alertas',
                'ruta' => 'alertas.index',
                'patron' => 'alertas.*',
            ],
            [
                'texto' => 'Reportes',
                'ruta' => 'reportes.index',
                'patron' => 'reportes.*',
            ],
        ];

        $menuCatalogos = [
            [
                'texto' => 'Tipos de equipo',
                'ruta' => 'tipos.index',
                'patron' => 'tipos.*',
            ],
            [
                'texto' => 'Ubicaciones',
                'ruta' => 'ubicaciones.index',
                'patron' => 'ubicaciones.*',
            ],
        ];

        if (auth()->user()->puedeEscribir()) {
            $menuCatalogos[] = [
                'texto' => 'Responsables',
                'ruta' => 'responsables.index',
                'patron' => 'responsables.*',
            ];
        }

        $menuAdministracion = [
            [
                'texto' => 'Usuarios',
                'ruta' => 'usuarios.index',
                'patron' => 'usuarios.*',
            ],
            [
                'texto' => 'Parámetros de obsolescencia',
                'ruta' => 'parametros.index',
                'patron' => 'parametros.*',
            ],
        ];

        $catalogoActivo = request()->routeIs(
            'tipos.*',
            'ubicaciones.*',
            'responsables.*'
        );

        $administracionActiva = request()->routeIs(
            'usuarios.*',
            'parametros.*'
        );

        $grupoActual = $catalogoActivo
            ? 'Catálogos'
            : ($administracionActiva ? 'Administración' : null);
    @endphp

    <nav
        class="navbar navbar-expand-xl navbar-dark app-navbar no-imprimir"
        aria-label="Navegación principal"
    >
        <div class="container">
            <a
                class="navbar-brand"
                href="{{ route('dashboard') }}"
            >
                Inventario TI
            </a>

            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#menu"
                aria-controls="menu"
                aria-expanded="false"
                aria-label="Abrir o cerrar el menú"
            >
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav me-auto">
                    @foreach($menuPrincipal as $opcion)
                        <li class="nav-item">
                            <a
                                class="nav-link {{ request()->routeIs($opcion['patron']) ? 'active' : '' }}"
                                href="{{ route($opcion['ruta']) }}"
                                @if(request()->routeIs($opcion['patron']))
                                    aria-current="{{ request()->routeIs($opcion['ruta']) ? 'page' : 'location' }}"
                                @endif
                            >
                                {{ $opcion['texto'] }}
                            </a>
                        </li>
                    @endforeach

                    <li class="nav-item dropdown">
                        <button
                            id="menu-catalogos"
                            class="nav-link dropdown-toggle {{ $catalogoActivo ? 'active' : '' }}"
                            type="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                        >
                            Catálogos
                        </button>

                        <ul
                            class="dropdown-menu"
                            aria-labelledby="menu-catalogos"
                        >
                            @foreach($menuCatalogos as $opcion)
                                <li>
                                    <a
                                        class="dropdown-item {{ request()->routeIs($opcion['patron']) ? 'active' : '' }}"
                                        href="{{ route($opcion['ruta']) }}"
                                        @if(request()->routeIs($opcion['patron']))
                                            aria-current="{{ request()->routeIs($opcion['ruta']) ? 'page' : 'location' }}"
                                        @endif
                                    >
                                        {{ $opcion['texto'] }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </li>

                    @if(auth()->user()->esAdmin())
                        <li class="nav-item dropdown">
                            <button
                                id="menu-administracion"
                                class="nav-link dropdown-toggle {{ $administracionActiva ? 'active' : '' }}"
                                type="button"
                                data-bs-toggle="dropdown"
                                aria-expanded="false"
                            >
                                Administración
                            </button>

                            <ul
                                class="dropdown-menu"
                                aria-labelledby="menu-administracion"
                            >
                                @foreach($menuAdministracion as $opcion)
                                    <li>
                                        <a
                                            class="dropdown-item {{ request()->routeIs($opcion['patron']) ? 'active' : '' }}"
                                            href="{{ route($opcion['ruta']) }}"
                                            @if(request()->routeIs($opcion['patron']))
                                                aria-current="{{ request()->routeIs($opcion['ruta']) ? 'page' : 'location' }}"
                                            @endif
                                        >
                                            {{ $opcion['texto'] }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </li>
                    @endif
                </ul>
                <div class="d-flex align-items-center gap-3 app-usuario">
                    <div>
                        <div class="app-usuario-nombre">
                            {{ auth()->user()->name }}
                        </div>

                        <span class="app-usuario-rol">
                            {{ auth()->user()->role->nombre ?? 'Sin rol' }}
                        </span>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button
                            class="btn btn-outline-light app-salir"
                            type="submit"
                        >
                            Salir
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>
@endauth

<main class="container py-4">
    @auth
        <nav aria-label="Ubicación actual" class="no-imprimir">
            <ol class="app-ubicacion">
                @if(request()->routeIs('dashboard'))
                    <li aria-current="page">Inicio</li>
                @else
                    <li>
                        <a href="{{ route('dashboard') }}">
                            Inicio
                        </a>
                    </li>

                    @if($grupoActual)
                        <li>{{ $grupoActual }}</li>
                    @endif

                    <li aria-current="page">
                        @yield('titulo', 'Inventario TI')
                    </li>
                @endif
            </ol>
        </nav>
    @endauth

    @if(session('exito'))
        <div
            class="alert alert-success alert-dismissible fade show no-imprimir"
            role="alert"
        >
            {{ session('exito') }}

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Cerrar mensaje"
            ></button>
        </div>
    @endif

    @if(session('error'))
        <div
            class="alert alert-danger alert-dismissible fade show no-imprimir"
            role="alert"
        >
            {{ session('error') }}

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Cerrar mensaje"
            ></button>
        </div>
    @endif

    @if($errors->any() && ! request()->routeIs('login'))
        <div class="alert alert-danger no-imprimir" role="alert">
            <p class="mb-2">Revisa los datos:</p>

            <ul class="mb-0">
                @foreach($errors->all() as $mensaje)
                    <li>{{ $mensaje }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('contenido')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')
</body>
</html>