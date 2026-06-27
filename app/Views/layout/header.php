<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Biblioteca</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

        <span class="text-white me-3">
            <?= session()->get('nombre'); ?>
        </span>

    <div class="container">

        <a class="navbar-brand" href="/libros">Biblioteca</a>

        <a href="/historial" class="btn btn-secondary">Historial</a>

        <a href="/logout" class="btn btn-danger">Cerrar sesión</a>

    </div>

</nav>

<div class="container mt-4">