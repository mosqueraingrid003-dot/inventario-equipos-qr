<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">

    <title>Reporte de inventario</title>

    <style>
        @page {
            margin: 30px 25px 45px;
        }

        body {
            font-family: "DejaVu Sans", sans-serif;
            font-size: 8px;
            color: #344e62;
        }

        .encabezado {
            padding: 18px 20px;
            margin-bottom: 16px;
            border-left: 5px solid #347eac;
            background-color: #eef5fa;
        }

        h1 {
            margin: 0 0 6px;
            color: #17496b;
            font-size: 22px;
        }

        .subtitulo {
            margin: 0;
            color: #526f83;
            font-size: 10px;
        }

        .fecha {
            margin-top: 10px;
            color: #526f83;
            font-size: 8px;
        }

        .resumen {
            padding: 12px 14px;
            margin-bottom: 18px;
            border: 1px solid #dce8f2;
            background-color: #f8fbfd;
            line-height: 1.8;
        }

        .resumen strong {
            color: #17496b;
        }

        .total {
            margin-bottom: 5px;
            color: #17496b;
            font-size: 11px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        thead {
            display: table-header-group;
        }

        th {
            padding: 10px 5px;
            border: 1px solid #17496b;
            background-color: #17496b;
            color: #ffffff;
            font-size: 7.5px;
            text-align: left;
        }

        td {
            padding: 9px 5px;
            border: 1px solid #dce6ee;
            vertical-align: top;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        tbody tr:nth-child(even) {
            background-color: #f0f6fa;
        }

        tbody tr {
            page-break-inside: avoid;
        }

        .codigo {
            color: #17496b;
            font-weight: bold;
        }

        .secundario {
            margin-top: 4px;
            color: #647b8c;
            font-size: 7px;
        }

        .vacio {
            padding: 25px;
            color: #647b8c;
            text-align: center;
        }

        .pie {
            position: fixed;
            bottom: -25px;
            left: 0;
            right: 0;
            padding-top: 7px;
            border-top: 1px solid #dce6ee;
            color: #647b8c;
            font-size: 7px;
            text-align: right;
        }

        .pagina:after {
            content: counter(page);
        }
    </style>
</head>

<body>
    <div class="encabezado">
        <h1>Reporte de inventario</h1>

        <p class="subtitulo">
            Inventario de equipos de tecnología
        </p>

        <div class="fecha">
            Fecha de generación:
            {{ $fechaGeneracion->format('d/m/Y H:i') }}
        </div>
    </div>

    <div class="resumen">
        <div class="total">
            <strong>Total de equipos:</strong> {{ $total }}
        </div>

        <div>
            <strong>Sede:</strong>
            {{ ($filtros['sede'] ?? '') !== '' ? $filtros['sede'] : 'Todas las sedes' }}
        </div>

        <div>
            <strong>Estado:</strong>
            {{ ($filtros['estado'] ?? '') !== '' ? $filtros['estado'] : 'Todos los estados' }}
        </div>

        <div>
            <strong>Tipo de equipo:</strong>
            {{ $nombreTipo }}
        </div>
    </div>

    <div class="pie">
        Sistema de inventario · Página <span class="pagina"></span>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 10%;">Código</th>
                <th style="width: 12%;">Serie</th>
                <th style="width: 17%;">Marca / Modelo</th>
                <th style="width: 10%;">Tipo</th>
                <th style="width: 16%;">Sede / Ubicación</th>
                <th style="width: 15%;">Responsable</th>
                <th style="width: 10%;">Adquisición</th>
                <th style="width: 10%;">Estado</th>
            </tr>
        </thead>

        <tbody>
            @forelse($equipos as $equipo)
                <tr>
                    <td class="codigo">
                        {{ $equipo->codigo_inventario }}
                    </td>

                    <td>
                        {{ $equipo->numero_serie ?: 'Sin registrar' }}
                    </td>

                    <td>
                        <div>
                            {{ $equipo->marca ?: 'Sin marca' }}
                        </div>

                        <div class="secundario">
                            {{ $equipo->modelo ?: 'Sin modelo' }}
                        </div>
                    </td>

                    <td>
                        {{ optional($equipo->tipo)->nombre ?? 'Sin tipo' }}
                    </td>

                    <td>
                        <div>
                            {{ optional($equipo->ubicacion)->sede ?? 'Sin sede' }}
                        </div>

                        <div class="secundario">
                            {{ optional($equipo->ubicacion)->nombre ?? 'Sin ubicación' }}
                        </div>
                    </td>

                    <td>
                        {{ optional($equipo->responsable)->nombre_completo ?? 'Sin asignar' }}
                    </td>

                    <td>
                        {{ optional($equipo->fecha_adquisicion)->format('d/m/Y') ?? 'Sin registrar' }}
                    </td>

                    <td>
                        {{ $equipo->estado }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="vacio">
                        No se encontraron equipos con los filtros seleccionados.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>