<section class="tarjeta">
    <div class="cabecera-lista">
        <h1>Equipos</h1>
        <?php if (esAdmin()): ?>
            <a class="boton" href="<?= e(url('equipo', 'crear')) ?>">Nuevo equipo</a>
        <?php endif; ?>
    </div>

    <?php
    $urlEquipos = url('equipo');
    parse_str(parse_url($urlEquipos, PHP_URL_QUERY) ?? '', $paramsEquipos);
    ?>
    <form method="get" action="<?= e(strtok($urlEquipos, '?')) ?>" class="form-busqueda">
        <?php foreach ($paramsEquipos as $clave => $valor): ?>
            <input type="hidden" name="<?= e($clave) ?>" value="<?= e($valor) ?>">
        <?php endforeach; ?>
        <input type="text" name="q" value="<?= e($busqueda ?? '') ?>" placeholder="Buscar equipo por nombre...">
        <button type="submit">Buscar</button>
        <?php if (!empty($busqueda)): ?>
            <a href="<?= e($urlEquipos) ?>">Limpiar</a>
        <?php endif; ?>
    </form>

    <?php if (!$equipos): ?>
        <?php if (($busqueda ?? '') !== ''): ?>
            <p class="suave">Sin resultados para "<?= e($busqueda) ?>".</p>
        <?php else: ?>
            <p class="suave">Todavía no hay equipos registrados.</p>
        <?php endif; ?>
    <?php else: ?>
        <table class="tabla">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Ciudad</th>
                    <th>Entrenador</th>
                    <th>Fundado</th>
                    <th>Jugadores</th>
                    <?php if (esAdmin()): ?><th>Acciones</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($equipos as $equipo): ?>
                    <tr>
                        <td><a href="<?= e(url('jugador', 'index', ['equipo_id' => $equipo['id']])) ?>"><?= e($equipo['nombre']) ?></a></td>
                        <td><?= e($equipo['ciudad']) ?></td>
                        <td><?= e($equipo['entrenador']) ?></td>
                        <td><?= e($equipo['fundado_en']) ?></td>
                        <td><?= e($equipo['cantidad_jugadores']) ?>/12</td>
                        <?php if (esAdmin()): ?>
                            <td class="acciones">
                                <a href="<?= e(url('equipo', 'editar', ['id' => $equipo['id']])) ?>">Editar</a>
                                <form method="post" action="<?= e(url('equipo', 'eliminar')) ?>"
                                    onsubmit="return confirm('¿Eliminar este equipo? También se borrarán sus jugadores.');">
                                    <?= csrfCampo() ?>
                                    <input type="hidden" name="id" value="<?= e($equipo['id']) ?>">
                                    <button class="boton-peligro" type="submit">Eliminar</button>
                                </form>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>