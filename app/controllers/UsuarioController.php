<?php
class UsuarioController
{
    private Usuario $modelo;

    public function __construct()
    {
        $this->modelo = new Usuario();
    }

    public function index(): void
    {
        requerirAdmin();

        vista('usuarios/index', [
            'titulo'   => 'Usuarios',
            'usuarios' => $this->modelo->todos(),
        ]);
    }

    public function cambiarRol(): void
    {
        requerirAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirigir('usuario');
        }

        verificarCsrf();

        $id       = (int) ($_POST['id'] ?? 0);
        $nuevoRol = trim($_POST['rol'] ?? '');

        if (!in_array($nuevoRol, ['admin', 'visitante'], true)) {
            flash('error', 'El rol seleccionado no es válido.');
            redirigir('usuario');
        }

        if ($id === (int) ($_SESSION['usuario_id'] ?? 0)) {
            flash('error', 'No puedes quitarte el rol de administrador a ti mismo.');
            redirigir('usuario');
        }

        $usuario = $this->modelo->buscarPorId($id);

        if (!$usuario) {
            flash('error', 'El usuario no existe.');
            redirigir('usuario');
        }

        $this->modelo->actualizarRol($id, $nuevoRol);

        $detalle = $nuevoRol === 'admin'
            ? 'ahora tiene rol de administrador.'
            : 'pasó a tener rol de visitante.';

        flash('exito', 'El usuario ' . $usuario['nombre'] . ' ' . $detalle);
        redirigir('usuario');
    }
}