<a href="<?= BASE_PATH ?>" class="btn btn-outline-secondary btn-sm mb-3">
    <i class="bi bi-arrow-left"></i> Volver al inicio
</a>

<div class="card shadow-sm">
    <div class="card-body">
        <?php if ($especialidad): ?>
            <span class="badge bg-dark mb-2">
                <?= htmlspecialchars($especialidad->nombre) ?>
            </span>
        <?php endif; ?>

        <h1 class="card-title"><?= htmlspecialchars($doctor->nombre) ?></h1>8

    </div>
</div>