<!doctype html>
<html lang="es">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Beneficiarios</title>
  @vite(['resources/css/styles-index.css', 'resources/js/app.js'])

</head>

<body class="beneficiarios">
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


    <!-- NUEVA ESTRUCTURA: panel izquierdo (UI) + panel derecho (imagen decorativa) -->
    <main class="container">
      <section class="panel-left">
        <h1 class="big-title">BENEFICIARIOS</h1>

        <div class="toolbar">
          <input id="search-benef" class="search" type="text" placeholder="Buscar beneficiario por nombre o DNI...">
          <button id="btn-add-benef" class="btn btn-pink">agregar beneficiario</button>
        </div>

        <!-- listado / tabla -->
        <table class="table" id="table-beneficiarios">
          <thead>
            <tr>
              <th>Nombre Completo</th>
              <th>DNI</th>
              <th>Edad</th>
              <th>Tipo de Apoyo</th>
              <th>Observaciones</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody></tbody>
        </table>

        <footer class="footer">
          Listado de beneficiarios — Mantén la información actualizada
        </footer>
      </section>

      <!-- Panel derecho con imagen decorativa -->
      <aside class="panel-right" aria-hidden="true">
        <!-- Imagen cargada como fondo en CSS -->
      </aside>

      <!-- Modal -->
      <div class="modal" id="modal-benef">
        <div class="panel">
          <h3 id="modal-title">Agregar Beneficiario</h3>
          <div style="display:grid; gap:8px; margin-top:12px;">
            <input id="b-nombre" type="text" placeholder="Nombre y Apellidos">
            <input id="b-dni" type="text" placeholder="DNI">
            <input id="b-edad" type="number" placeholder="Edad">
            <input id="b-direccion" type="text" placeholder="Dirección">
            <select id="b-tipo">
              <option value="Gratuito">Gratuito</option>
              <option value="Medio pago">Medio pago</option>
              <option value="Pago">Pago</option>
            </select>
            <textarea id="b-observ" placeholder="Observaciones (opcional)"></textarea>

            <div style="display:flex; gap:8px; justify-content:flex-end; margin-top:6px;">
              <button class="btn btn-ghost" id="btn-cancel-benef">Cancelar</button>
              <button class="btn btn-primary" id="btn-save-benef">Guardar</button>
            </div>
          </div>
        </div>
      </div>

    </main>
  </div>

  <script src="js/script-beneficiarios.js"></script>
</body>

</html>