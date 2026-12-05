<section class="tarjeta">
    <a class="volver" href="<?= e(url('partido')) ?>">← Volver a partidos</a>
    <h1>Historial entre dos equipos</h1>

    <?php foreach ($errores as $error): ?>
        <div class="alerta alerta-error"><?= e($error) ?></div>
    <?php endforeach; ?>

    <form method="get" action="index.php" class="form-busqueda">
        <input type="hidden" name="c" value="partido">
        <input type="hidden" name="a" value="historial">
        <label>Equipo A
            <select name="equipo_a" required>
                <option value="">Elige un equipo</option>
                <?php foreach ($equipos as $eq): ?>
                    <option value="<?= e($eq['id']) ?>" <?= $a === (string) $eq['id'] ? 'selected' : '' ?>><?= e($eq['nombre']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Equipo B
            <select name="equipo_b" required>
                <option value="">Elige un equipo</option>
                <?php foreach ($equipos as $eq): ?>
                    <option value="<?= e($eq['id']) ?>" <?= $b === (string) $eq['id'] ? 'selected' : '' ?>><?= e($eq['nombre']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <button class="boton" type="submit">Ver historial</button>
    </form>

    <?php if ($resumen !== null): ?>
        <?php if (!$partidos): ?>
            <p class="suave">Estos equipos aún no se han enfrentado.</p>
        <?php else: ?>
            <p class="marcador">
                Resumen:
                <?= e($resumen['a']) ?> <?= e($resumen['victoriasA']) ?> <?= $resumen['victoriasA'] === 1 ? 'victoria' : 'victorias' ?>
                · <?= e($resumen['b']) ?> <?= e($resumen['victoriasB']) ?> <?= $resumen['victoriasB'] === 1 ? 'victoria' : 'victorias' ?>
                · <?= e($resumen['total']) ?> <?= $resumen['total'] === 1 ? 'partido jugado' : 'partidos jugados' ?>
            </p>

            <table class="tabla">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Local</th>
                        <th>Resultado</th>
                        <th>Visitante</th>
                        <th>Ganador</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($partidos as $p): ?>
                    <tr>
                        <td><?= e(date('d/m/Y H:i', strtotime($p['fecha']))) ?></td>
                        <td><?= e($p['local']) ?></td>
                        <td class="marcador"><?= e($p['puntos_local']) ?> - <?= e($p['puntos_visitante']) ?></td>
                        <td><?= e($p['visitante']) ?></td>
                        <td><?= e((int) $p['puntos_local'] > (int) $p['puntos_visitante'] ? $p['local'] : $p['visitante']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    <?php endif; ?>
</section>
