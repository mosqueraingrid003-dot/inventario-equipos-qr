<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">

    <title>Ficha del equipo {{ $equipo->codigo_inventario }}</title>

    <style>
        @page {
            margin: 32px;
        }

        body {
            font-family: "DejaVu Sans", sans-serif;
            font-size: 10px;
            color: #243746;
            line-height: 1.45;
        }

        .cabecera {
            border-bottom: 3px solid #21658c;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }

        .sistema {
            font-size: 12px;
            color: #21658c;
            margin: 0 0 5px;
        }

        h1 {
            font-size: 19px;
            color: #174d6b;
            margin: 0 0 5px;
        }

        .subtitulo {
            margin: 0;
            color: #586b79;
        }

        h2 {
            font-size: 12px;
            color: #174d6b;
            background-color: #edf5fa;
            padding: 8px;
            margin: 20px 0 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        th,
        td {
            border: 1px solid #d8e2e9;
            padding: 7px;
            vertical-align: top;
            overflow-wrap: break-word;
            word-wrap: break-word;
        }

        .datos th {
            width: 29%;
            text-align: left;
            background-color: #f5f8fb;
        }

        .historial {
            font-size: 8px;
        }

        .historial th {
            background-color: #21658c;
            color: #ffffff;
            text-align: left;
        }

        thead {
            display: table-header-group;
        }

        .texto {
            white-space: pre-wrap;
            word-wrap: break-word;
        }

        .alerta {
            padding: 10px;
            background-color: #fff1f1;
            border: 1px solid #e8b4b4;
            margin-bottom: 15px;
        }

        .alerta ul {
            margin-bottom: 0;
            padding-left: 18px;
        }

        .sin-datos {
            color: #647583;
        }

        .pie {
            margin-top: 20px;
            padding-top: 8px;
            border-top: 1px solid #d8e2e9;
            font-size: 8px;
            color: #647583;
        }
    </style>
</head>
<body>
    <div class="cabecera">
        <p class="sistema">Inventario TI · Ficha individual</p>

        <h1>{{ $equipo->codigo_inventario }}</h1>

        <p class="subtitulo">
            {{ $equipo->marca }} {{ $equipo->modelo }}
        </p>
    </div>

    @if($alerta['obsoleto'])
        <div class="alerta">
            <strong>Alerta de obsolescencia</strong>

            <ul>
                @foreach($alerta['motivos'] as $motivo)
                    <li>{{ $motivo }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <h2>Datos del equipo</h2>

    <table class="datos">
        <tbody>
            <tr>
                <th>Código de inventario</th>
                <td>{{ $equipo->codigo_inventario }}</td>
            </tr>

            <tr>
                <th>Número de serie</th>
                <td>{{ $equipo->numero_serie }}</td>
            </tr>

            <tr>
                <th>Marca y modelo</th>
                <td>{{ $equipo->marca }} {{ $equipo->modelo }}</td>
            </tr>

            <tr>
                <th>Tipo de equipo</th>
                <td>{{ $equipo->tipo?->nombre ?? 'Sin tipo' }}</td>
            </tr>

            <tr>
                <th>Propiedad</th>
                <td>{{ $equipo->propiedad ?: 'Sin registrar' }}</td>
            </tr>

            <tr>
                <th>Estado</th>
                <td>{{ $equipo->estado }}</td>
            </tr>

            <tr>
                <th>Ubicación</th>
                <td>
                    @if($equipo->ubicacion)
                        {{ $equipo->ubicacion->sede }}
                        — {{ $equipo->ubicacion->nombre }}
                    @else
                        Sin ubicación
                    @endif
                </td>
            </tr>

            <tr>
                <th>Responsable del equipo</th>
                <td>
                    {{ $equipo->responsable?->nombre_completo ?? 'Sin asignar' }}
                </td>
            </tr>

            <tr>
                <th>Fecha de adquisición</th>
                <td>
                    {{ $equipo->fecha_adquisicion?->format('d/m/Y') ?? 'Sin registrar' }}
                </td>
            </tr>

            <tr>
                <th>Antigüedad</th>
                <td>{{ $alerta['antiguedad'] }} años</td>
            </tr>

            <tr>
                <th>Fallas recientes</th>
                <td>{{ $alerta['fallas'] }}</td>
            </tr>

            <tr>
                <th>Especificaciones</th>
                <td>
                    <div class="texto">{{ $equipo->especificaciones ?: 'Sin registrar' }}</div>
                </td>
            </tr>

            <tr>
                <th>Observaciones</th>
                <td>
                    <div class="texto">{{ $equipo->observaciones ?: 'Sin observaciones' }}</div>
                </td>
            </tr>
        </tbody>
    </table>

    <h2>
        Historial de mantenimientos ({{ $mantenimientos->count() }})
    </h2>

    @if($mantenimientos->isEmpty())
        <p class="sin-datos">
            Este equipo no tiene mantenimientos registrados.
        </p>
    @else
        <table class="historial">
            <thead>
                <tr>
                    <th style="width: 12%;">Fecha</th>
                    <th style="width: 12%;">Tipo / Falla</th>
                    <th style="width: 27%;">Descripción</th>
                    <th style="width: 13%;">Costo COP</th>
                    <th style="width: 18%;">Responsable del trabajo</th>
                    <th style="width: 18%;">Registrado por</th>
                </tr>
            </thead>

            <tbody>
                @foreach($mantenimientos as $m)
                    <tr>
                        <td>{{ $m->fecha?->format('d/m/Y') }}</td>

                        <td>
                            {{ $m->tipo }}
                            <br>
                            Falla: {{ $m->es_falla ? 'Sí' : 'No' }}
                        </td>

                        <td>
                            <div class="texto">{{ $m->descripcion }}</div>
                        </td>

                        <td>
                            ${{ number_format($m->costo, 2, ',', '.') }}
                        </td>

                        <td>
                            {{ $m->responsable_mantenimiento ?: 'No registrado' }}
                        </td>

                        <td>
                            {{ $m->tecnico?->name ?? 'Usuario no disponible' }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="pie">
        Documento generado desde Inventario TI el
        {{ $fechaGeneracion->format('d/m/Y H:i') }}.
        La información corresponde al estado del inventario al generar el documento.
    </div>
</body>
</html>