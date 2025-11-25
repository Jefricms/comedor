// script-donaciones.js
const LS_DON = 'donaciones';
function readDon(){ try { return JSON.parse(localStorage.getItem(LS_DON)) || []; } catch(e){return [];} }
function saveDon(arr){ localStorage.setItem(LS_DON, JSON.stringify(arr)); }

function renderDonaciones(filter=""){
  const tbody = document.querySelector('#table-donaciones tbody');
  const list = readDon();
  const q = filter.trim().toLowerCase();
  tbody.innerHTML = '';
  const filtered = list.filter(d => {
    if(!q) return true;
    return (d.donante && d.donante.toLowerCase().includes(q)) || (d.producto && d.producto.toLowerCase().includes(q));
  });
  filtered.forEach((d, idx)=>{
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td>${d.donante}</td>
      <td>${d.producto}</td>
      <td>${d.cantidad}</td>
      <td>${d.fecha || ''}</td>
      <td style="display:flex; gap:6px;">
        <button class="btn btn-sm btn-edit" data-idx="${idx}">Editar</button>
        <button class="btn btn-sm btn-delete" data-idx="${idx}">Eliminar</button>
      </td>
    `;
    tbody.appendChild(tr);
  });
}

// modal
const modalD = document.getElementById('modal-don');
const btnAddD = document.getElementById('btn-add-don');
const btnCancelD = document.getElementById('btn-cancel-don');
const btnSaveD = document.getElementById('btn-save-don');
let editD = null;

btnAddD.addEventListener('click', ()=> {
  editD = null;
  document.getElementById('modal-don-title').textContent = 'Registrar Donación';
  modalD.classList.add('active');
  clearDonForm();
});
btnCancelD.addEventListener('click', ()=> modalD.classList.remove('active'));
function clearDonForm(){
  ['d-donante','d-producto','d-cantidad','d-fecha'].forEach(id=>{
    const el = document.getElementById(id);
    if(el) el.value = '';
  });
  document.getElementById('d-fecha').value = new Date().toISOString().slice(0,10);
}
btnSaveD.addEventListener('click', ()=>{
  const donante = document.getElementById('d-donante').value.trim();
  const producto = document.getElementById('d-producto').value.trim();
  const cantidad = parseFloat(document.getElementById('d-cantidad').value || 0);
  const fecha = document.getElementById('d-fecha').value;

  if(!donante || !producto || !cantidad) { alert('Completa donante, producto y cantidad'); return; }

  const list = readDon();
  if(editD === null){
    list.push({ donante, producto, cantidad, fecha });
  } else {
    list[editD] = { donante, producto, cantidad, fecha };
  }
  saveDon(list);

  // opcional: actualizar inventario automáticamente (agregar al producto existente o crear)
  updateInventoryFromDonation(producto, cantidad);

  modalD.classList.remove('active');
  renderDonaciones(document.getElementById('search-don').value || '');
});

document.getElementById('search-don').addEventListener('input', (e)=>{
  renderDonaciones(e.target.value);
});

document.querySelector('#table-donaciones tbody').addEventListener('click', (e)=>{
  if(e.target.matches('button')){
    const idx = parseInt(e.target.dataset.idx,10);
    const list = readDon();
    if(e.target.classList.contains('btn-edit')){
      editD = idx;
      const d = list[idx];
      document.getElementById('modal-don-title').textContent = 'Editar Donación';
      document.getElementById('d-donante').value = d.donante;
      document.getElementById('d-producto').value = d.producto;
      document.getElementById('d-cantidad').value = d.cantidad;
      document.getElementById('d-fecha').value = d.fecha || '';
      modalD.classList.add('active');
    }
    if(e.target.classList.contains('btn-delete')){
      if(confirm('¿Eliminar donación?')){
        list.splice(idx,1);
        saveDon(list);
        renderDonaciones(document.getElementById('search-don').value || '');
      }
    }
  }
});

// utility: integrate donation into inventory
function updateInventoryFromDonation(nombre, cantidad){
  const prodKey = 'productos';
  let products = [];
  try { products = JSON.parse(localStorage.getItem(prodKey)) || []; } catch(e){ products = []; }
  // buscar producto por nombre (case-insensitive)
  const idx = products.findIndex(p => p.nombre.toLowerCase() === nombre.toLowerCase());
  if(idx >= 0){
    products[idx].cantidad = Number(products[idx].cantidad) + Number(cantidad);
  } else {
    products.push({ nombre, cantidad: Number(cantidad), unidad: 'unidad', fecha: new Date().toISOString().slice(0,10), operacion: 'Ingreso (donación)'});
  }
  localStorage.setItem(prodKey, JSON.stringify(products));
}

document.addEventListener('DOMContentLoaded', ()=> {
  renderDonaciones();
  const d = document.getElementById('d-fecha');
  if(d && !d.value) d.value = new Date().toISOString().slice(0,10);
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

