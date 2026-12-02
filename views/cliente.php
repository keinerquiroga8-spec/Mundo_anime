<?php 
// Aquí preparo los filtros principales antes de mostrar los grupos.
$comunidadSeleccionada = isset($_GET['comunidad']) ? trim((string) $_GET['comunidad']) : '';
$busqueda = isset($_GET['buscar']) ? trim((string) $_GET['buscar']) : '';
$todosLosGrupos = $modelo->obtenerGrupos();
$gruposFiltrados = $modelo->obtenerGrupos($comunidadSeleccionada, $busqueda);
$comunidadesDisponibles = []; 
foreach ($todosLosGrupos as $g) {
    if (!in_array($g['anime'], $comunidadesDisponibles, true)) {
        $comunidadesDisponibles[] = $g['anime'];
    }
}
$usuarioActual = $_SESSION['usuario_actual'] ?? null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Grupos y Comunidades - Mundo Anime</title>
  <!-- Aquí conecto esta página con los estilos generales y los símbolos. -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
  <header class="container py-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div class="d-flex align-items-center gap-3">
      <a href="index.php?vista=inicio" class="text-decoration-none">
        <img src="assets/img/cuervo.png" alt="Cuervo" class="header-logo" style="width: 82px;">
      </a>
      <div>
        <h1 class="titulo-anime h2 m-0">MUNDO ANIME</h1>
        <?php if ($usuarioActual !== null): ?>
          <small class="text-muted">
            <i class="bi bi-person-check"></i> Hola, <strong><?= htmlspecialchars($usuarioActual['nombre'], ENT_QUOTES, 'UTF-8') ?></strong>
          </small>
        <?php else: ?>
          <small class="text-muted">Comunidades de WhatsApp</small>
        <?php endif; ?>
      </div>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
      <a href="index.php?vista=publicar" class="btn btn-anime-dark rounded-pill px-4 py-2">
        <i class="bi bi-plus-circle"></i> Publicar grupo
      </a>
      <?php if ($usuarioActual !== null): ?>
        <a href="index.php?vista=logout" class="btn btn-anime-outline rounded-pill px-4 py-2">
          <i class="bi bi-box-arrow-right"></i> Cerrar sesión
        </a>
      <?php else: ?>
        <a href="index.php?vista=login" class="btn btn-anime-outline rounded-pill px-4 py-2">
          <i class="bi bi-box-arrow-in-right"></i> Iniciar sesión
        </a>
      <?php endif; ?>
    </div>
  </header>
  <main class="container pb-5">
    <?php if (!empty($flash)): ?>
      <div class="alert alert-<?= htmlspecialchars($flash['tipo'], ENT_QUOTES, 'UTF-8') ?> rounded-4 shadow-sm" role="alert">
        <?= htmlspecialchars($flash['texto'], ENT_QUOTES, 'UTF-8') ?>
      </div>
    <?php endif; ?>
    <section class="card-crema p-4 mb-4">
      <div class="row g-3 align-items-center">
        <div class="col-lg-6">
          <span class="pill-tema mb-2"><i class="bi bi-stars"></i> Directorio Activo</span>
          <h2 class="fw-bold mb-1">Explora grupos de anime</h2>
          <p class="text-muted mb-0">Únete a comunidades activas o comparte tu propio grupo de WhatsApp.</p>
        </div>
        <div class="col-lg-6">
          <form action="index.php" method="GET" class="d-flex gap-2">
            <input type="hidden" name="vista" value="cliente">
            <?php if ($comunidadSeleccionada !== ''): ?>
              <input type="hidden" name="comunidad" value="<?= htmlspecialchars($comunidadSeleccionada, ENT_QUOTES, 'UTF-8') ?>">
            <?php endif; ?>
            <input type="search" name="buscar" value="<?= htmlspecialchars($busqueda, ENT_QUOTES, 'UTF-8') ?>" class="form-control input-pergamino" placeholder="Buscar por anime o nombre del grupo...">
            <button type="submit" class="btn btn-anime-dark rounded-3 px-4">
              <i class="bi bi-search"></i> Buscar
            </button>
          </form>
        </div>
      </div>
      <div class="d-flex flex-wrap gap-2 mt-3 pt-3 border-top">
        <a href="index.php?vista=cliente" class="btn btn-sm rounded-pill <?= $comunidadSeleccionada === '' ? 'btn-anime-dark' : 'btn-anime-outline' ?>">
          Todas (<?= count($todosLosGrupos) ?>)
        </a>
        <?php foreach ($comunidadesDisponibles as $comunidad): ?>
          <?php $activa = mb_strtolower($comunidadSeleccionada) === mb_strtolower($comunidad); ?>
          <a href="index.php?vista=cliente&comunidad=<?= urlencode($comunidad) ?>" class="btn btn-sm rounded-pill <?= $activa ? 'btn-anime-dark' : 'btn-anime-outline' ?>">
            <?= htmlspecialchars($comunidad, ENT_QUOTES, 'UTF-8') ?>
          </a>
        <?php endforeach; ?>
      </div>
    </section>
    <?php if (empty($gruposFiltrados)): ?>
      <div class="card-crema p-5 text-center">
        <i class="bi bi-compass display-4 text-muted mb-3 d-block"></i>
        <h4 class="fw-bold mb-2">No encontramos grupos con ese filtro</h4>
        <p class="text-muted mb-4">Prueba con otra búsqueda o sé el primero en publicar un grupo para este anime.</p>
        <div class="d-flex justify-content-center gap-2">
          <a href="index.php?vista=cliente" class="btn btn-anime-outline rounded-pill px-4 py-2">Ver todos</a>
          <a href="index.php?vista=publicar" class="btn btn-anime-dark rounded-pill px-4 py-2">Publicar grupo</a>
        </div>
      </div>
    <?php else: ?>
      <div class="row g-4">
        <?php foreach ($gruposFiltrados as $grupo): ?>
          <div class="col-md-6 col-lg-4">
            <article class="card-crema grupo-card p-4 h-100 d-flex flex-column justify-content-between">
              <div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <span class="badge badge-anime rounded-pill px-3 py-2">
                    <?= htmlspecialchars($grupo['anime'], ENT_QUOTES, 'UTF-8') ?>
                  </span>
                  <small class="text-muted fw-semibold">
                    <i class="bi bi-people-fill"></i> <?= (int) $grupo['miembros'] ?>
                  </small>
                </div>
                <h5 class="fw-bold mb-2"><?= htmlspecialchars($grupo['nombre_grupo'], ENT_QUOTES, 'UTF-8') ?></h5>
                <p class="text-muted small mb-3"><?= htmlspecialchars($grupo['descripcion'], ENT_QUOTES, 'UTF-8') ?></p>
              </div>
              <div class="pt-3 border-top d-flex align-items-center justify-content-between gap-2">
                <small class="text-muted">Por <?= htmlspecialchars($grupo['autor'], ENT_QUOTES, 'UTF-8') ?></small>
                <a href="<?= htmlspecialchars($grupo['enlace'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-anime-dark btn-sm rounded-pill">
                  <i class="bi bi-whatsapp"></i> Unirse
                </a>
              </div>
            </article>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </main>
  <footer class="container text-center py-3 footer-anime">
    Mundo Anime &bull; Comunidades de Fans
  </footer>
  <script src="assets/fondo.js" defer></script>
</body>
</html>
