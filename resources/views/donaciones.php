<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Donaciones</title>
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
    <a class="menu-item" href="index.html">Inicio</a>
    <a class="menu-item" href="beneficiarios.html">Beneficiarios</a>
    <a class="menu-item" href="donaciones.html">Donaciones</a>
    <a class="menu-item" href="entregas.html">Entregas</a>
    <a class="menu-item" href="reportes.html">Reportes</a>
    <a class="menu-item" href="logout.html">Cerrar sesión</a>
  </nav>

  <!-- Overlay -->
  <div id="menu-overlay" class="menu-overlay"></div>
</header>


    <main class="container">
      <div class="toolbar">
        <input id="search-don" class="search" type="text" placeholder="Buscar donación o donante...">
        <button id="btn-add-don" class="btn btn-primary">+ Registrar Donación</button>
      </div>

      <table class="table" id="table-donaciones">
        <thead>
          <tr>
            <th>Donante</th>
            <th>Producto</th>
            <th>Cantidad</th>
            <th>Fecha</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>

      <div class="modal" id="modal-don">
        <div class="panel">
          <h3 id="modal-don-title">Registrar Donación</h3>
          <div style="display:grid; gap:8px; margin-top:12px;">
            <input id="d-donante" type="text" placeholder="Nombre del donante">
            <input id="d-producto" type="text" placeholder="Producto donado">
            <input id="d-cantidad" type="number" step="0.01" placeholder="Cantidad">
            <input id="d-fecha" type="date">
            <div style="display:flex; gap:8px; justify-content:flex-end; margin-top:6px;">
              <button class="btn btn-ghost" id="btn-cancel-don">Cancelar</button>
              <button class="btn btn-primary" id="btn-save-don">Guardar</button>
            </div>
          </div>
        </div>
      </div>

      <footer class="footer">Registro de donaciones recibidas (útil para transparencia)</footer>
    </main>
  </div>

  <script src="js/script-donaciones.js"></script>
</body>
</html>
