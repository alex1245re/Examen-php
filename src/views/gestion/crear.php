<div class="d-flex align-items-center mb-4 gap-3">
    <a href="<?= BASE_PATH ?>gestion" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h1 class="mb-0">Nuevo artículo</h1>
</div>

<?php if (isset($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="<?= BASE_PATH ?>gestion/crear" method="POST" enctype="multipart/form-data">

            <div class="mb-3">
                <label for="title" class="form-label">Título</label>
                <input type="text" name="title" id="title" class="form-control"
                    value="<?= htmlspecialchars($_POST['title'] ?? '') ?>">
            </div>

            <div class="mb-3">
                <label for="category_id" class="form-label">Categoría</label>
                <select name="category_id" id="category_id" class="form-select">
                    <option value="">Selecciona una categoría</option>
                    <?php foreach ($categorias as $categoria): ?>
                        <option value="<?= $categoria->id ?>">
                            <?= htmlspecialchars($categoria->name) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="body" class="form-label">Contenido</label>
                <textarea name="body" id="body" rows="8" class="form-control"><?= htmlspecialchars($_POST['body'] ?? '') ?></textarea>
            </div>

            <div class="mb-4">
                <label for="image" class="form-label">Imagen (opcional)</label>
                <input type="file" name="image" id="image" class="form-control" accept="image/*">
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-dark">Guardar</button>
                <a href="<?= BASE_PATH ?>gestion" class="btn btn-secondary">Cancelar</a>
            </div>

        </form>
    </div>
</div>