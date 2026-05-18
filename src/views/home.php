<h1 class="mb-4">Últimos artículos</h1>

<div class="mb-4">
    <strong>Especialidades:</strong>
    <?php foreach ($especialidades as $especialidad): ?>
        <a href="<?= BASE_PATH ?>categorias/<?= $especialidad->id ?>"
        class="badge bg-dark text-decoration-none me-1">
            <?= htmlspecialchars($especialidad->nombre) ?>
        </a>
    <?php endforeach; ?>
</div>

<?php foreach ($doctores as $doctor): ?>
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <h5 class="card-title">
                <a href="<?= BASE_PATH ?>doctores/<?= $doctor->id ?>"
                class="text-decoration-none text-dark">
                    <?= htmlspecialchars($doctor->nombre) ?>
                </a>
            </h5>
        </div>
    </div>
<?php endforeach; ?>

<?php if (empty($doctores)): ?>
    <p class="text-muted">No hay doctores todavía.</p>
<?php endif; ?>

<nav class="d-flex justify-content-center align-items-center gap-3 mt-4">
    <?php if ($page > 1): ?>
        <a href="<?= BASE_PATH ?>?page=<?= $page - 1 ?>" class="btn btn-dark">
            <i class="bi bi-arrow-left"></i> Anterior
        </a>
    <?php endif; ?>
    <span class="text-muted">Página <?= $page ?> de <?= $totalPages ?></span>
    <?php if ($page < $totalPages): ?>
        <a href="<?= BASE_PATH ?>?page=<?= $page + 1 ?>" class="btn btn-dark">
            Siguiente <i class="bi bi-arrow-right"></i>
        </a>
    <?php endif; ?>
</nav>