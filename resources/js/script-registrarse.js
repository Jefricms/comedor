document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('register-form');
    const photoInput = document.getElementById('photo-input');
    const photoPreview = document.getElementById('photo-preview');

    // Si no hay imagen por defecto, cargar una de ejemplo
    if (photoPreview && !photoPreview.src) {
        photoPreview.src = 'https://images.unsplash.com/photo-1524758631624-e2822e304c36?q=80&w=800&auto=format&fit=crop';
    }

    // click en la preview abre el selector de archivos
    if (photoPreview && photoInput) {
        photoPreview.addEventListener('click', () => photoInput.click());
        photoInput.addEventListener('change', (e) => {
            const file = e.target.files && e.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function(ev) {
                photoPreview.src = ev.target.result;
            };
            reader.readAsDataURL(file);
        });
    }

    // submit: conservar comportamiento existente y enviar datos (incluida la imagen si se desea)
    form.addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(form);
        // si hay archivo seleccionado, añadirlo al formData
        if (photoInput && photoInput.files && photoInput.files[0]) {
            formData.append('foto', photoInput.files[0]);
        }

        // Aquí puedes enviar formData por fetch o mostrar en consola (ejemplo)
        console.log('Datos del registro:', Object.fromEntries(Array.from(formData.entries()).map(([k,v]) => [k, v instanceof File ? v.name : v])));

        alert('Registro exitoso!');
        window.location.href = 'login.html';
    });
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

