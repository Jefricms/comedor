// script-reportes.js
// Generar reportes desde localStorage y ofrecer imprimir/descargar (abrir vista de impresión)

function readStorage(key){ try { return JSON.parse(localStorage.getItem(key)) || []; } catch(e){ return []; } }

function formatTable(headers, rows){
  let html = '<table class="table"><thead><tr>';
  headers.forEach(h => html += `<th>${h}</th>`);
  html += '</tr></thead><tbody>';
  rows.forEach(r => {
    html += '<tr>';
    r.forEach(c => html += `<td>${c}</td>`);
    html += '</tr>';
  });
  html += '</tbody></table>';
  return html;
}

document.getElementById('btn-generate').addEventListener('click', ()=>{
  const type = document.getElementById('report-type').value;
  const start = document.getElementById('report-start').value;
  const end = document.getElementById('report-end').value;
  const area = document.getElementById('report-content');
  const title = document.getElementById('report-title');

  // leer tasa (nuevo campo)
  const rateInput = document.getElementById('report-rate');
  const rate = rateInput ? (parseFloat(rateInput.value) || 0) : 0;

  if(!start || !end){
    alert('Selecciona rango de fechas (inicio y fin).');
    return;
  }
  const s = start;
  const e = end;
  title.textContent = `Reporte: ${type} (${s} → ${e}) — Tasa: ${rate}%`;

  // mostrar tasa arriba del contenido
  area.innerHTML = `<p><strong>Tasa:</strong> ${rate}%</p>`;

  if(type === 'beneficiarios'){
    const list = readStorage('beneficiarios');
    const headers = ['Nombre','DNI','Edad','Tipo','Observaciones'];
    const rows = list.map(b => [b.nombre||'', b.dni||'', b.edad||'', b.tipo||'', b.observ||'']);
    area.innerHTML += formatTable(headers, rows);
  }

  if(type === 'productos'){
    const list = readStorage('productos').filter(p => {
      if(!p.fecha) return true;
      return p.fecha >= s && p.fecha <= e;
    });
    const headers = ['Producto','Cantidad','Unidad','Fecha','Operación'];
    const rows = list.map(p => [p.nombre||'', p.cantidad||'', p.unidad||'', p.fecha||'', p.operacion||'']);
    area.innerHTML += formatTable(headers, rows);
  }

  if(type === 'donaciones'){
    const list = readStorage('donaciones').filter(d => d.fecha >= s && d.fecha <= e);
    const headers = ['Donante','Producto','Cantidad','Fecha'];
    const rows = list.map(d => [d.donante||'', d.producto||'', d.cantidad||'', d.fecha||'']);
    area.innerHTML += formatTable(headers, rows);
  }

  if(type === 'entregas'){
    const list = readStorage('entregas').filter(en => en.fecha >= s && en.fecha <= e);
    const headers = ['Beneficiario','Fecha','Tipo'];
    const rows = list.map(en => [en.beneficiario||'', en.fecha||'', en.tipo||'']);
    area.innerHTML += formatTable(headers, rows);
  }
});

// Imprimir: abrir diálogo print para usuario
document.getElementById('btn-print').addEventListener('click', ()=>{
  window.print();
});

// Descargar PDF: abrimos una nueva ventana con el contenido del report-area y llamamos print()
// (el usuario puede elegir "Guardar como PDF" en la ventana de impresión)
document.getElementById('btn-download').addEventListener('click', ()=>{
  const titleText = document.getElementById('report-title').textContent || 'reporte';
  const content = document.getElementById('report-area').innerHTML;

  // incluir la tasa también en la cabecera del HTML descargado
  const rateInput = document.getElementById('report-rate');
  const rate = rateInput ? (parseFloat(rateInput.value) || 0) : 0;

  const html = `
    <html><head>
      <meta charset="utf-8"/>
      <title>${titleText}</title>
      <link rel="stylesheet" href="../styles-index.css">
      <style> body{ font-family: Arial, sans-serif; padding:20px } .table{ width:100%; border-collapse:collapse } .table th, .table td{ padding:8px; border:1px solid #ddd } </style>
    </head>
    <body>
      <h2>${titleText}</h2>
      <p><strong>Tasa:</strong> ${rate}%</p>
      ${content}
    </body></html>
  `;
  const w = window.open('', '_blank');
  w.document.open();
  w.document.write(html);
  w.document.close();
  // Esperar un momento y abrir diálogo de impresión (el usuario podrá elegir "Guardar como PDF")
  setTimeout(()=> w.print(), 400);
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

