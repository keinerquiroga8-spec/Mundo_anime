<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Publicar Grupo - Mundo Anime</title>
  <!-- Aquí conecto el formulario de publicación con los estilos generales. -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
  <header class="container py-4 d-flex align-items-center justify-content-between gap-2">
    <img src="assets/img/cuervo.png" alt="Cuervo Izquierda" class="header-logo">
    <a href="index.php?vista=cliente" class="text-decoration-none text-reset">
      <h1 class="titulo-anime display-5 display-md-4 m-0 text-center">MUNDO ANIME</h1>
    </a>
    <img src="assets/img/cuervo.png" alt="Cuervo Derecha" class="header-logo" style="transform: scaleX(-1);">
  </header>
  <main class="container my-2">
    <div class="pergamino-box">
      <h2 class="fw-bold mb-1">Publica tu grupo</h2>
      <p class="text-muted small mb-3">Comparte tu comunidad de WhatsApp con otros fans del anime.</p>
      <?php if (!empty($flash)): ?>
        <div class="alert alert-<?= htmlspecialchars($flash['tipo'], ENT_QUOTES, 'UTF-8') ?> py-2 small rounded-3" role="alert">
          <?= htmlspecialchars($flash['texto'], ENT_QUOTES, 'UTF-8') ?>
        </div>
      <?php endif; ?>
      <form action="index.php?vista=publicar" method="POST">
        <input type="hidden" name="accion" value="publicar">
        <div class="mb-3">
          <label for="pub-anime" class="form-label fw-semibold">Anime</label>
          <input id="pub-anime" type="text" name="anime" list="animes-sugeridos" class="form-control input-pergamino" placeholder="Selecciona o escribe el anime (Ej. Naruto, One Piece)" required>
          <datalist id="animes-sugeridos">
            <option value="Clan Uchiha">
            <option value="Dragon Ball">
            <option value="One Piece">
            <option value="Pokémon">
            <option value="Naruto">
          </datalist>
        </div>
        <div class="mb-3">
          <label for="pub-nombre" class="form-label fw-semibold">Nombre del grupo</label>
          <input id="pub-nombre" type="text" name="nombre_grupo" class="form-control input-pergamino" placeholder="Ej. Fanáticos de Kurama y las Bestias con Cola" required>
        </div>
        <div class="mb-3">
          <label for="pub-enlace" class="form-label fw-semibold">Enlace de WhatsApp</label>
          <input id="pub-enlace" type="url" name="enlace" class="form-control input-pergamino" placeholder="https://chat.whatsapp.com/..." required>
        </div>
        <div class="mb-4">
          <label for="pub-desc" class="form-label fw-semibold">Descripción breve</label>
          <textarea id="pub-desc" name="descripcion" rows="3" class="form-control input-pergamino" placeholder="Cuéntales de qué trata tu grupo..." required></textarea>
        </div>
        <button type="submit" class="btn btn-anime-dark w-100 rounded-3 mb-3">
          <i class="bi bi-send"></i> Publicar grupo
        </button>
        <div class="text-center">
          <a href="index.php?vista=cliente" class="text-decoration-none text-dark small fw-semibold">
            <i class="bi bi-arrow-left"></i> Volver a grupos
          </a>
        </div>
      </form>
    </div>
  </main>
  <footer class="container text-center py-3 footer-anime">
    Mundo Anime &bull; Comunidades de Fans
  </footer>
  <script src="assets/fondo.js" defer></script>
</body>
</html>
