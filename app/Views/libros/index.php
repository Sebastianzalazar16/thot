<?= $this->include('layout/header') ?>

<h2 class="mb-4">Biblioteca</h2>

<a href="/libros/crear" class="btn btn-success mb-3">Agregar libro</a>

<table class="table table-bordered table-hover">

    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Título</th>
            <th>Autor</th>
            <th>Editorial</th>
            <th>Año</th>
            <th>ISBN</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>

    <?php foreach($libros as $libro): ?>

        <tr>

            <td><?= $libro['id']; ?></td>
            <td><?= $libro['titulo']; ?></td>
            <td><?= $libro['autor']; ?></td>
            <td><?= $libro['editorial']; ?></td>
            <td><?= $libro['anio']; ?></td>
            <td><?= $libro['isbn']; ?></td>

            <td>

                <?php if($libro['integro']) : ?>

                    <span class="badge bg-success">Íntegro</span>

                <?php else : ?>

                    <span class="badge bg-danger">Alterado</span>

                <?php endif; ?>

            </td>

            <td>

                <a href="/libros/editar/<?= $libro['id']; ?>" class="btn btn-warning btn-sm">Editar</a>

                <a href="/libros/eliminar/<?= $libro['id']; ?>" class="btn btn-danger btn-sm"onclick="return confirm('¿Está seguro que desea eliminar este libro?')">Eliminar</a>

            </td>

        </tr>

    <?php endforeach; ?>

    </tbody>

</table>

<?= $this->include('layout/footer') ?>