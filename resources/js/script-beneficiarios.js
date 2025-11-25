// script-beneficiarios.js
// Manejo de beneficiarios con localStorage

const LS_BEN = 'beneficiarios';

function readBeneficiarios(){
  try {
    return JSON.parse(localStorage.getItem(LS_BEN)) || [];
  } catch(e) { return []; }
}
function saveBeneficiarios(arr){
  localStorage.setItem(LS_BEN, JSON.stringify(arr));
}

function renderBeneficiarios(filter=""){
  const tbody = document.querySelector('#table-beneficiarios tbody');
  const list = readBeneficiarios();
  const q = filter.trim().toLowerCase();
  tbody.innerHTML = '';

  const filtered = list.filter(b => {
    if(!q) return true;
    return (b.nombre && b.nombre.toLowerCase().includes(q)) || (b.dni && b.dni.includes(q));
  });

  filtered.forEach((b, idx) => {
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td>${b.nombre}</td>
      <td>${b.dni}</td>
      <td>${b.edad || ''}</td>
      <td>${b.tipo}</td>
      <td>${b.observ || ''}</td>
      <td style="display:flex; gap:6px;">
        <button class="btn btn-sm btn-edit" data-idx="${idx}">Editar</button>
        <button class="btn btn-sm btn-delete" data-idx="${idx}">Eliminar</button>
      </td>
    `;
    tbody.appendChild(tr);
  });
}

// UI: modal y formularios
const modal = document.getElementById('modal-benef');
const btnAdd = document.getElementById('btn-add-benef');
const btnCancel = document.getElementById('btn-cancel-benef');
const btnSave = document.getElementById('btn-save-benef');
let editIndex = null;

btnAdd.addEventListener('click', ()=>{
  editIndex = null;
  document.getElementById('modal-title').textContent = 'Agregar Beneficiario';
  modal.classList.add('active');
  clearForm();
});

btnCancel.addEventListener('click', ()=> modal.classList.remove('active'));

function clearForm(){
  ['b-nombre','b-dni','b-edad','b-direccion','b-tipo','b-observ'].forEach(id=>{
    const el = document.getElementById(id);
    if(el) el.value = '';
  });
  document.getElementById('b-tipo').value = 'Gratuito';
}

btnSave.addEventListener('click', ()=>{
  const nombre = document.getElementById('b-nombre').value.trim();
  const dni = document.getElementById('b-dni').value.trim();
  const edad = document.getElementById('b-edad').value;
  const direccion = document.getElementById('b-direccion').value.trim();
  const tipo = document.getElementById('b-tipo').value;
  const observ = document.getElementById('b-observ').value.trim();

  if(!nombre || !dni){
    alert('Por favor ingresa nombre y DNI.');
    return;
  }

  const list = readBeneficiarios();
  if(editIndex === null){
    list.push({ nombre, dni, edad, direccion, tipo, observ });
  } else {
    list[editIndex] = { nombre, dni, edad, direccion, tipo, observ };
  }
  saveBeneficiarios(list);
  modal.classList.remove('active');
  renderBeneficiarios(document.getElementById('search-benef').value || '');
});

// Search
document.getElementById('search-benef').addEventListener('input', (e)=>{
  renderBeneficiarios(e.target.value);
});

// Actions Edit/Delete (delegation)
document.querySelector('#table-beneficiarios tbody').addEventListener('click', (e)=>{
  if(e.target.matches('button')){
    const idx = parseInt(e.target.dataset.idx,10);
    const list = readBeneficiarios();
    if(e.target.classList.contains('btn-edit')){
      editIndex = idx;
      const b = list[idx];
      document.getElementById('modal-title').textContent = 'Editar Beneficiario';
      document.getElementById('b-nombre').value = b.nombre;
      document.getElementById('b-dni').value = b.dni;
      document.getElementById('b-edad').value = b.edad || '';
      document.getElementById('b-direccion').value = b.direccion || '';
      document.getElementById('b-tipo').value = b.tipo || 'Gratuito';
      document.getElementById('b-observ').value = b.observ || '';
      modal.classList.add('active');
    }
    if(e.target.classList.contains('btn-delete')){
      if(confirm('¿Seguro que deseas eliminar este beneficiario?')){
        list.splice(idx,1);
        saveBeneficiarios(list);
        renderBeneficiarios(document.getElementById('search-benef').value || '');
      }
    }
  }
});

// init
document.addEventListener('DOMContentLoaded', ()=> renderBeneficiarios());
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
