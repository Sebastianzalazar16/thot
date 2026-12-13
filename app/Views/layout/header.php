
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>THOT - Gestión Bibliográfica</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #F5F0E6;
            color: #45372D;
        }

        .app-shell {
            display: flex;
            min-height: 100vh;
        }

        /* Menú lateral principal */
        .sidebar {
            width: 250px;
            min-width: 250px;
            background-color: #633320;
            color: #F5F0E6;
            padding: 25px 15px;
        }

        .sidebar h3 {
            color: #E8DCC5;
            text-align: center;
            margin-bottom: 35px;
            letter-spacing: 2px;
        }

        .sidebar a {
            display: block;
            color: #E8DCC5;
            text-decoration: none;
            padding: 12px 15px;
            margin-bottom: 8px;
            border-radius: 6px;
            transition: 0.2s;
        }

        .sidebar a:hover {
            background-color: #76543B;
            color: white;
        }

        /* Área de contenido */
        .main-content {
            flex: 1;
            min-width: 0;
        }

        .topbar {
            background-color: #FFFFFF;
            padding: 18px 30px;
            border-bottom: 1px solid #D8C8B0;
            display: flex;
            justify-content: flex-end;
            align-items: center;
        }

        .content-area {
            padding: 30px;
        }

        .btn-thot {
            background-color: #76543B;
            color: white;
            border: none;
        }

        .btn-thot:hover {
            background-color: #4B3025;
            color: white;
        }

        @media (max-width: 768px) {
            .app-shell {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                min-width: 100%;
            }

            .content-area {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<div class="app-shell">

    <!-- Menú de navegación lateral -->
    <aside class="sidebar">

        <h3>THOT</h3>

        <a href="<?= site_url('dashboard') ?>">⌂ Inicio</a>
        <a href="<?= site_url('libros') ?>">▤ Libros</a>
        <a href="<?= site_url('historial') ?>">◷ Historial</a>

        <!-- Estas secciones se habilitarán cuando creemos sus módulos -->
        <a href="#" class="text-secondary">♙ Usuarios</a>
        <a href="#" class="text-secondary">▣ Eliminados</a>

    </aside>

    <main class="main-content">

        <!-- Encabezado con información de la sesión -->
        <header class="topbar">

            <div class="text-end me-3">
                <strong><?= esc(session()->get('nombre')) ?></strong>
                <small class="d-block text-muted">
                    <?= esc(ucfirst(session()->get('rol') ?? '')) ?>
                </small>
            </div>

            <a href="<?= site_url('logout') ?>" class="btn btn-sm btn-thot">
                Cerrar sesión
            </a>

        </header>

        <div class="content-area">
