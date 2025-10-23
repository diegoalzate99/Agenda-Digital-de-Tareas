document.addEventListener("DOMContentLoaded", () => {
  const id_logueado = document.getElementById('txt_id')?.value || 0;
  if (!id_logueado || id_logueado == 0) {
    Swal.fire("Error", "Sesión no válida o expirada. Inicia sesión nuevamente.", "error");
    return;
  }

  const buscarInput = document.querySelector("#buscarMateria");
  const btnBuscar = document.querySelector("#btnBuscar");
  btnBuscar.addEventListener("click", () => filtrarMaterias(buscarInput.value));
  buscarInput.addEventListener("keypress", e => { if (e.key === "Enter") filtrarMaterias(buscarInput.value); });

  cargarMaterias(id_logueado);

  // Guardar / actualizar materia
  document.querySelector("#formMateria").addEventListener("submit", e => {
    e.preventDefault();
    const form = new FormData(e.target);
    form.append("usuario_id", id_logueado);

    fetch("../ajax/materias/guardar.php", { method: "POST", body: form })
      .then(r => r.json())
      .then(d => {
        const isDark = document.documentElement.classList.contains("theme-dark");
        Swal.fire({
          title: d.ok ? "Éxito" : "Error",
          text: d.msg,
          icon: d.ok ? "success" : "error",
          background: isDark ? "#1e1e1e" : "#fff",
          color: isDark ? "#fff" : "#333",
          confirmButtonColor: "#741791"
        });
        if (d.ok) {
          e.target.reset();
          bootstrap.Modal.getInstance(document.getElementById("modalMateria")).hide();
          cargarMaterias(id_logueado);
        }
      })
      .catch(err => console.error("Error al guardar materia:", err));
  });
});

function cargarMaterias(usuarioId) {
  fetch("../ajax/materias/listar.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ usuario_id: usuarioId })
  })
    .then(r => r.json())
    .then(data => {
      if (!data.ok) {
        Swal.fire("Error", data.msg, "error");
        return;
      }
      window._materias = data.materias || [];
      renderMaterias(window._materias);
    })
    .catch(err => console.error("Error al cargar materias:", err));
}

function renderMaterias(data) {
  const tbody = document.querySelector("#tablaMaterias tbody");
  tbody.innerHTML = "";

  if (!data.length) {
    tbody.innerHTML = `<tr><td colspan="5" class="text-center text-muted py-4">No hay materias registradas</td></tr>`;
    return;
  }

  data.forEach((m, i) => {
    tbody.innerHTML += `
      <tr>
        <td>${i + 1}</td>
        <td>${m.nombre}</td>
        <td class="color-cell">
          <div class="color-dot" style="background:${m.color};"></div>
        </td>
        <td>${m.creado}</td>
        <td>
          <button class="btn btn-sm btn-warning text-white me-1" onclick="editarMateria(${m.id}, '${m.nombre}', '${m.color}')">
            <i class="mdi mdi-pencil"></i>
          </button>
          <button class="btn btn-sm btn-danger" onclick="eliminarMateria(${m.id})">
            <i class="mdi mdi-delete"></i>
          </button>
        </td>
      </tr>`;
  });

  initTablePagerButtons("#tablaMaterias", "#pagerMaterias", 10);
}

// =======================
// Paginación (igual que en el home)
// =======================
function initTablePagerButtons(tableSel, pagerSel, pageSize){
  const table = document.querySelector(tableSel);
  const pager = document.querySelector(pagerSel);
  if(!table || !pager) return;

  const tbody   = table.querySelector('tbody');
  const rowsAll = Array.from(tbody.querySelectorAll('tr'));
  const rangeEl = pager.querySelector('[data-role="range"]');
  const pagesEl = pager.querySelector('[data-role="pages"]');

  let page = 1;
  const total = rowsAll.length;
  const pages = Math.max(1, Math.ceil(total / pageSize));

  function makeBtn(label, target, opts={}){
    const b = document.createElement('button');
    b.type = 'button';
    b.className = 'btn btn-sm ' + (opts.solid ? 'btn-warning' : 'btn-outline-warning') + ' btn-page';
    b.textContent = label;
    if (opts.title) b.title = opts.title;
    if (opts.disabled){
      b.disabled = true;
      b.className = 'btn btn-sm btn-warning btn-page';
    }
    if (opts.active){
      b.classList.remove('btn-outline-warning');
      b.classList.add('btn-warning','active');
    }
    b.addEventListener('click', function(e){
      e.preventDefault();
      if (opts.disabled || opts.active) return;
      page = target;
      render();
    });
    return b;
  }

  function render(){
    const start = (page-1)*pageSize;
    const end   = Math.min(start + pageSize, total);
    rangeEl.textContent = (total === 0) ? '0–0 de 0' : (start+1) + '–' + end + ' de ' + total;

    rowsAll.forEach(r => r.style.display = 'none');
    rowsAll.slice(start, end).forEach(r => r.style.display = '');

    pagesEl.innerHTML = '';
    const group = document.createElement('div');
    group.className = 'btn-group';

    group.appendChild(makeBtn('«', 1, { disabled: page===1, title:'Primera'  }));
    group.appendChild(makeBtn('‹', Math.max(1,page-1), { disabled: page===1, title:'Anterior' }));

    const windowSize = 5;
    let from = Math.max(1, page - Math.floor(windowSize/2));
    let to   = Math.min(pages, from + windowSize - 1);
    if (to - from < windowSize - 1) from = Math.max(1, to - windowSize + 1);

    for(let p=from; p<=to; p++){
      group.appendChild(makeBtn(String(p), p, { active: p===page }));
    }

    group.appendChild(makeBtn('›', Math.min(pages,page+1), { disabled: page===pages, title:'Siguiente' }));
    group.appendChild(makeBtn('»', pages, { disabled: page===pages, title:'Última'   }));

    pagesEl.appendChild(group);
  }

  render();
}

function filtrarMaterias(termino) {
  const term = termino.toLowerCase().trim();
  const filtradas = window._materias.filter(m => m.nombre.toLowerCase().includes(term));
  renderMaterias(filtradas);
}

function editarMateria(id, nombre, color) {
  document.querySelector("#materiaId").value = id;
  document.querySelector("#nombre").value = nombre;
  document.querySelector("#color").value = color;
  document.querySelector("#modalTitle").textContent = "Editar Materia";
  adaptModalTheme();
  new bootstrap.Modal(document.getElementById("modalMateria")).show();
}

function eliminarMateria(id) {
  const isDark = document.documentElement.classList.contains("theme-dark");
  Swal.fire({
    title: "¿Eliminar materia?",
    text: "Esta acción no se puede deshacer.",
    icon: "warning",
    showCancelButton: true,
    background: isDark ? "#1e1e1e" : "#fff",
    color: isDark ? "#fff" : "#333",
    confirmButtonColor: "#741791",
    cancelButtonText: "Cancelar",
    confirmButtonText: "Eliminar"
  }).then(res => {
    if (res.isConfirmed) {
      fetch("../ajax/materias/eliminar.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ id })
      })
        .then(r => r.json())
        .then(d => {
          Swal.fire({
            title: d.ok ? "Eliminado" : "Error",
            text: d.msg,
            icon: d.ok ? "success" : "error",
            background: isDark ? "#1e1e1e" : "#fff",
            color: isDark ? "#fff" : "#333",
            confirmButtonColor: "#741791"
          });
          if (d.ok) cargarMaterias(document.getElementById('txt_id').value);
        })
        .catch(e => console.error("Error:", e));
    }
  });
}

// =======================
// Adaptar modal al tema (oscuro / claro)
// =======================
function adaptModalTheme() {
  const modal = document.getElementById("modalMateria");
  const isDark = document.documentElement.classList.contains("theme-dark");

  if (isDark) {
    modal.classList.add("theme-dark");
    modal.classList.remove("theme-light");
  } else {
    modal.classList.add("theme-light");
    modal.classList.remove("theme-dark");
  }
}

document.addEventListener("shown.bs.modal", adaptModalTheme);
