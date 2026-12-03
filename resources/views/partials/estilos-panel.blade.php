<style>
    .panel-ti {
        --panel-oscuro: #17496b;
        --panel-azul: #256d9a;
        --panel-borde: #dce8f2;
    }

    .panel-ti .panel-encabezado {
        padding: 28px;
        margin-bottom: 24px;
        border: 1px solid var(--panel-borde);
        border-radius: 20px;
        background:
            radial-gradient(circle at top right, #d6eaf8, transparent 60%),
            linear-gradient(135deg, #f4f8fc, #e8f1f8);
    }

    .panel-ti .panel-encabezado h1 {
        margin-bottom: 8px;
        color: var(--panel-oscuro);
        font-weight: 700;
        letter-spacing: -0.5px;
    }

    .panel-ti .panel-encabezado p {
        margin-bottom: 0;
        color: #526f83;
        line-height: 1.7;
    }

    .panel-ti .panel-card {
        border: 1px solid var(--panel-borde);
        border-radius: 18px;
        overflow: hidden;
        background: #ffffff;
        box-shadow: 0 7px 24px rgba(23, 73, 107, 0.06);
    }

    .panel-ti .panel-card-titulo {
        margin-bottom: 4px;
        color: var(--panel-oscuro);
        font-weight: 600;
    }

    .panel-ti .panel-btn {
        padding: 10px 17px;
        border: 1px solid var(--panel-azul);
        border-radius: 10px;
        background: var(--panel-azul);
        color: #ffffff;
        font-weight: 600;
        white-space: nowrap;
    }

    .panel-ti .panel-btn:hover {
        border-color: #17496b;
        background: #17496b;
        color: #ffffff;
    }

    .panel-ti .panel-btn-secundario {
        padding: 10px 15px;
        border: 1px solid #b8cede;
        border-radius: 10px;
        background: #ffffff;
        color: #256d9a;
        white-space: nowrap;
    }

    .panel-ti .panel-btn-secundario:hover {
        border-color: #347eac;
        background: #eef5fa;
        color: #17496b;
    }

    .panel-ti .panel-filtros {
        padding: 22px;
    }

    .panel-ti .form-label {
        color: #526f83;
        font-size: 0.85rem;
        font-weight: 500;
    }

    .panel-ti .form-control,
    .panel-ti .form-select {
        min-height: 44px;
        border-color: #d6e3ed;
        border-radius: 10px;
        color: #435d70;
    }

    .panel-ti .form-control:focus,
    .panel-ti .form-select:focus {
        border-color: #83b7d8;
        box-shadow: 0 0 0 0.2rem rgba(52, 126, 172, 0.12);
    }

    .panel-ti .panel-tabla thead th {
        padding: 15px 16px;
        border-bottom: 1px solid var(--panel-borde);
        background: #eef5fa;
        color: var(--panel-oscuro);
        font-size: 0.85rem;
        font-weight: 600;
        white-space: nowrap;
    }

    .panel-ti .panel-tabla tbody td {
        padding: 15px 16px;
        border-color: #edf2f7;
        color: #435d70;
    }

    .panel-ti .panel-tabla tbody tr:last-child td {
        border-bottom: 0;
    }

    .panel-ti .panel-enlace {
        color: #256d9a;
        font-weight: 500;
        text-decoration: none;
    }

    .panel-ti .panel-enlace:hover {
        color: #17496b;
        text-decoration: underline;
    }

    .panel-ti .panel-cantidad {
        display: inline-block;
        min-width: 34px;
        padding: 5px 10px;
        border-radius: 9px;
        background: #eaf3fa;
        color: #17496b;
        font-weight: 600;
        text-align: center;
    }

    .panel-ti .panel-etiqueta {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        white-space: nowrap;
    }

    .panel-ti .panel-azul {
        background: #e5f0f8;
        color: #1d628f;
    }

    .panel-ti .panel-verde {
        background: #e7f4ed;
        color: #226b48;
    }

    .panel-ti .panel-amarillo {
        background: #fff3d9;
        color: #805b0d;
    }

    .panel-ti .panel-rojo {
        background: #fbeaec;
        color: #a82e43;
    }

    .panel-ti .panel-gris {
        background: #edf0f3;
        color: #5d7282;
    }

    .panel-ti .panel-accion {
        padding: 5px 11px;
        border: 1px solid #b8cede;
        border-radius: 8px;
        color: #256d9a;
        background: #ffffff;
        font-size: 0.8rem;
    }

    .panel-ti .panel-accion:hover {
        border-color: #347eac;
        background: #eef5fa;
        color: #17496b;
    }

    .panel-ti .panel-indicador {
        border-left: 5px solid #17496b;
        background: linear-gradient(135deg, #ffffff, #f3f8fc);
    }

    .panel-ti .panel-indicador-activos {
        border-left-color: #347eac;
    }

    .panel-ti .panel-indicador-mantenimiento {
        border-left-color: #83b7d8;
    }

    .panel-ti .panel-indicador-alertas {
        border-left-color: #c65a6c;
        background: linear-gradient(135deg, #ffffff, #fff7f8);
    }

    .panel-ti .panel-numero {
        margin-top: 10px;
        color: #17496b;
        font-size: 2.3rem;
        font-weight: 700;
        line-height: 1.2;
    }

    .panel-ti .panel-numero-alerta {
        color: #ad354a;
    }

    .panel-ti .panel-tarjeta-enlace {
        display: block;
        height: 100%;
        border-radius: 18px;
        color: inherit;
        text-decoration: none;
    }

    .panel-ti .panel-tarjeta-enlace:hover .panel-card,
    .panel-ti .panel-tarjeta-enlace:focus-visible .panel-card {
        border-color: #c65a6c;
        box-shadow: 0 8px 25px rgba(173, 53, 74, 0.12);
    }

    .panel-ti .panel-nota {
        padding: 12px 16px;
        margin-top: 18px;
        border: 1px solid #dce8f2;
        border-radius: 12px;
        background: #eef5fa;
        color: #526f83;
        font-size: 0.85rem;
    }

    .panel-ti .page-link {
        color: #256d9a;
    }

    .panel-ti .page-item.active .page-link {
        border-color: #256d9a;
        background: #256d9a;
        color: #ffffff;
    }

    @media (max-width: 575px) {
        .panel-ti .panel-encabezado,
        .panel-ti .panel-filtros {
            padding: 20px;
        }

        .panel-ti .panel-numero {
            font-size: 2rem;
        }
    }

    @media print {
        .panel-ti .panel-card {
            box-shadow: none;
        }

        .panel-ti .panel-encabezado {
            background: #ffffff;
        }
    }
</style>