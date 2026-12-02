<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Iniciar Sesión - Mundo Anime</title>
  <!-- Aquí conecto el formulario con los estilos generales del sitio. -->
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
      <h2 class="fw-bold mb-1">Inicia sesión</h2>
      <p class="text-muted small mb-4">Ingresa tus credenciales ninja para continuar.</p>
      <?php if (!empty($flash)): ?>
        <div class="alert alert-<?= htmlspecialchars($flash['tipo'], ENT_QUOTES, 'UTF-8') ?> py-2 small rounded-3" role="alert">
          <?= htmlspecialchars($flash['texto'], ENT_QUOTES, 'UTF-8') ?>
        </div>
      <?php endif; ?>
      <form action="index.php?vista=login" method="POST">
        <input type="hidden" name="accion" value="login">
        <div class="mb-3">
          <label for="login-correo" class="form-label fw-semibold">Correo electrónico</label>
          <input id="login-correo" type="email" name="correo" class="form-control input-pergamino" placeholder="nombre@correo.com" required>
        </div>
        <div class="mb-4">
          <label for="login-password" class="form-label fw-semibold">Contraseña</label>
          <input id="login-password" type="password" name="password" class="form-control input-pergamino" placeholder="Tu contraseña" required>
        </div>
        <button type="submit" class="btn btn-anime-dark w-100 rounded-3 mb-3">
          <i class="bi bi-box-arrow-in-right"></i> Entrar
        </button>
        <div class="text-center mb-2">
          <small class="text-muted">¿Aún no tienes cuenta? </small>
          <a href="index.php?vista=registro" class="text-dark fw-bold text-decoration-none small">Regístrate aquí</a>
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
