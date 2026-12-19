<section class="tarjeta">
    <a class="volver" href="<?= e(url('jugador', 'index', ['equipo_id' => $jugador['equipo_id']])) ?>">← Volver a jugadores</a>

    <div class="cabecera-lista">
        <h1><?= e($jugador['nombre'] . ' ' . $jugador['apellido']) ?> (#<?= e($jugador['dorsal']) ?>)</h1>
    </div>

    <p>
        <strong>Equipo:</strong> <?= e($equipo['nombre'] ?? 'Sin equipo') ?>
        <?php if (!empty($jugador['posicion'])): ?>
            | <strong>Posición:</strong> <?= e($jugador['posicion']) ?>
        <?php endif; ?>
        <?php if ($jugador['estatura_cm'] !== null): ?>
            | <strong>Estatura:</strong> <?= e($jugador['estatura_cm']) ?> cm
        <?php endif; ?>
        <?php if (!empty($jugador['fecha_nacimiento'])): ?>
            | <strong>Nacimiento:</strong> <?= e($jugador['fecha_nacimiento']) ?>
        <?php endif; ?>
    </p>

    <?php if ((int) $promedios['partidos'] === 0): ?>
        <p class="suave">Sin partidos jugados.</p>
    <?php else: ?>
        <p><strong>Partidos jugados:</strong> <?= e($promedios['partidos']) ?></p>

        <table class="tabla">
            <thead>
                <tr>
                    <th>Estadística</th>
                    <th>Total acumulado</th>
                    <th>Promedio por partido</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Puntos</td>
                    <td><?= e($promedios['total_puntos']) ?></td>
                    <td><strong><?= e(number_format((float) $promedios['prom_puntos'], 1)) ?></strong></td>
                </tr>
                <tr>
                    <td>Rebotes</td>
                    <td><?= e($promedios['total_rebotes']) ?></td>
                    <td><strong><?= e(number_format((float) $promedios['prom_rebotes'], 1)) ?></strong></td>
                </tr>
                <tr>
                    <td>Asistencias</td>
                    <td><?= e($promedios['total_asistencias']) ?></td>
                    <td><strong><?= e(number_format((float) $promedios['prom_asistencias'], 1)) ?></strong></td>
                </tr>
            </tbody>
        </table>
    <?php endif; ?>
</section>