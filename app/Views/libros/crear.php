<?= $this->include('layout/header') ?>

<h2 class="mb-4">Agregar Libro</h2>

<form action="/libros/guardar" method="post">

    <div class="mb-3">
        <label class="form-label">Título</label>
        <input type="text" name="titulo" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Autor</label>
        <input type="text" name="autor" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Editorial</label>
        <input type="text" name="editorial" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Año</label>
        <input type="number" name="anio" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">ISBN</label>
        <input type="text" name="isbn" class="form-control">
    </div>

    <button type="submit" class="btn btn-success">Guardar</button>

    <a href="/libros" class="btn btn-secondary">Volver</a>

</form>

<?= $this->include('layout/footer') ?>