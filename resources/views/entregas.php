<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Entregas</title>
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
        <input id="search-ent" class="search" type="text" placeholder="Buscar beneficiario...">
        <button id="btn-mark-today" class="btn btn-primary">Marcar asistencia hoy</button>
      </div>

      <table class="table" id="table-entregas">
        <thead>
          <tr>
            <th>Beneficiario</th>
            <th>Fecha</th>
            <th>Tipo</th>
            <th>Acción</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>

      <div class="modal" id="modal-ent">
        <div class="panel">
          <h3>Marcar Entrega</h3>
          <div style="display:grid; gap:8px; margin-top:12px;">
            <select id="e-beneficiario"></select>
            <input id="e-fecha" type="date" value="">
            <select id="e-tipo">
              <option value="Gratuito">Gratuito</option>
              <option value="Pago">Pago</option>
            </select>

            <div style="display:flex; gap:8px; justify-content:flex-end; margin-top:6px;">
              <button class="btn btn-ghost" id="btn-cancel-ent">Cancelar</button>
              <button class="btn btn-primary" id="btn-save-ent">Marcar</button>
            </div>
          </div>
        </div>
      </div>

      <footer class="footer">Registro de entregas diarias</footer>
    </main>
  </div>

  <script src="js/script-entregas.js"></script>
</body>
</html>
