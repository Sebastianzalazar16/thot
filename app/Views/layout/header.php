<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>sistema de gestion bibliografica</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand" href="<?= site_url('libros') ?>">Biblioteca</a>

        <div class="d-flex align-items-center gap-3">

            <div class="text-white">
                <span><?= esc(session()->get('nombre')) ?></span>
                <!-- muestra el rol del usuario -->
                <small class="d-block text-secundary"><?= esc(ucfirst(session()->get('roll'))) ?></small>
            </div>
            <!-- boton de historial -->
            <a href="<?= site_url('historial') ?>" class="btn btn-outline-light">Historial</a>
            <!-- boton de cerrar sesion -->
            <a href="<?= site_url('logout') ?>" class="btn btn-danger">Cerrar sesión</a>
         
        </div>
    </div>
</nav>

<div class="container mt-4">
    
