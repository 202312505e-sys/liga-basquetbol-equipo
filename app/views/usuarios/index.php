<section class="tarjeta">
    <div class="cabecera-lista">
        <h1>Gestión de usuarios</h1>
    </div>

    <?php if (!$usuarios): ?>
        <p class="suave">No hay usuarios registrados.</p>
    <?php else: ?>
        <table class="tabla">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Rol</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios as $u): ?>
                    <tr>
                        <td><?= e($u['nombre']) ?></td>
                        <td><?= e($u['email']) ?></td>
                        <td><?= e($u['rol']) ?></td>
                        <td class="acciones">
                            <?php if ((int) $u['id'] === (int) ($_SESSION['usuario_id'] ?? 0)): ?>
                                <span class="suave">Tu usuario actual</span>
                            <?php elseif ($u['rol'] === 'admin'): ?>
                                <form method="post" action="<?= e(url('usuario', 'cambiarRol')) ?>"
                                    onsubmit="return confirm('¿Quitar el rol de administrador a este usuario?');">
                                    <?= csrfCampo() ?>
                                    <input type="hidden" name="id" value="<?= e($u['id']) ?>">
                                    <input type="hidden" name="rol" value="visitante">
                                    <button class="boton-peligro" type="submit">Quitar admin</button>
                                </form>
                            <?php else: ?>
                                <form method="post" action="<?= e(url('usuario', 'cambiarRol')) ?>">
                                    <?= csrfCampo() ?>
                                    <input type="hidden" name="id" value="<?= e($u['id']) ?>">
                                    <input type="hidden" name="rol" value="admin">
                                    <button class="boton" type="submit">Hacer admin</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>
