<!doctype>
 lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Salir</title>
  <link rel="stylesheet" href="css/styles-index.css">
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

  <!-- Botón hamburguesa -->
  <button id="menu-toggle" class="menu-toggle" aria-controls="main-menu" aria-expanded="false">
    <span class="bar"></span>
    <span class="bar"></span>
    <span class="bar"></span>
  </button>

  <!-- Menú lateral -->
  <nav id="main-menu" class="menu" aria-hidden="true">
    <a class="menu-item" href="/">Inicio</a>
    <a class="menu-item" href="beneficiarios">Beneficiarios</a>
    <a class="menu-item" href="donaciones">Donaciones</a>
    <a class="menu-item" href="entregas">Entregas</a>
    <a class="menu-item" href="reportes">Reportes</a>
    <a class="menu-item" href="/registro">registro</a>
    <a class="menu-item" href="logout">Cerrar sesión</a>
  </nav>

  <!-- Overlay -->
  <div id="menu-overlay" class="menu-overlay"></div>
</header>


    <main class="container">
      <div class="card" style="text-align:center;">
        <h2>Has cerrado sesión</h2>
        <p>Gracias por usar el sistema. Si deseas volver a ingresar, haz clic en iniciar.</p>
        <div style="margin-top:12px;">
          <a href="index" class="btn btn-primary">Ir al inicio</a>
        </div>
      </div>
    </main>
  </div>

  <script src="js/script-logout.js"></script>
</body>
<>
