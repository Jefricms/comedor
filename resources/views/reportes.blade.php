<!doctype>
lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Reportes</title>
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
      <div class="toolbar">
        <select id="report-type">
          <option value="beneficiarios">Reporte de Beneficiarios</option>
          <option value="entregas">Reporte de Entregas</option>
          <option value="productos">Reporte de Productos</option>
          <option value="donaciones">Reporte de Donaciones</option>
        </select>

        <input id="report-start" type="date">
        <input id="report-end" type="date">
        <input id="report-rate" type="number" step="0.01" min="0" placeholder="Tasa (%)" style="width:110px; padding:8px; border-radius:6px; border:1px solid #ddd;">

        <button id="btn-generate" class="btn btn-primary">Generar</button>
        <button id="btn-print" class="btn btn-ghost">Imprimir</button>
        <button id="btn-download" class="btn btn-ghost">Descargar PDF</button>
      </div>

      <div id="report-area" class="card" style="margin-top:12px;">
        <h3 id="report-title">Seleccione un reporte y rango de fechas</h3>
        <div id="report-content" style="margin-top:8px; overflow:auto;"></div>
      </div>

      <footer class="footer">Genera informes para imprimir o guardar como PDF</footer>
    </main>
  </div>

  <script src="js/script-reportes.js"></script>
</body>
<>
