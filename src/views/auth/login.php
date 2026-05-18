<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <h2 class="mb-4">Iniciar sesión</h2>

        <?php if (isset($flash) && $flash): ?>
            <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'danger' ?>">
                <?= htmlspecialchars($flash['message']) ?>
            </div>
        <?php endif; ?>

        <form action="<?= BASE_PATH ?>login" method="POST">

            <div class="mb-3">
                <label for="correo" class="form-label">Correo</label>
                <input type="email" name="correo" id="correo"
                    class="form-control <?= isset($errors['correo']) ? 'is-invalid' : '' ?>"
                    value="<?= htmlspecialchars($old['correo'] ?? '') ?>">
                <?php if (isset($errors['correo'])): ?>
                    <div class="invalid-feedback"><?= htmlspecialchars($errors['correo']) ?></div>
                <?php endif; ?>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label">Contraseña</label>
                <div class="input-group">
                    <input type="password" name="password" id="password"
                        class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>">
                    <button type="button" class="btn btn-outline-secondary"
                        onclick="togglePassword('password', this)">
                        <i class="bi bi-eye"></i>
                    </button>
                    <?php if (isset($errors['password'])): ?>
                        <div class="invalid-feedback"><?= htmlspecialchars($errors['password']) ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <button type="submit" class="btn btn-dark w-100">Entrar</button>
        </form>

        <p class="mt-3 text-center">¿No tienes cuenta?
            <a href="<?= BASE_PATH ?>registro">Regístrate</a>
        </p>
    </div>
</div>