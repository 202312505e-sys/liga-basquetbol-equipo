<section class="tarjeta centrado">
    <img class="logo-portada" src="img/logo.png" alt="Liga de Básquetbol">
    <p>Sistema web para administrar equipos, jugadores, partidos y estadísticas.</p>
</section>

<section class="rejilla">
    <article class="tarjeta"><h3>Equipos</h3><p><a href="<?= url('equipo') ?>">Ver equipos</a></p></article>
    <article class="tarjeta"><h3>Jugadores</h3><p><a href="<?= url('equipo') ?>">Ver por equipo</a></p></article>
    <article class="tarjeta"><h3>Partidos</h3><p><a href="<?= url('partido') ?>">Ver partidos</a></p></article>
    <article class="tarjeta"><h3>Estadísticas</h3><p><a href="<?= url('estadistica', 'posiciones') ?>">Ver estadísticas</a></p></article>
</section>

<section class="tarjeta">
    <h3>Próximos partidos</h3>

    <?php if (empty($proximos)): ?>
        <p class="suave">No hay partidos programados.</p>
    <?php else: ?>
        <table class="tabla">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Hora</th>
                    <th>Local vs Visitante</th>
                    <th>Lugar</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($proximos as $p): ?>
                    <?php $momento = strtotime($p['fecha']); ?>
                    <tr>
                        <td><?= e(date('d/m/Y', $momento)) ?></td>
                        <td><?= e(date('H:i', $momento)) ?></td>
                        <td><?= e($p['local']) ?> vs <?= e($p['visitante']) ?></td>
                        <td><?= e($p['lugar']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>
