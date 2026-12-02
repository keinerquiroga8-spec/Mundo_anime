<?php
// Aquí preparo los filtros principales y las listas del panel.
$filtro = isset($_GET['filtro']) ? trim((string) $_GET['filtro']) : 'usuarios';
$comunidadesSidebar = ['Clan Uchiha', 'Dragon Ball', 'One Piece', 'Pokémon'];
$todosUsuarios = $modelo->obtenerUsuarios();
$usuariosMostrados = in_array($filtro, $comunidadesSidebar, true)
    ? $modelo->obtenerUsuarios($filtro)
    : $todosUsuarios;
$gruposTotales = $modelo->obtenerGrupos();
$reportes = $modelo->obtenerReportes();
$reportesPendientes = array_filter($reportes, static fn(array $r): bool => $r['estado'] === 'Pendiente');
$obtenerIniciales = static function (string $nombre): string {
    $partes = preg_split('/\s+/', trim($nombre)) ?: [];
    $iniciales = '';
    foreach (array_slice($partes, 0, 2) as $parte) {
        $iniciales .= mb_strtoupper(mb_substr($parte, 0, 1));
    }
    return $iniciales !== '' ? $iniciales : 'MA';
};
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Administración - Mundo Anime</title>
  <!-- Aquí conecto el panel con los estilos y símbolos compartidos. -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
  <div class="container-fluid flex-grow-1">
    <div class="row">
      <aside class="col-md-3 col-lg-2 sidebar-admin p-4 d-flex flex-column justify-content-between">
        <div>
          <a href="index.php?vista=inicio" class="text-decoration-none text-reset">
            <h4 class="titulo-anime mb-0">MUNDO ANIME</h4>
          </a>
          <small class="text-muted text-uppercase d-block mb-4">Administración</small>
          <ul class="nav flex-column gap-2">
            <li class="nav-item">
              <a href="index.php?vista=admin&filtro=usuarios" class="btn w-100 text-start justify-content-start rounded-3 <?= $filtro === 'usuarios' ? 'btn-anime-dark' : 'btn-anime-outline' ?>">
                <i class="bi bi-people"></i> Usuarios
              </a>
            </li>
            <li class="nav-item mt-3 fw-bold small text-uppercase text-muted">Comunidades</li>
            <?php foreach ($comunidadesSidebar as $comunidad): ?>
              <li class="nav-item">
                <a href="index.php?vista=admin&filtro=<?= urlencode($comunidad) ?>" class="nav-link <?= $filtro === $comunidad ? 'active-filtro' : '' ?>">
                  <i class="bi bi-chat-square-text me-1"></i> <?= htmlspecialchars($comunidad, ENT_QUOTES, 'UTF-8') ?>
                </a>
              </li>
            <?php endforeach; ?>
            <li class="nav-item mt-3 d-flex justify-content-between align-items-center gap-2">
              <a href="index.php?vista=admin&filtro=reportes" class="nav-link fw-bold flex-grow-1 <?= $filtro === 'reportes' ? 'active-filtro' : '' ?>">
                <i class="bi bi-flag me-1"></i> Reportes
              </a>
              <span class="badge bg-secondary rounded-pill"><?= count($reportesPendientes) ?></span>
            </li>
          </ul>
        </div>
        <div class="border-top pt-3 mt-4">
          <small class="d-block mb-2">
            <?php if ($modelo->estaConectado()): ?>
              <span class="badge rounded-pill bg-success-subtle text-success">
                <i class="bi bi-database-check"></i> MySQL: mundo_anime
              </span>
            <?php else: ?>
              <span class="badge rounded-pill bg-warning-subtle text-warning">
                <i class="bi bi-database-exclamation"></i> Modo sesión
              </span>
            <?php endif; ?>
          </small>
          <small class="text-muted d-block mb-2">Sesión de administrador</small>
          <a href="index.php?vista=logout" class="text-decoration-none text-dark fw-bold d-inline-flex align-items-center gap-1">
            <i class="bi bi-box-arrow-left"></i> Salir
          </a>
        </div>
      </aside>
      <main class="col-md-9 col-lg-10 p-4 p-md-5">
        <small class="text-uppercase text-muted fw-bold">Mundo Anime / Administración</small>
        <h2 class="fw-bold mb-1">Panel de Administración</h2>
        <p class="text-muted mb-4">Gestiona tu comunidad, cuida su universo.</p>
        <?php if (!empty($flash)): ?>
          <div class="alert alert-<?= htmlspecialchars($flash['tipo'], ENT_QUOTES, 'UTF-8') ?> py-2 small rounded-3" role="alert">
            <?= htmlspecialchars($flash['texto'], ENT_QUOTES, 'UTF-8') ?>
          </div>
        <?php endif; ?>
        <div class="row g-3 mb-4">
          <div class="col-md-4">
            <div class="card-crema kpi-card p-4 d-flex justify-content-between align-items-start">
              <div>
                <small class="text-muted">Usuarios Registrados</small>
                <h2 class="fw-bold my-1"><?= count($todosUsuarios) ?></h2>
                <small class="text-success fw-semibold">Comunidad activa</small>
              </div>
              <span class="kpi-icono"><i class="bi bi-people-fill"></i></span>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card-crema kpi-card p-4 d-flex justify-content-between align-items-start">
              <div>
                <small class="text-muted">Grupos de Chat</small>
                <h2 class="fw-bold my-1"><?= count($gruposTotales) ?></h2>
                <small class="text-muted">En <?= count($comunidadesSidebar) ?> comunidades</small>
              </div>
              <span class="kpi-icono"><i class="bi bi-whatsapp"></i></span>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card-crema kpi-card p-4 d-flex justify-content-between align-items-start">
              <div>
                <small class="text-muted">Reportes Pendientes</small>
                <h2 class="fw-bold my-1"><?= count($reportesPendientes) ?></h2>
                <small class="text-warning fw-semibold">
                  <?= count($reportesPendientes) > 0 ? 'Requieren revisión' : 'Todo al día' ?>
                </small>
              </div>
              <span class="kpi-icono"><i class="bi bi-shield-exclamation"></i></span>
            </div>
          </div>
        </div>
        <?php if ($filtro === 'reportes'): ?>
          <div class="card-crema p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <div>
                <h5 class="fw-bold mb-0">Reportes de la comunidad</h5>
                <small class="text-muted">Revisa y resuelve incidentes reportados.</small>
              </div>
              <small class="text-muted"><?= count($reportes) ?> reportes</small>
            </div>
            <div class="table-responsive">
              <table class="table align-middle">
                <thead>
                  <tr class="text-muted">
                    <th>Usuario</th>
                    <th>Comunidad</th>
                    <th>Motivo</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($reportes as $reporte): ?>
                    <tr>
                      <td><strong><?= htmlspecialchars($reporte['usuario'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                      <td><?= htmlspecialchars($reporte['comunidad'], ENT_QUOTES, 'UTF-8') ?></td>
                      <td><?= htmlspecialchars($reporte['motivo'], ENT_QUOTES, 'UTF-8') ?></td>
                      <td>
                        <?php if ($reporte['estado'] === 'Pendiente'): ?>
                          <span class="badge rounded-pill bg-warning-subtle text-warning">Pendiente</span>
                        <?php else: ?>
                          <span class="badge rounded-pill bg-success-subtle text-success">Resuelto</span>
                        <?php endif; ?>
                      </td>
                      <td>
                        <?php if ($reporte['estado'] === 'Pendiente'): ?>
                          <form action="index.php?vista=admin" method="POST" class="d-inline">
                            <input type="hidden" name="accion" value="admin_accion">
                            <input type="hidden" name="tipo" value="resolver_reporte">
                            <input type="hidden" name="id" value="<?= (int) $reporte['id'] ?>">
                            <input type="hidden" name="filtro" value="reportes">
                            <button type="submit" class="btn btn-anime-dark btn-sm rounded-2">
                              <i class="bi bi-check2-circle"></i> Marcar resuelto
                            </button>
                          </form>
                        <?php else: ?>
                          <small class="text-muted"><i class="bi bi-check-all"></i> Atendido</small>
                        <?php endif; ?>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        <?php else: ?>
          <div class="card-crema p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <div>
                <h5 class="fw-bold mb-0">
                  Gestión de miembros
                  <?= in_array($filtro, $comunidadesSidebar, true) ? '— ' . htmlspecialchars($filtro, ENT_QUOTES, 'UTF-8') : '' ?>
                </h5>
                <small class="text-muted">Administra roles y modera la comunidad.</small>
              </div>
              <small class="text-muted"><?= count($usuariosMostrados) ?> miembros</small>
            </div>
            <div class="table-responsive">
              <table class="table align-middle">
                <thead>
                  <tr class="text-muted">
                    <th>Usuario</th>
                    <th>Comunidad</th>
                    <th>Rol</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (empty($usuariosMostrados)): ?>
                    <tr>
                      <td colspan="5" class="text-center text-muted py-4">No hay miembros en esta comunidad.</td>
                    </tr>
                  <?php else: ?>
                    <?php foreach ($usuariosMostrados as $miembro): ?>
                      <tr>
                        <td>
                          <div class="d-flex align-items-center gap-2">
                            <span class="avatar-inicial"><?= htmlspecialchars($obtenerIniciales($miembro['nombre']), ENT_QUOTES, 'UTF-8') ?></span>
                            <div>
                              <strong><?= htmlspecialchars($miembro['nombre'], ENT_QUOTES, 'UTF-8') ?></strong><br>
                              <small class="text-muted"><?= htmlspecialchars($miembro['usuario'], ENT_QUOTES, 'UTF-8') ?></small>
                            </div>
                          </div>
                        </td>
                        <td><?= htmlspecialchars($miembro['comunidad'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($miembro['rol'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                          <?php if ($miembro['estado'] === 'Activo'): ?>
                            <span class="badge rounded-pill bg-success-subtle text-success">Activo</span>
                          <?php else: ?>
                            <span class="badge rounded-pill bg-warning-subtle text-warning">Silenciado</span>
                          <?php endif; ?>
                        </td>
                        <td>
                          <div class="d-flex flex-wrap gap-1">
                            <form action="index.php?vista=admin" method="POST" class="d-inline">
                              <input type="hidden" name="accion" value="admin_accion">
                              <input type="hidden" name="tipo" value="<?= $miembro['estado'] === 'Activo' ? 'silenciar' : 'reactivar' ?>">
                              <input type="hidden" name="id" value="<?= (int) $miembro['id'] ?>">
                              <input type="hidden" name="filtro" value="<?= htmlspecialchars($filtro, ENT_QUOTES, 'UTF-8') ?>">
                              <button type="submit" class="btn btn-anime-dark btn-sm rounded-2">
                                <?= $miembro['estado'] === 'Activo' ? 'Silenciar' : 'Reactivar' ?>
                              </button>
                            </form>
                            <form action="index.php?vista=admin" method="POST" class="d-inline">
                              <input type="hidden" name="accion" value="admin_accion">
                              <input type="hidden" name="tipo" value="eliminar">
                              <input type="hidden" name="id" value="<?= (int) $miembro['id'] ?>">
                              <input type="hidden" name="filtro" value="<?= htmlspecialchars($filtro, ENT_QUOTES, 'UTF-8') ?>">
                              <button type="submit" class="btn btn-anime-outline btn-sm rounded-2">Eliminar</button>
                            </form>
                          </div>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        <?php endif; ?>
      </main>
    </div>
  </div>
  <script src="assets/fondo.js" defer></script>
</body>
</html>
