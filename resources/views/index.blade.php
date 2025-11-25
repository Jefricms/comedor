<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Comedor - Inicio</title>
  <link rel="stylesheet" href="css/styles-index.css">
  @vite(['resources/css/app.css', 'resources/js/app.js']) 
</head>
<body>
  <div class="container">
    <header class="navbar">
      <div class="logo">
        <img src="assets/logo.png" alt="logo" class="logo-img" onerror="this.style.display='none'">
        <div>
          <div class="title">Ali Data</div>
          <div style="font-size:12px; opacity:0.9">Gestión y transparencia</div>
        </div>
      </div>

      <!-- Botón hamburguesa (ahora a la derecha) -->
      <button id="menu-toggle" class="menu-toggle" aria-controls="main-menu" aria-expanded="false">
        <span class="bar"></span>
        <span class="bar"></span>
        <span class="bar"></span>
      </button>

      <!-- Menú (corregidos: eliminada la extensión .html) -->
      <nav id="main-menu" class="menu" aria-hidden="true">
        <a class="menu-item active" href="/">Inicio</a>
        <a class="menu-item" href="/beneficiarios">Beneficiarios</a>
        <a class="menu-item" href="/donaciones">Donaciones</a>
        <a class="menu-item" href="/reportes">Reportes</a>
        <a class="menu-item" href="/registro">Registro</a>
        <a class="menu-item" href="/logout">Cerrar sesión</a>
      </nav>

      <!-- Overlay para cerrar menú -->
      <div id="menu-overlay" class="menu-overlay"></div>
    </header>

    <!-- Overlay para cerrar menú -->
    <div id="menu-overlay" class="menu-overlay"></div>

    <section class="header-hero" role="banner">
      <div class="hero-content">
        <h1 style="margin:0 0 6px 0; font-size:28px;">Bienvenido al panel del Comedor</h1>
        <p style="margin:0 0 14px 0;">Alidata es una página web diseñada para apoyar la gestión de los comedores públicos en Arequipa.
  Permite registrar y administrar información clave como datos de beneficiarios, menús diarios, control
  de asistencia, inventario de insumos y reportes de atención. Su objetivo es optimizar la organización,
  transparencia y eficiencia en el funcionamiento de los comedores públicos de la región.</p>

        <div class="hero-cards">
          <div class="card">
            <small>Asistencias hoy</small>
            <h2 id="card-asistencias">0</h2>
          </div>
          <div class="card">
            <small>Productos en stock</small>
            <h2 id="card-productos">0</h2>
          </div>
          <div class="card">
            <small>Donaciones (último)</small>
            <h2 id="card-donacion">—</h2>
          </div>
        </div>
      </div>
    </section>

    <section style="margin-top:20px;">
      <div class="card" style="display:flex; flex-direction:row; gap:12px; align-items:center;">
        <div style="flex:1">
          <h3 style="margin:0 0 6px 0;">Acciones rápidas</h3>
          <p style="margin:0; color:var(--muted)">Agregar beneficiario, registrar ingreso de alimentos o marcar entrega.</p>
        </div>
        <div style="display:flex; gap:8px;">
          <!-- Corregidos: eliminada la extensión .html y agregada la barra inicial / -->
          <a href="/beneficiarios" class="btn btn-primary">Beneficiarios</a>
          <a href="/productos" class="btn btn-ghost">Productos</a>
          <a href="/entregas" class="btn btn-primary">Entregas</a>
        </div>
      </div>
    </section>

    <footer class="footer">
      Desarrollado para Comedores Populares — Presentación demo
    </footer>
  </div>

  <script src="js/script-index.js"></script>
</body>