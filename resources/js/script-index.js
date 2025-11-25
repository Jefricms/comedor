// script-index.js
// Muestra datos rápidos en el dashboard tomando de localStorage

function readStorage(key){
  try {
    return JSON.parse(localStorage.getItem(key)) || [];
  } catch(e){
    return [];
  }
}

function updateDashboard(){
  const entregas = readStorage('entregas'); // array de entregas
  const productos = readStorage('productos'); // array de productos
  const donaciones = readStorage('donaciones');

  document.getElementById('card-asistencias').textContent = entregas.filter(e => {
    // contar solo las de hoy
    const hoy = new Date().toISOString().slice(0,10);
    return e.fecha === hoy;
  }).length;

  document.getElementById('card-productos').textContent = productos.length;
  const lastDon = donaciones.length ? donaciones[donaciones.length-1] : null;
  document.getElementById('card-donacion').textContent = lastDon ? `${lastDon.producto} (${lastDon.cantidad})` : '—';
}

// Control del menú móvil
document.addEventListener('DOMContentLoaded', function() {
  const menuToggle = document.getElementById('menu-toggle');
  const mainMenu = document.getElementById('main-menu');
  const overlay = document.getElementById('menu-overlay');
  const menuItems = mainMenu.querySelectorAll('.menu-item');

  // Asignar índices para animación stagger
  menuItems.forEach((item, idx) => {
    item.style.setProperty('--i', idx);
  });

  function toggleMenu() {
    const isOpen = mainMenu.classList.toggle('open');
    menuToggle.setAttribute('aria-expanded', String(isOpen));
    mainMenu.setAttribute('aria-hidden', String(!isOpen));
    overlay.classList.toggle('visible');
  }

  menuToggle.addEventListener('click', toggleMenu);
  overlay.addEventListener('click', toggleMenu);

  // Cerrar menú al seleccionar item
  menuItems.forEach(item => {
    item.addEventListener('click', toggleMenu);
  });

  // Cerrar con ESC
  document.addEventListener('keydown', e => {
    if (e.key === 'Escape' && mainMenu.classList.contains('open')) {
      toggleMenu();
    }
  });

  // Cerrar al redimensionar a desktop
  window.addEventListener('resize', () => {
    if (window.innerWidth > 1000 && mainMenu.classList.contains('open')) {
      toggleMenu();
    }
  });

  // Mantener updateDashboard()
  updateDashboard();
});
