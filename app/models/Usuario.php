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
        $stmt = $this->pdo->prepare('SELECT * FROM usuarios WHERE email = ?');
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

    // Buscar un usuario por su ID
    public function buscarPorId(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM usuarios WHERE id = ?'
        );
        $stmt->execute([$id]);
        $fila = $stmt->fetch();

        return $fila ?: null;
    }

    // Actualizar la contraseña del usuario
    public function actualizarPassword(int $id, string $password): bool
    {
        $sql = 'UPDATE usuarios SET password_hash = ? WHERE id = ?';
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            password_hash($password, PASSWORD_DEFAULT),
            $id,
        ]);
    }
    public function todos(): array
    {
        $stmt = $this->pdo->query('SELECT id, nombre, email, rol FROM usuarios ORDER BY nombre');

        return $stmt->fetchAll();
    }

    public function actualizarRol(int $id, string $rol): bool
    {
        $stmt = $this->pdo->prepare('UPDATE usuarios SET rol = ? WHERE id = ?');

        return $stmt->execute([$rol, $id]);
    }
}
