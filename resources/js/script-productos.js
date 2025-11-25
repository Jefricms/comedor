// script-productos.js
const LS_PRODUCTS = 'productos';

function readProducts(){ try { return JSON.parse(localStorage.getItem(LS_PRODUCTS)) || []; } catch(e){return [];} }
function saveProducts(arr){ localStorage.setItem(LS_PRODUCTS, JSON.stringify(arr)); }

function renderProducts(filter=""){
  const tbody = document.querySelector('#table-productos tbody');
  const list = readProducts();
  const q = filter.trim().toLowerCase();
  tbody.innerHTML = '';

  const filtered = list.filter(p => {
    if(!q) return true;
    return p.nombre.toLowerCase().includes(q) || (p.unidad && p.unidad.toLowerCase().includes(q));
  });

  filtered.forEach((p, idx)=>{
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td>${p.nombre}</td>
      <td>${p.cantidad}</td>
      <td>${p.unidad}</td>
      <td>${p.fecha || ''}</td>
      <td>${p.operacion || ''}</td>
      <td style="display:flex; gap:6px;">
        <button class="btn btn-sm btn-edit" data-idx="${idx}">Editar</button>
        <button class="btn btn-sm btn-delete" data-idx="${idx}">Eliminar</button>
      </td>
    `;
    tbody.appendChild(tr);
  });
}

// modal
const modalP = document.getElementById('modal-product');
const btnAddP = document.getElementById('btn-add-product');
const btnCancelP = document.getElementById('btn-cancel-product');
const btnSaveP = document.getElementById('btn-save-product');
let editP = null;

btnAddP.addEventListener('click', ()=>{
  editP = null;
  document.getElementById('modal-product-title').textContent = 'Registrar Producto';
  modalP.classList.add('active');
  clearProductForm();
});

btnCancelP.addEventListener('click', ()=> modalP.classList.remove('active'));
function clearProductForm(){
  ['p-nombre','p-cantidad','p-unidad','p-fecha','p-operacion'].forEach(id=>{
    const el = document.getElementById(id);
    if(el) el.value = '';
  });
  document.getElementById('p-operacion').value = 'Ingreso';
  document.getElementById('p-fecha').value = new Date().toISOString().slice(0,10);
}

btnSaveP.addEventListener('click', ()=>{
  const nombre = document.getElementById('p-nombre').value.trim();
  const cantidad = parseFloat(document.getElementById('p-cantidad').value || 0);
  const unidad = document.getElementById('p-unidad').value.trim();
  const fecha = document.getElementById('p-fecha').value;
  const operacion = document.getElementById('p-operacion').value;

  if(!nombre || !cantidad){
    alert('Por favor ingresa nombre y cantidad válida.');
    return;
  }

  const list = readProducts();
  if(editP === null){
    list.push({ nombre, cantidad, unidad, fecha, operacion });
  } else {
    list[editP] = { nombre, cantidad, unidad, fecha, operacion };
  }
  saveProducts(list);
  modalP.classList.remove('active');
  renderProducts(document.getElementById('search-product').value || '');
});

// Search
document.getElementById('search-product').addEventListener('input', (e)=>{
  renderProducts(e.target.value);
});

// Actions
document.querySelector('#table-productos tbody').addEventListener('click', (e)=>{
  if(e.target.matches('button')){
    const idx = parseInt(e.target.dataset.idx,10);
    const list = readProducts();
    if(e.target.classList.contains('btn-edit')){
      editP = idx;
      const p = list[idx];
      document.getElementById('modal-product-title').textContent = 'Editar Producto';
      document.getElementById('p-nombre').value = p.nombre;
      document.getElementById('p-cantidad').value = p.cantidad;
      document.getElementById('p-unidad').value = p.unidad;
      document.getElementById('p-fecha').value = p.fecha || '';
      document.getElementById('p-operacion').value = p.operacion || 'Ingreso';
      modalP.classList.add('active');
    }
    if(e.target.classList.contains('btn-delete')){
      if(confirm('¿Seguro que deseas eliminar este producto?')){
        list.splice(idx,1);
        saveProducts(list);
        renderProducts(document.getElementById('search-product').value || '');
      }
    }
  }
});

document.addEventListener('DOMContentLoaded', ()=> {
  renderProducts();
  // set default date
  const d = document.getElementById('p-fecha');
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

