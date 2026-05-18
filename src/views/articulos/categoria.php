<a href="<?= BASE_PATH ?>" class="btn btn-outline-secondary btn-sm mb-3">
    <i class="bi bi-arrow-left"></i> Volver al inicio
</a>

<h1 class="mb-4">Categoría: <?= htmlspecialchars($especialidad->nombre) ?></h1>

<?php foreach ($doctores as $doctor): ?>
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <h5 class="card-title">
                <a href="<?= BASE_PATH ?>doctores/<?= $doctor->id ?>"
                   class="text-decoration-none text-dark">
                    <?= htmlspecialchars($doctor->nombre) ?>
                </a>
            </h5>
            <p class="card-text text-muted">
                <?= htmlspecialchars(substr($doctor->nombre, 0, 150)) ?>...
            </p>
        </div>
    </div>
<?php endforeach; ?>

<?php if (empty($doctores)): ?>
    <p class="text-muted">No hay doctores en esta categoría.</p>
<?php endif; ?>