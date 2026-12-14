<?php
class Partido
{
    private const CONSULTA = 'SELECT p.*, l.nombre AS local, v.nombre AS visitante
                              FROM partidos p
                              JOIN equipos l ON p.local_id = l.id
                              JOIN equipos v ON p.visitante_id = v.id';

    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = (new Database())->getConexion();
    }

    public function todos(): array
    {
        return $this->pdo->query(self::CONSULTA . " WHERE p.estado <> 'cancelado' ORDER BY p.fecha DESC")->fetchAll();
    }

    /**
     * Próximos partidos: solo "programado" con fecha futura,
     * del más cercano al más lejano.
     */
    public function proximos(int $limite = 5): array
    {
        $sql = self::CONSULTA . " WHERE p.estado = 'programado' AND p.fecha > NOW()
                                  ORDER BY p.fecha ASC LIMIT " . max(1, $limite);

        return $this->pdo->query($sql)->fetchAll();
    }

    /**
     * Historial entre dos equipos: solo partidos jugados, sin importar
     * quién fue local, del más reciente al más antiguo.
     */
    public function historialEntre(int $equipoA, int $equipoB): array
    {
        $sql = self::CONSULTA . " WHERE p.estado = 'jugado'
                                  AND ((p.local_id = ? AND p.visitante_id = ?)
                                    OR (p.local_id = ? AND p.visitante_id = ?))
                                  ORDER BY p.fecha DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$equipoA, $equipoB, $equipoB, $equipoA]);

        return $stmt->fetchAll();
    }

    public function buscar(int $id): ?array
    {
        $stmt = $this->pdo->prepare(self::CONSULTA . ' WHERE p.id = ?');
        $stmt->execute([$id]);

        return $stmt->fetch() ?: null;
    }

    public function programar(array $datos): bool
    {
        $sql = 'INSERT INTO partidos (local_id, visitante_id, fecha, lugar) VALUES (?, ?, ?, ?)';

        return $this->pdo->prepare($sql)->execute([
            $datos['local_id'],
            $datos['visitante_id'],
            $datos['fecha'],
            $datos['lugar'],
        ]);
    }

    public function actualizar(int $id, array $datos): bool
    {
        $sql = "UPDATE partidos
                SET local_id = ?, visitante_id = ?, fecha = ?, lugar = ?
                WHERE id = ? AND estado = 'programado'";

        return $this->pdo->prepare($sql)->execute([
            $datos['local_id'],
            $datos['visitante_id'],
            $datos['fecha'],
            $datos['lugar'],
            $id,
        ]);
    }

    public function cancelar(int $id): bool
    {
        $sql = "UPDATE partidos SET estado = 'cancelado' WHERE id = ? AND estado = 'programado'";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->rowCount() === 1;
    }

    public function registrarResultado(int $id, int $pl, int $pv): bool
    {
        $sql = "UPDATE partidos
                SET puntos_local = ?, puntos_visitante = ?, estado = 'jugado'
                WHERE id = ? AND estado = 'programado'";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$pl, $pv, $id]);

        return $stmt->rowCount() === 1;
    }

    public function enTransaccion(callable $accion): void
    {
        $this->pdo->beginTransaction();

        try {
            $accion();
            $this->pdo->commit();
        } catch (Throwable $error) {
            $this->pdo->rollBack();
            throw $error;
        }
    }
}