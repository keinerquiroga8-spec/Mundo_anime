<?php 
class CtrLogin
{
    private MdLogin $modelo;
    public function __construct(MdLogin $modelo)
    {
        // Aquí conecto el controlador con el archivo que guarda y busca datos.
        $this->modelo = $modelo;
    }
    // Aquí reviso qué acción importante pidió el usuario.
    public function procesarAcciones(string $vista): void
    {
        if ($vista === 'logout') {
            unset($_SESSION['usuario_actual']);
            $this->redirigir('inicio');
        }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
        $accion = $_POST['accion'] ?? '';
        switch ($accion) {
            case 'login':
                $this->procesarLogin();
                break;
            case 'registro':
                $this->procesarRegistro();
                break;
            case 'publicar':
                $this->procesarPublicar();
                break;
            case 'admin_accion':
                $this->procesarAdminAccion();
                break;
        }
    }
    private function procesarLogin(): void
    {
        // Aquí hago el proceso principal para confirmar al usuario.
        $correo = trim($_POST['correo'] ?? '');
        $password = $_POST['password'] ?? '';
        if (!filter_var($correo, FILTER_VALIDATE_EMAIL) || $password === '') {
            $this->setFlash('danger', 'Ingresa un correo electrónico y contraseña válidos.');
            $this->redirigir('login');
        }
        $usuario = $this->modelo->autenticar($correo, $password);
        if ($usuario === null) {
            $this->setFlash('danger', 'Correo o contraseña incorrectos.');
            $this->redirigir('login');
        }
        if ($usuario['estado'] === 'Silenciado') {
            $this->setFlash('danger', 'Tu cuenta ha sido silenciada temporalmente por un administrador.');
            $this->redirigir('login');
        }
        $_SESSION['usuario_actual'] = $usuario;
        if ($usuario['rol'] === 'Administrador') {
            $this->redirigir('admin');
        }
        $this->setFlash('success', '¡Bienvenido de nuevo, ' . $usuario['nombre'] . '!');
        $this->redirigir('cliente');
    }
    private function procesarRegistro(): void
    {
        // Aquí hago el proceso principal para crear una cuenta nueva.
        $nombre = trim($_POST['nombre'] ?? '');
        $correo = trim($_POST['correo'] ?? '');
        $password = $_POST['password'] ?? '';
        if ($nombre === '' || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            $this->setFlash('danger', 'Por favor completa un nombre y un correo electrónico válido.');
            $this->redirigir('registro');
        }
        if (mb_strlen($password) < 8) {
            $this->setFlash('danger', 'La contraseña debe tener al menos 8 caracteres.');
            $this->redirigir('registro');
        }
        $resultado = $this->modelo->registrar($nombre, $correo, $password);
        if (!$resultado['ok']) {
            $this->setFlash('danger', $resultado['mensaje']);
            $this->redirigir('registro');
        }
        $_SESSION['usuario_actual'] = $resultado['usuario'];
        $this->setFlash('success', '¡Cuenta creada! Bienvenido a Mundo Anime, ' . $resultado['usuario']['nombre'] . '.');
        $this->redirigir('cliente');
    }
    private function procesarPublicar(): void
    {
        // Aquí hago el proceso principal para guardar un grupo nuevo.
        $anime = trim($_POST['anime'] ?? '');
        $nombreGrupo = trim($_POST['nombre_grupo'] ?? '');
        $enlace = trim($_POST['enlace'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        if ($anime === '' || $nombreGrupo === '' || $descripcion === '') {
            $this->setFlash('danger', 'Todos los campos son obligatorios para publicar un grupo.');
            $this->redirigir('publicar');
        }
        $esUrlValida = filter_var($enlace, FILTER_VALIDATE_URL) !== false
            && preg_match('/^https?:\/\//i', $enlace) === 1;
        if (!$esUrlValida) {
            $this->setFlash('danger', 'Ingresa un enlace válido que comience con https:// o http://.');
            $this->redirigir('publicar');
        }
        $autor = $_SESSION['usuario_actual']['nombre'] ?? 'Invitado Ninja';
        $this->modelo->agregarGrupo($anime, $nombreGrupo, $enlace, $descripcion, $autor);
        $this->setFlash('success', '¡Tu grupo "' . $nombreGrupo . '" fue publicado correctamente!');
        $this->redirigir('cliente');
    }
    private function procesarAdminAccion(): void
    {
        // Aquí hago los cambios principales sobre usuarios y reportes.
        $tipo = $_POST['tipo'] ?? '';
        $id = (int) ($_POST['id'] ?? 0);
        $filtro = $_POST['filtro'] ?? 'usuarios';
        if ($id > 0) {
            if ($tipo === 'silenciar') {
                $this->modelo->cambiarEstadoUsuario($id, 'Silenciado');
                $this->setFlash('success', 'Usuario silenciado correctamente.');
            } elseif ($tipo === 'reactivar') {
                $this->modelo->cambiarEstadoUsuario($id, 'Activo');
                $this->setFlash('success', 'Usuario reactivado correctamente.');
            } elseif ($tipo === 'eliminar') {
                $this->modelo->eliminarUsuario($id);
                $this->setFlash('success', 'Usuario eliminado de la comunidad.');
            } elseif ($tipo === 'resolver_reporte') {
                $this->modelo->resolverReporte($id);
                $this->setFlash('success', 'Reporte marcado como resuelto.');
            }
        }
        $this->redirigir('admin&filtro=' . urlencode($filtro));
    }
    private function setFlash(string $tipo, string $texto): void
    {
        // Aquí guardo un mensaje temporal para mostrarlo después.
        $_SESSION['flash'] = [
            'tipo' => $tipo,
            'texto' => $texto,
        ];
    }
    public static function consumirFlash(): ?array
    {
        if (!isset($_SESSION['flash'])) {
            return null;
        }
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    private function redirigir(string $vista): void
    {
        // Aquí cambio de página dentro del proyecto.
        header('Location: index.php?vista=' . $vista);
        exit;
    }
}
