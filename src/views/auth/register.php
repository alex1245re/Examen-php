<div class="row justify-content-center">
    <div class="col-md-6">
        <h2 class="mb-4">Crear cuenta</h2>

        <?php if (isset($error)): ?>
        <p style="background: #fee; color: #c00; padding: 10px; border-radius: 4px; margin-bottom: 15px;">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

        <form action="<?= BASE_PATH ?>registro" method="POST">

            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre</label>
                <input type="text" name="nombre" id="nombre"
                    class="form-control <?= isset($errors['nombre']) ? 'is-invalid' : '' ?>"
                    value="<?= htmlspecialchars($old['nombre'] ?? '') ?>">
                <?php if (isset($errors['nombre'])): ?>
                    <div class="invalid-feedback"><?= htmlspecialchars($errors['nombre']) ?></div>
                <?php endif; ?>
            </div>
            
            <div class="mb-3">
                <label for="apellidos" class="form-label">Apellidos</label>
                <input type="text" name="apellidos" id="apellidos"
                    class="form-control <?= isset($errors['apellidos']) ? 'is-invalid' : '' ?>"
                    value="<?= htmlspecialchars($old['apellidos'] ?? '') ?>">
                <?php if (isset($errors['apellidos'])): ?>
                    <div class="invalid-feedback"><?= htmlspecialchars($errors['apellidos']) ?></div>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label for="telefono" class="form-label">Teléfono</label>
                <input type="text" name="telefono" id="telefono"
                    class="form-control <?= isset($errors['telefono']) ? 'is-invalid' : '' ?>"
                    value="<?= htmlspecialchars($old['telefono'] ?? '') ?>">
                <?php if (isset($errors['telefono'])): ?>
                    <div class="invalid-feedback"><?= htmlspecialchars($errors['telefono']) ?></div>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label for="correo" class="form-label">Correo</label>
                <input type="email" name="correo" id="correo"
                    class="form-control <?= isset($errors['correo']) ? 'is-invalid' : '' ?>"
                    value="<?= htmlspecialchars($old['correo'] ?? '') ?>">
                <?php if (isset($errors['correo'])): ?>
                    <div class="invalid-feedback"><?= htmlspecialchars($errors['correo']) ?></div>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label for="aseguradora" class="form-label">Aseguradora</label>
                <input type="text" name="aseguradora" id="aseguradora"
                    class="form-control <?= isset($errors['aseguradora']) ? 'is-invalid' : '' ?>"
                    value="<?= htmlspecialchars($old['aseguradora'] ?? '') ?>">
                <?php if (isset($errors['aseguradora'])): ?>
                    <div class="invalid-feedback"><?= htmlspecialchars($errors['aseguradora']) ?></div>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label for="contraseña" class="form-label">Contraseña</label>
                <div class="input-group">
                    <input type="password" name="contraseña" id="contraseña"
                        class="form-control <?= isset($errors['contraseña']) ? 'is-invalid' : '' ?>">
                    <button type="button" class="btn btn-outline-secondary"
                        onclick="togglePassword('contraseña', this)">
                        <i class="bi bi-eye"></i>
                    </button>
                    <?php if (isset($errors['contraseña'])): ?>
                        <div class="invalid-feedback"><?= htmlspecialchars($errors['contraseña']) ?></div>
                    <?php endif; ?>
                </div>
                <small class="text-muted">Mínimo 8 caracteres con letras, números y un símbolo.</small>
            </div>

            <div class="mb-4">
                <label for="confirmar_contraseña" class="form-label">Confirmar contraseña</label>
                <div class="input-group">
                    <input type="password" name="confirmar_contraseña" id="confirmar_contraseña"
                        class="form-control <?= isset($errors['confirmar_contraseña']) ? 'is-invalid' : '' ?>">
                    <button type="button" class="btn btn-outline-secondary"
                        onclick="togglePassword('confirmar_contraseña', this)">
                        <i class="bi bi-eye"></i>
                    </button>
                    <?php if (isset($errors['confirmar_contraseña'])): ?>
                        <div class="invalid-feedback"><?= htmlspecialchars($errors['confirmar_contraseña']) ?></div>
                    <?php endif; ?>
            </div>
        </div>

            <button type="submit" class="btn btn-dark w-100">Registrarse</button>
        </form>

        <p class="mt-3 text-center">¿Ya tienes cuenta?
            <a href="<?= BASE_PATH ?>login">Inicia sesión</a>
        </p>
    </div>
</div>