<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Crear Cuenta - Mundo Anime</title>
  <!-- Aquí conecto el registro con los estilos generales del sitio. -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
  <header class="container py-4 d-flex align-items-center justify-content-between gap-2">
    <img src="assets/img/cuervo.png" alt="Cuervo" class="header-logo">
    <a href="index.php?vista=inicio" class="text-decoration-none text-reset">
      <h1 class="titulo-anime display-5 display-md-4 m-0 text-center">MUNDO ANIME</h1>
    </a>
    <img src="assets/img/sapo.png" alt="Sapo" class="header-logo">
  </header>
  <main class="container my-2">
    <div class="pergamino-box">
      <h2 class="fw-bold mb-1">Crea tu cuenta</h2>
      <p class="text-muted small mb-4">Tu aventura en Mundo Anime empieza aquí.</p>
      <?php if (!empty($flash)): ?>
        <div class="alert alert-<?= htmlspecialchars($flash['tipo'], ENT_QUOTES, 'UTF-8') ?> py-2 small rounded-3" role="alert">
          <?= htmlspecialchars($flash['texto'], ENT_QUOTES, 'UTF-8') ?>
        </div>
      <?php endif; ?>
      <form action="index.php?vista=registro" method="POST">
        <input type="hidden" name="accion" value="registro">
        <div class="mb-3">
          <label for="reg-nombre" class="form-label fw-semibold">Nombre</label>
          <input id="reg-nombre" type="text" name="nombre" class="form-control input-pergamino" placeholder="Tu nombre ninja" required>
        </div>
        <div class="mb-3">
          <label for="reg-correo" class="form-label fw-semibold">Correo electrónico</label>
          <input id="reg-correo" type="email" name="correo" class="form-control input-pergamino" placeholder="nombre@correo.com" required>
        </div>
        <div class="mb-4">
          <label for="reg-password" class="form-label fw-semibold">Contraseña</label>
          <input id="reg-password" type="password" name="password" class="form-control input-pergamino" placeholder="Crea una contraseña" minlength="8" required>
          <div class="form-text">Usa al menos 8 caracteres.</div>
        </div>
        <button type="submit" class="btn btn-anime-dark w-100 rounded-3 mb-3">
          <i class="bi bi-person-plus"></i> Crear cuenta
        </button>
        <div class="text-center">
          <small class="text-muted">¿Ya tienes cuenta? </small>
          <a href="index.php?vista=login" class="text-dark fw-bold text-decoration-none small">Inicia sesión</a>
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
