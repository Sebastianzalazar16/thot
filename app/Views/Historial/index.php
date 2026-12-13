<?= $this->include('layout/header') ?>


<h2 class="mb-4">Historial de Cambios</h2>

<div class="table-responsive">
    <table class="table table-striped table-bordered">

    <thead class="table-dark">
 
        <thead class="table-dark">
            <tr>
                <th>Usuario ID</th>
                <th>libro ID</th>
                <th>Acción</th>
                <th>Fecha y hora</th>
            </tr>
        </thead>
   
        <tbody>
            <?php foreach ($historial as $h): ?>
                <tr>
                    <td><?= $h['usuario_id'] ?></td>
                    <td><?= $h['libro_id'] ?></td>
                    <td><?= $h['accion'] ?></td>
                    <td><?= $h['fecha_hora'] ?></td>
                </tr>

            <?php endforeach; ?>
            <?php if (empty($historial)): ?>
                <tr>
                    <td colspan="4" class="text-center">No hay registros en el historial.</td>
                </tr>
            <?php endif; ?>
        </tbody>

    </table>

</div>

<?= $this->include('layout/footer') ?>