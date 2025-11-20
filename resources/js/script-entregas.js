// script-entregas.js
const LS_ENT = 'entregas';
const LS_BEN = 'beneficiarios';

function readEntregas(){ try { return JSON.parse(localStorage.getItem(LS_ENT)) || []; } catch(e){ return []; } }
function saveEntregas(arr){ localStorage.setItem(LS_ENT, JSON.stringify(arr)); }

function readBeneficiarios(){ try { return JSON.parse(localStorage.getItem(LS_BEN)) || []; } catch(e){ return []; } }

function renderEntregas(filter=""){
  const tbody = document.querySelector('#table-entregas tbody');
  const list = readEntregas();
  const q = filter.trim().toLowerCase();
  tbody.innerHTML = '';
  const filtered = list.filter(e => {
    if(!q) return true;
    return (e.beneficiario && e.beneficiario.toLowerCase().includes(q));
  });
  filtered.forEach((e, idx)=>{
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td>${e.beneficiario}</td>
      <td>${e.fecha}</td>
      <td>${e.tipo}</td>
      <td style="display:flex; gap:6px;">
        <button class="btn btn-sm btn-delete" data-idx="${idx}">Eliminar</button>
      </td>
    `;
    tbody.appendChild(tr);
  });
}

// modal controls
const modalE = document.getElementById('modal-ent');
const btnMark = document.getElementById('btn-mark-today');
const btnCancelE = document.getElementById('btn-cancel-ent');
const btnSaveE = document.getElementById('btn-save-ent');

btnMark.addEventListener('click', ()=>{
  modalE.classList.add('active');
  populateBeneficiarioSelect();
  document.getElementById('e-fecha').value = new Date().toISOString().slice(0,10);
});

btnCancelE.addEventListener('click', ()=> modalE.classList.remove('active'));

function populateBeneficiarioSelect(){
  const sel = document.getElementById('e-beneficiario');
  sel.innerHTML = '';
  const list = readBeneficiarios();
  if(list.length === 0){
    const opt = document.createElement('option');
    opt.textContent = 'No hay beneficiarios registrados';
    opt.value = '';
    sel.appendChild(opt);
    return;
  }
  list.forEach(b => {
    const opt = document.createElement('option');
    opt.value = b.nombre;
    opt.textContent = `${b.nombre} — ${b.dni || ''}`;
    sel.appendChild(opt);
  });
}

btnSaveE.addEventListener('click', ()=>{
  const beneficiario = document.getElementById('e-beneficiario').value;
  const fecha = document.getElementById('e-fecha').value;
  const tipo = document.getElementById('e-tipo').value;
  if(!beneficiario || !fecha) { alert('Selecciona beneficiario y fecha'); return; }

  const list = readEntregas();
  list.push({ beneficiario, fecha, tipo });
  saveEntregas(list);
  modalE.classList.remove('active');
  renderEntregas(document.getElementById('search-ent').value || '');
});

document.getElementById('search-ent').addEventListener('input', (e)=> renderEntregas(e.target.value));

document.querySelector('#table-entregas tbody').addEventListener('click', (e)=>{
  if(e.target.matches('button')){
    const idx = parseInt(e.target.dataset.idx,10);
    const list = readEntregas();
    if(e.target.classList.contains('btn-delete')){
      if(confirm('¿Eliminar esta entrega?')){
        list.splice(idx,1);
        saveEntregas(list);
        renderEntregas(document.getElementById('search-ent').value || '');
      }
    }
  }
});

document.addEventListener('DOMContentLoaded', ()=>{
  // default date
  const d = document.getElementById('e-fecha');
  if(d && !d.value) d.value = new Date().toISOString().slice(0,10);
  renderEntregas();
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

