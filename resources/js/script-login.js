document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('login-form');
  const registerLink = document.getElementById('register-link');

  // Login
  if (form) {
    form.addEventListener('submit', e => {
      e.preventDefault();
      const u = document.getElementById('usuario').value.trim();
      const c = document.getElementById('clave').value.trim();

      if (u === 'admin' && c === '1234') {
        localStorage.setItem('usuario', u);
        window.location.href = 'index.html';
      } else {
        alert('Credenciales incorrectas');
      }
    });
  }

  // Ir a registrar
  if (registerLink) {
    registerLink.addEventListener('click', e => {
      e.preventDefault();
      window.location.href = 'registrarse.html';
    });
  }
});
