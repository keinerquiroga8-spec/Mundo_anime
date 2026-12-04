<?php

class MdLogin
{
    private ?PDO $db;

    public function __construct()
    {
        $this->db = Conexion::conectar();
        if ($this->db === null) {
            $this->inicializarDatosSesion();
        }
    }

    /**
     * Indica si el modelo está conectado a MySQL.
     */
    public function estaConectado(): bool
    {
        return $this->db !== null;
    }

    /**
     * Inicializa datos de demostración en sesión cuando no hay base de datos conectada.
     */
    private function inicializarDatosSesion(): void
    {
        if (!isset($_SESSION['usuarios'])) {
            $hashDemo = password_hash('12345678', PASSWORD_DEFAULT);
            $hashAdmin = password_hash('admin1234', PASSWORD_DEFAULT);

            $_SESSION['usuarios'] = [
                [
                    'id' => 1,
                    'nombre' => 'Itachi Uchiha',
                    'usuario' => '@itachi',
                    'correo' => 'itachi@mundoanime.com',
                    'password' => $hashDemo,
                    'comunidad' => 'Clan Uchiha',
                    'rol' => 'Moderador',
                    'estado' => 'Activo',
                ],
                [
                    'id' => 2,
                    'nombre' => 'Son Goku',
                    'usuario' => '@goku',
                    'correo' => 'goku@mundoanime.com',
                    'password' => $hashDemo,
                    'comunidad' => 'Dragon Ball',
                    'rol' => 'Miembro',
                    'estado' => 'Activo',
                ],
                [
                    'id' => 3,
                    'nombre' => 'Ash Ketchum',
                    'usuario' => '@ash',
                    'correo' => 'ash@mundoanime.com',
                    'password' => $hashDemo,
                    'comunidad' => 'Pokémon',
                    'rol' => 'Miembro',
                    'estado' => 'Silenciado',
                ],
                [
                    'id' => 4,
                    'nombre' => 'Monkey D. Luffy',
                    'usuario' => '@luffy',
                    'correo' => 'luffy@mundoanime.com',
                    'password' => $hashDemo,
                    'comunidad' => 'One Piece',
                    'rol' => 'Miembro',
                    'estado' => 'Activo',
                ],
                [
                    'id' => 5,
                    'nombre' => 'Administrador',
                    'usuario' => '@admin',
                    'correo' => 'admin@mundoanime.com',
                    'password' => $hashAdmin,
                    'comunidad' => 'Clan Uchiha',
                    'rol' => 'Administrador',
                    'estado' => 'Activo',
                ],
            ];
        }

        if (!isset($_SESSION['grupos'])) {
            $_SESSION['grupos'] = [
                [
                    'id' => 1,
                    'anime' => 'Clan Uchiha',
                    'nombre_grupo' => 'Fanáticos de Kurama y el Clan Uchiha',
                    'enlace' => 'https://chat.whatsapp.com/ejemplo-naruto',
                    'descripcion' => 'Debates sobre Naruto Shippuden, teorías shinobi y capítulos semanales sin spoilers.',
                    'autor' => 'Itachi Uchiha',
                    'miembros' => 184,
                ],
                [
                    'id' => 2,
                    'anime' => 'Dragon Ball',
                    'nombre_grupo' => 'Guerreros Z - Torneo del Poder',
                    'enlace' => 'https://chat.whatsapp.com/ejemplo-dragonball',
                    'descripcion' => 'Comunidad para fans de Dragon Ball Z, Super, Daima, memes y peleas épicas.',
                    'autor' => 'Son Goku',
                    'miembros' => 240,
                ],
                [
                    'id' => 3,
                    'anime' => 'One Piece',
                    'nombre_grupo' => 'Tripulación del Sombrero de Paja',
                    'enlace' => 'https://chat.whatsapp.com/ejemplo-onepiece',
                    'descripcion' => 'Análisis del manga, teorías del Siglo Vacío y momentos favoritos de Grand Line.',
                    'autor' => 'Monkey D. Luffy',
                    'miembros' => 312,
                ],
                [
                    'id' => 4,
                    'anime' => 'Pokémon',
                    'nombre_grupo' => 'Liga Kanto & Competitivo',
                    'enlace' => 'https://chat.whatsapp.com/ejemplo-pokemon',
                    'descripcion' => 'Intercambios, torneos amistosos, curiosidades del anime y novedades de la saga.',
                    'autor' => 'Ash Ketchum',
                    'miembros' => 156,
                ],
            ];
        }

        if (!isset($_SESSION['comics'])) {
            $_SESSION['comics'] = [
                [
                    'id' => 1,
                    'titulo' => 'Ecos del Shinobi',
                    'genero' => 'Aventura y acción',
                    'descripcion' => 'Una joven aprendiz protege su aldea mientras descubre el secreto de un antiguo clan.',
                ],
                [
                    'id' => 2,
                    'titulo' => 'La última esfera celeste',
                    'genero' => 'Ciencia ficción y aventura',
                    'descripcion' => 'Dos hermanos recorren planetas desconocidos para reunir fragmentos de una antigua fuente de energía.',
                ],
                [
                    'id' => 3,
                    'titulo' => 'Navegantes del Alba',
                    'genero' => 'Fantasía y aventura',
                    'descripcion' => 'Una tripulación novata busca una isla legendaria y descubre que su mayor tesoro es la confianza entre amigos.',
                ],
                [
                    'id' => 4,
                    'titulo' => 'El vínculo de las criaturas',
                    'genero' => 'Fantasía y amistad',
                    'descripcion' => 'Una joven entrenadora y su criatura compañera aprenden a trabajar en equipo durante un torneo regional.',
                ],
            ];
        }

        if (!isset($_SESSION['reportes'])) {
            $_SESSION['reportes'] = [
                [
                    'id' => 1,
                    'usuario' => '@ash',
                    'comunidad' => 'Pokémon',
                    'motivo' => 'Envío repetido de enlaces externos no autorizados.',
                    'estado' => 'Pendiente',
                ],
                [
                    'id' => 2,
                    'usuario' => '@goku',
                    'comunidad' => 'Dragon Ball',
                    'motivo' => 'Spoiler del manga sin etiqueta de advertencia.',
                    'estado' => 'Pendiente',
                ],
            ];
        }
    }

    /**
     * Autentica un usuario por correo y contraseña.
     */
    public function autenticar(string $correo, string $password): ?array
    {
        $correoNormalizado = mb_strtolower(trim($correo));

        if ($this->db !== null) {
            $stmt = $this->db->prepare(
                'SELECT id, nombre, usuario, correo, password, comunidad, rol, estado FROM usuarios WHERE LOWER(correo) = :correo LIMIT 1'
            );
            $stmt->execute([':correo' => $correoNormalizado]);
            $usuario = $stmt->fetch();
            if ($usuario && password_verify($password, $usuario['password'])) {
                unset($usuario['password']);
                return $usuario;
            }
            return null;
        }

        foreach ($_SESSION['usuarios'] as $usuario) {
            if (mb_strtolower($usuario['correo']) === $correoNormalizado && password_verify($password, $usuario['password'])) {
                $resultado = $usuario;
                unset($resultado['password']);
                return $resultado;
            }
        }

        return null;
    }

    /**
     * Registra un nuevo usuario. Retorna ['ok' => bool, 'mensaje' => string, 'usuario' => ?array].
     */
    public function registrar(string $nombre, string $correo, string $password): array
    {
        $nombreLimpio = trim($nombre);
        $correoNormalizado = mb_strtolower(trim($correo));
        $handle = '@' . preg_replace('/[^a-z0-9_]/', '', mb_strtolower(str_replace(' ', '_', $nombreLimpio)));
        if ($handle === '@') {
            $handle = '@ninja' . random_int(100, 999);
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);

        if ($this->db !== null) {
            $check = $this->db->prepare('SELECT id FROM usuarios WHERE LOWER(correo) = :correo LIMIT 1');
            $check->execute([':correo' => $correoNormalizado]);
            if ($check->fetch()) {
                return ['ok' => false, 'mensaje' => 'Ese correo electrónico ya está registrado.', 'usuario' => null];
            }

            $stmt = $this->db->prepare(
                'INSERT INTO usuarios (nombre, usuario, correo, password, comunidad, rol, estado) VALUES (:nombre, :usuario, :correo, :password, :comunidad, :rol, :estado)'
            );
            $stmt->execute([
                ':nombre' => $nombreLimpio,
                ':usuario' => $handle,
                ':correo' => $correoNormalizado,
                ':password' => $hash,
                ':comunidad' => 'Clan Uchiha',
                ':rol' => 'Miembro',
                ':estado' => 'Activo',
            ]);

            $nuevoId = (int) $this->db->lastInsertId();
            return [
                'ok' => true,
                'mensaje' => 'Cuenta creada correctamente.',
                'usuario' => [
                    'id' => $nuevoId,
                    'nombre' => $nombreLimpio,
                    'usuario' => $handle,
                    'correo' => $correoNormalizado,
                    'comunidad' => 'Clan Uchiha',
                    'rol' => 'Miembro',
                    'estado' => 'Activo',
                ],
            ];
        }

        foreach ($_SESSION['usuarios'] as $existente) {
            if (mb_strtolower($existente['correo']) === $correoNormalizado) {
                return ['ok' => false, 'mensaje' => 'Ese correo electrónico ya está registrado.', 'usuario' => null];
            }
        }

        $nuevoId = empty($_SESSION['usuarios']) ? 1 : (max(array_column($_SESSION['usuarios'], 'id')) + 1);
        $nuevoUsuario = [
            'id' => $nuevoId,
            'nombre' => $nombreLimpio,
            'usuario' => $handle,
            'correo' => $correoNormalizado,
            'password' => $hash,
            'comunidad' => 'Clan Uchiha',
            'rol' => 'Miembro',
            'estado' => 'Activo',
        ];
        $_SESSION['usuarios'][] = $nuevoUsuario;

        $usuarioSeguro = $nuevoUsuario;
        unset($usuarioSeguro['password']);

        return ['ok' => true, 'mensaje' => 'Cuenta creada correctamente.', 'usuario' => $usuarioSeguro];
    }

    /**
     * Lista los grupos publicados filtrados opcionalmente por anime/comunidad y término de búsqueda.
     */
    public function obtenerGrupos(string $comunidad = '', string $busqueda = ''): array
    {
        if ($this->db !== null) {
            $sql = 'SELECT id, anime, nombre_grupo, enlace, descripcion, autor, miembros FROM grupos WHERE 1=1';
            $params = [];

            if (trim($comunidad) !== '') {
                $sql .= ' AND LOWER(anime) = :comunidad';
                $params[':comunidad'] = mb_strtolower(trim($comunidad));
            }
            if (trim($busqueda) !== '') {
                $termino = '%' . mb_strtolower(trim($busqueda)) . '%';
                $sql .= ' AND (LOWER(anime) LIKE :q1 OR LOWER(nombre_grupo) LIKE :q2 OR LOWER(descripcion) LIKE :q3)';
                $params[':q1'] = $termino;
                $params[':q2'] = $termino;
                $params[':q3'] = $termino;
            }

            $sql .= ' ORDER BY id DESC';
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        }

        $grupos = $_SESSION['grupos'] ?? [];
        $comunidadFiltro = mb_strtolower(trim($comunidad));
        $textoFiltro = mb_strtolower(trim($busqueda));

        return array_values(array_filter($grupos, static function (array $grupo) use ($comunidadFiltro, $textoFiltro): bool {
            if ($comunidadFiltro !== '' && mb_strtolower($grupo['anime']) !== $comunidadFiltro) {
                return false;
            }
            if ($textoFiltro !== '') {
                $contenido = mb_strtolower($grupo['anime'] . ' ' . $grupo['nombre_grupo'] . ' ' . $grupo['descripcion']);
                return str_contains($contenido, $textoFiltro);
            }
            return true;
        }));
    }

    /**
     * Agrega un nuevo grupo de WhatsApp.
     */
    public function agregarGrupo(string $anime, string $nombreGrupo, string $enlace, string $descripcion, string $autor): void
    {
        $animeLimpio = trim($anime);
        $nombreLimpio = trim($nombreGrupo);
        $enlaceLimpio = trim($enlace);
        $descripcionLimpia = trim($descripcion);

        if ($this->db !== null) {
            $stmt = $this->db->prepare(
                'INSERT INTO grupos (anime, nombre_grupo, enlace, descripcion, autor, miembros) VALUES (:anime, :nombre_grupo, :enlace, :descripcion, :autor, 1)'
            );
            $stmt->execute([
                ':anime' => $animeLimpio,
                ':nombre_grupo' => $nombreLimpio,
                ':enlace' => $enlaceLimpio,
                ':descripcion' => $descripcionLimpia,
                ':autor' => $autor,
            ]);
            return;
        }

        $nuevoId = empty($_SESSION['grupos']) ? 1 : (max(array_column($_SESSION['grupos'], 'id')) + 1);
        array_unshift($_SESSION['grupos'], [
            'id' => $nuevoId,
            'anime' => $animeLimpio,
            'nombre_grupo' => $nombreLimpio,
            'enlace' => $enlaceLimpio,
            'descripcion' => $descripcionLimpia,
            'autor' => $autor,
            'miembros' => 1,
        ]);
    }

    /**
     * Retorna usuarios filtrados opcionalmente por comunidad.
     */
    public function obtenerUsuarios(string $comunidad = ''): array
    {
        $comunidadFiltro = mb_strtolower(trim($comunidad));

        if ($this->db !== null) {
            $sql = "SELECT id, nombre, usuario, correo, comunidad, rol, estado FROM usuarios WHERE rol <> 'Administrador'";
            $params = [];
            if ($comunidadFiltro !== '') {
                $sql .= ' AND LOWER(comunidad) = :comunidad';
                $params[':comunidad'] = $comunidadFiltro;
            }
            $sql .= ' ORDER BY id ASC';
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        }

        $usuarios = $_SESSION['usuarios'] ?? [];
        $resultado = [];
        foreach ($usuarios as $usuario) {
            if ($usuario['rol'] === 'Administrador') {
                continue;
            }
            if ($comunidadFiltro !== '' && mb_strtolower($usuario['comunidad']) !== $comunidadFiltro) {
                continue;
            }
            unset($usuario['password']);
            $resultado[] = $usuario;
        }
        return $resultado;
    }

    /**
     * Cambia el estado de un usuario ('Activo' o 'Silenciado').
     */
    public function cambiarEstadoUsuario(int $id, string $nuevoEstado): void
    {
        if (!in_array($nuevoEstado, ['Activo', 'Silenciado'], true)) {
            return;
        }

        if ($this->db !== null) {
            $stmt = $this->db->prepare('UPDATE usuarios SET estado = :estado WHERE id = :id');
            $stmt->execute([':estado' => $nuevoEstado, ':id' => $id]);
            return;
        }

        foreach ($_SESSION['usuarios'] as &$usuario) {
            if ((int) $usuario['id'] === $id) {
                $usuario['estado'] = $nuevoEstado;
                break;
            }
        }
        unset($usuario);
    }

    /**
     * Elimina un usuario por su ID.
     */
    public function eliminarUsuario(int $id): void
    {
        if ($this->db !== null) {
            $stmt = $this->db->prepare("DELETE FROM usuarios WHERE id = :id AND rol <> 'Administrador'");
            $stmt->execute([':id' => $id]);
            return;
        }

        $_SESSION['usuarios'] = array_values(array_filter(
            $_SESSION['usuarios'],
            static fn(array $usuario): bool => (int) $usuario['id'] !== $id
        ));
    }

    /**
     * Retorna la lista de reportes.
     */
    public function obtenerReportes(): array
    {
        if ($this->db !== null) {
            $stmt = $this->db->query('SELECT id, usuario, comunidad, motivo, estado FROM reportes ORDER BY id DESC');
            return $stmt->fetchAll();
        }

        return $_SESSION['reportes'] ?? [];
    }

    /**
     * Marca un reporte como atendido.
     */
    public function resolverReporte(int $id): void
    {
        if ($this->db !== null) {
            $stmt = $this->db->prepare("UPDATE reportes SET estado = 'Resuelto' WHERE id = :id");
            $stmt->execute([':id' => $id]);
            return;
        }

        foreach ($_SESSION['reportes'] as &$reporte) {
            if ((int) $reporte['id'] === $id) {
                $reporte['estado'] = 'Resuelto';
                break;
            }
        }
        unset($reporte);
    }
}
