<?= $this->include('layout/header') ?>

<h2 class="mb-2">Panel Principal</h2>

<p class="text-muted mb-4">Resumen general del sistema</p>
<!-- Contenedor de tarjetas -->
<div class="row g-4 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="card boder-0 shadow-sm h-100">
            <div class="card-body">
                <h5 class="text-muted"> Total de libros</h5>
                <h2><?= esc($total_libros) ?></h2>
            </div>
        </div>
    </div>

<div class="col-md-6 col-xl-3">
    <div class="card boder-0 shadow-sm h-100">
        <div class="card-body">
            <h5 class="text-muted">Libros activos</h5>
            <h2><?=  esc($libros_activos) ?></h2>
        </div>
    </div>
</div>

<div class="col-md-6 col-xl-3">
    <div class="card boder-0 shadow-sm h-100">
        <div class="card-body">
            <h5 class="text-muted">Libros eliminados</h5>
            <h2><?=  esc($libros_eliminados) ?></h2>
        </div>
    </div>
</div>

<div class="col-md-6 col-xl-3">
    <div class="card boder-0 shadow-sm h-100">
        <div class="card-body">
            <h5 class="text-muted">Cambios registrados</h5>
            <h2><?=  esc($total_cambios) ?></h2>
        </div>
    </div>
</div>

<!-- tabla de ultimos movimientos -->
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <h5 class="mb-3">Últimos movimientos</h5>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Libros</th>
                        <th>Usuario</th>
                        <th>Accion</th>
                        <th>Fecha y hora</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($ultimos_movimientos)) : ?>
                        <?php foreach ($ultimos_movimientos as $movimiento) : ?>
                            <tr>
                                <td><?= esc($movimiento['libro_id']) ?></td>
                                <td><?= esc($movimiento['usuario_id']) ?></td>
                                <td><?= esc($movimiento['accion']) ?></td>
                                <td><?= esc($movimiento['fecha_hora']) ?></td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else : ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted">No hay movimientos recientes.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->include('layout/footer') ?>
