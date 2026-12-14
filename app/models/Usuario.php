<?php
class Usuario
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = (new Database())->getConexion();
    }

    public function buscarPorEmail(string $email): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM usuarios WHERE email = ?'
        );
        $stmt->execute([$email]);
        $fila = $stmt->fetch();

        return $fila ?: null;
    }

    public function crear(array $datos): bool
    {
        $sql = 'INSERT INTO usuarios (nombre, email, password_hash, rol) VALUES (?, ?, ?, ?)';
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            $datos['nombre'],
            $datos['email'],
            password_hash($datos['password'], PASSWORD_DEFAULT),
            'visitante',
        ]);
    }

    public function buscarPorId(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM usuarios WHERE id = ?'
        );
        $stmt->execute([$id]);
        $fila = $stmt->fetch();

        return $fila ?: null;
    }

    public function actualizarPassword(int $id, string $password): bool
    {
        $sql = 'UPDATE usuarios SET password_hash = ? WHERE id = ?';
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            password_hash($password, PASSWORD_DEFAULT),
            $id,
        ]);
    }

    public function obtenerIntentosLogin(string $email): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM intentos_login WHERE email = ?'
        );
        $stmt->execute([$email]);

        return $stmt->fetch() ?: null;
    }

    public function registrarIntentoFallido(string $email): void
    {
        $this->pdo->beginTransaction();

        try {
            $stmt = $this->pdo->prepare(
                'SELECT * FROM intentos_login WHERE email = ? FOR UPDATE'
            );
            $stmt->execute([$email]);
            $registro = $stmt->fetch();

            if (!$registro) {
                $stmt = $this->pdo->prepare(
                    'INSERT INTO intentos_login (email, intentos)
                     VALUES (?, 1)'
                );
                $stmt->execute([$email]);

            } elseif (
                $registro['bloqueado_hasta'] !== null &&
                strtotime($registro['bloqueado_hasta']) <= time()
            ) {
                $stmt = $this->pdo->prepare(
                    'UPDATE intentos_login
                     SET intentos = 1, bloqueado_hasta = NULL
                     WHERE email = ?'
                );
                $stmt->execute([$email]);

            } else {
                $nuevosIntentos = (int) $registro['intentos'] + 1;
                $bloqueadoHasta = $registro['bloqueado_hasta'];

                if ($nuevosIntentos >= 3 && $bloqueadoHasta === null) {
                    $stmt = $this->pdo->prepare(
                        'UPDATE intentos_login
                         SET intentos = ?,
                             bloqueado_hasta = DATE_ADD(NOW(), INTERVAL 15 MINUTE)
                         WHERE email = ?'
                    );
                    $stmt->execute([$nuevosIntentos, $email]);

                } else {
                    $stmt = $this->pdo->prepare(
                        'UPDATE intentos_login
                         SET intentos = ?, bloqueado_hasta = ?
                         WHERE email = ?'
                    );
                    $stmt->execute([
                        $nuevosIntentos,
                        $bloqueadoHasta,
                        $email
                    ]);
                }
            }

            $this->pdo->commit();

        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function reiniciarIntentosLogin(string $email): void
    {
        $stmt = $this->pdo->prepare(
            'DELETE FROM intentos_login WHERE email = ?'
        );
        $stmt->execute([$email]);
    }

    public function estaBloqueado(string $email): bool
    {
        $stmt = $this->pdo->prepare(
            'SELECT COUNT(*) FROM intentos_login
             WHERE email = ? AND bloqueado_hasta > NOW()'
        );
        $stmt->execute([$email]);

        return (int) $stmt->fetchColumn() > 0;
    }

    public function todos(): array
    {
        $stmt = $this->pdo->query(
            'SELECT id, nombre, email, rol FROM usuarios ORDER BY nombre'
        );

        return $stmt->fetchAll();
    }

    public function actualizarRol(int $id, string $rol): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE usuarios SET rol = ? WHERE id = ?'
        );

        return $stmt->execute([$rol, $id]);
    }
}