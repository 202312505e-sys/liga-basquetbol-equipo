<section class="tarjeta">
    <h1>Cancelar partido</h1>

    <p>¿Seguro que deseas cancelar este partido?</p>
    <p>
        <strong><?= e($partido['local']) ?> vs <?= e($partido['visitante']) ?></strong><br>
        <?= e(date('d/m/Y H:i', strtotime($partido['fecha']))) ?>
        <?php if ($partido['lugar'] !== null && $partido['lugar'] !== ''): ?>
            · <?= e($partido['lugar']) ?>
        <?php endif; ?>
    </p>

    <form method="post" action="<?= e(url('partido', 'cancelar', ['id' => $partido['id']])) ?>">
        <?= csrfCampo() ?>
        <button class="boton" type="submit">Sí, cancelar</button>
        <a href="<?= e(url('partido')) ?>">No, volver</a>
    </form>
</section>
