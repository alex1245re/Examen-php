<div class="d-flex align-items-center mb-4 gap-3">
    <a href="<?= BASE_PATH ?>gestion" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h1 class="mb-0">Editar artículo</h1>
</div>

<?php if (isset($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="<?= BASE_PATH ?>gestion/editar/<?= $articulo->id ?>" method="POST" enctype="multipart/form-data">

            <div class="mb-3">
                <label for="title" class="form-label">Título</label>
                <input type="text" name="title" id="title" class="form-control"
                    value="<?= htmlspecialchars($articulo->title) ?>">
            </div>

            <div class="mb-3">
                <label for="category_id" class="form-label">Categoría</label>
                <select name="category_id" id="category_id" class="form-select">
                    <?php foreach ($categorias as $categoria): ?>
                        <option value="<?= $categoria->id ?>"
                            <?= $categoria->id === $articulo->category_id ? 'selected' : '' ?>>
                            <?= htmlspecialchars($categoria->name) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="body" class="form-label">Contenido</label>
                <textarea name="body" id="body" rows="8" class="form-control"><?= htmlspecialchars($articulo->body) ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Imagen actual</label>
                <?php if ($articulo->image): ?>
                    <div>
                        <img src="<?= UPLOADS_URL . htmlspecialchars($articulo->image) ?>"
                             class="img-thumbnail" style="max-width: 200px;" alt="Imagen actual">
                    </div>
                <?php else: ?>
                    <p class="text-muted">Sin imagen</p>
                <?php endif; ?>
            </div>

            <div class="mb-4">
                <label for="image" class="form-label">Cambiar imagen (opcional)</label>
                <input type="file" name="image" id="image" class="form-control" accept="image/*">
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-dark">Actualizar</button>
                <a href="<?= BASE_PATH ?>gestion" class="btn btn-secondary">Cancelar</a>
            </div>

        </form>
    </div>
</div>