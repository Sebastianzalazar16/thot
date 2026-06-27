<?= $this->include('layout/header') ?>

<div class="container mt-4">

<h2>Historial de Cambios</h2>

<table class="table table-bordered">

    <thead class="table-dark">

        <tr>

            <th>Usuario</th>
            <th>Módulo</th>
            <th>Registro</th>
            <th>Acción</th>
            <th>Fecha</th>

        </tr>

    </thead>

<tbody>

<?php foreach($historial as $h): ?>

        <tr>

            <td><?= $h['usuario_id'] ?></td>
            <td><?= $h['modulo'] ?></td>
            <td><?= $h['registro_id'] ?></td>
            <td><?= $h['accion'] ?></td>
            <td><?= $h['fecha_hora'] ?></td>

        </tr>

<?php endforeach; ?>

</tbody>

    </table>

</div>

<?= $this->include('layout/footer') ?>