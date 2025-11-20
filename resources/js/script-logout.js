// script-logout.js
// Para demo: no hay login real. Podrías limpiar datos de sesión aquí
document.addEventListener('DOMContentLoaded', ()=>{
  // si quieres limpiar tokens o sesión, hacerlo aquí
});


document.addEventListener('DOMContentLoaded', function() {
  const menuToggle = document.getElementById('menu-toggle');
  const mainMenu = document.getElementById('main-menu');
  const overlay = document.getElementById('menu-overlay');
  const menuItems = mainMenu.querySelectorAll('.menu-item');

  // Asignar índices para animación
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

  menuItems.forEach(item => item.addEventListener('click', toggleMenu));

  document.addEventListener('keydown', e => {
    if (e.key === 'Escape' && mainMenu.classList.contains('open')) toggleMenu();
  });

  window.addEventListener('resize', () => {
    if (window.innerWidth > 1000 && mainMenu.classList.contains('open')) toggleMenu();
  });
});

