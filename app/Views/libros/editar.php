<?= $this->include('layout/header') ?>

<h2 class="mb-4">Editar Libro</h2>

<form action="<?= site_url('libros/actualizar/' . $libro['id'])?>" method="post"><?=  csrf_field() ?>

    <div class="mb-3">
        <label class="form-label">Título</label>
        <input type="text" name="titulo" class="form-control" value="<?= $libro['titulo']; ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Autor</label>
        <input type="text" name="autor" class="form-control" value="<?= $libro['autor']; ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Editorial</label>
        <input type="text" name="editorial" class="form-control" value="<?= $libro['editorial']; ?>">
    </div>

    <div class="mb-3">
        <label class="form-label">Año</label>
        <input type="number" name="anio" class="form-control" value="<?= $libro['anio']; ?>">
    </div>

    <div class="mb-3">
        <label class="form-label">ISBN</label>
        <input type="text" name="isbn" class="form-control" value="<?= $libro['isbn']; ?>">
    </div>

    <button type="submit" class="btn btn-primary">Actualizar</button>

    <a href="<?= site_url("libros") ?>" class="btn btn-secondary">Cancelar</a>

</form>

<?= $this->include('layout/footer') ?>