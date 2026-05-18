<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="mb-0">Gestión de artículos</h1>
    <a href="<?= BASE_PATH ?>gestion/crear" class="btn btn-dark">
        <i class="bi bi-plus-circle"></i> Nuevo artículo
    </a>
</div>

<?php if (isset($flash) && $flash): ?>
    <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'danger' ?> alert-dismissible fade show">
        <?= htmlspecialchars($flash['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Título</th>
                    <th>Categoría</th>
                    <th>Fecha</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($articulos as $articulo): ?>
                    <tr>
                        <td><?= htmlspecialchars($articulo->title) ?></td>
                        <td><?= $articulo->category_id ?></td>
                        <td><?= $articulo->created_at ?></td>
                        <td>
                            <a href="<?= BASE_PATH ?>gestion/editar/<?= $articulo->id ?>"
                               class="btn btn-sm btn-outline-dark me-1">
                                <i class="bi bi-pencil"></i> Editar
                            </a>
                            <a href="<?= BASE_PATH ?>gestion/eliminar/<?= $articulo->id ?>"
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('¿Seguro que quieres eliminar este artículo?')">
                                <i class="bi bi-trash"></i> Eliminar
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($articulos)): ?>
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">No hay artículos todavía</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>