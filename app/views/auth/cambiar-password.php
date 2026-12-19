
<section class="tarjeta">
    <h1>Cambiar contraseña</h1>

    <?php if (!empty($errores)): ?>
        <div class="alerta alerta-error">
            <ul>
                <?php foreach ($errores as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= e(url('auth', 'cambiarPassword')) ?>">
        <?= csrfCampo() ?>

        <label>Contraseña actual
            <input type="password" name="password_actual" required>
        </label>

        <label>Nueva contraseña
            <input type="password" name="password_nueva" minlength="6" required>
        </label>

        <label>Confirmar nueva contraseña
            <input type="password" name="password_confirmacion" minlength="6" required>
        </label>

        <button class="boton" type="submit">
            Actualizar contraseña
        </button>
    </form>
</section>
