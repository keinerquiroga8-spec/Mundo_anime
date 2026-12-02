<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mundo Anime - Inicio</title>
  <!-- Aquí conecto esta página con los estilos generales del sitio. -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
  <header class="container py-4 d-flex align-items-center justify-content-between gap-2">
    <img src="assets/img/cuervo.png" alt="Cuervo" class="header-logo">
    <h1 class="titulo-anime display-5 display-md-4 m-0 text-center">MUNDO ANIME</h1>
    <div class="header-spacer"></div>
  </header>
  <main class="container my-3 my-md-4">
    <div class="card-crema hero-card p-4 p-md-5">
      <div class="row align-items-center">
        <div class="col-md-7 ps-md-4">
          <span class="pill-tema mb-3">
            <i class="bi bi-whatsapp"></i> Comunidades • WhatsApp • Anime
          </span>
          <h2 class="display-4 fw-bold hero-titulo mb-3">
            El lado salvaje<br>del mundo anime.
          </h2>
          <p class="text-muted fs-6 mb-4" style="max-width: 460px;">
            Descubre grupos activos de tus series favoritas, conoce otros fans y comparte tu propia comunidad en segundos.
          </p>
          <div class="d-flex flex-wrap gap-3">
            <a href="index.php?vista=registro" class="btn btn-anime-dark rounded-pill px-4 py-2">
              <i class="bi bi-person-plus"></i> Crear cuenta
            </a>
            <a href="index.php?vista=login" class="btn btn-anime-outline rounded-pill px-4 py-2">
              <i class="bi bi-box-arrow-in-right"></i> Iniciar sesión
            </a>
          </div>
        </div>
        <div class="col-md-5 text-center mt-4 mt-md-0">
          <div class="hero-ilustracion-wrap">
            <img src="assets/img/zoro.png" alt="Zoro" class="img-fluid hero-ilustracion">
          </div>
        </div>
      </div>
    </div>
  </main>
  <footer class="container text-center py-3 footer-anime">
    Mundo Anime &bull; Comunidades de Fans
  </footer>
  <script src="assets/fondo.js" defer></script>
</body>
</html>
