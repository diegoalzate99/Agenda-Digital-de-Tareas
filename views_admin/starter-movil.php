<?php
// home.php — página privada del panel (versión Estudiante)
// require_once __DIR__ . '/_auth_guard.php';

session_start();

/* Lee variables de sesión (las cargas en el login) */
$estudianteId       = (int)($_SESSION['estudiante_id']       ?? 0);
$estudianteNombre   = (string)($_SESSION['estudiante_nombre'] ?? '');
$estudiantePrograma = (string)($_SESSION['estudiante_programa'] ?? '');
$estudianteRol      = (string)($_SESSION['estudiante_rol']    ?? 'Estudiante');
$estudianteEstado   = (int)($_SESSION['estudiante_estado']    ?? 1);
?>

<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
  <title>Título Página</title>

  <link rel="shortcut icon" type="image/png" href="../imagenes-principales/icon.png" />
  <link rel="stylesheet" href="../src/assets/css/styles.min.css" />
  <link rel="stylesheet" href="../css/estilos_adicionales.css" />
  <link rel="stylesheet" href="../css/estilo_recogerMenu.css" />
  <link rel="stylesheet" href="../css/estilos_header.css" />
  <link rel="stylesheet" href="../css/estilos_adEspacio.css" />
  <link rel="stylesheet" href="../css/estilo_modoOscuro.css" /> <!-- << paleta morado/verde/dorado -->
  <link rel="stylesheet" href="../css/estilo_AdaptarPagina.css" />
  <link rel="stylesheet" href="../css/validar_campos.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font@7.4.47/css/materialdesignicons.min.css" />
</head>

<body>
  <a href="#mainContent" class="visually-hidden-focusable">Saltar al contenido</a>

  <!-- Body Wrapper -->
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6"
       data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed">

    <!-- Sidebar -->
    <aside class="left-sidebar" role="navigation" aria-label="Menú lateral">
      <?php include "include/slider.php"; ?>
    </aside>

    <!-- Contenido -->
    <div class="body-wrapper">
      <!-- Header -->
      <div class="topbar" role="banner" aria-label="Barra superior">
        <?php include "include/header.php"; ?>
      </div>

      <div class="container-fluid" id="mainContent">
        <div class="content-header">
          <div class="d-flex align-items-center justify-content-between">
            <div>
              <h2 class="h4 fw-semibold mb-0">Título</h2>
              <div class="subtitle text-muted">Subtítulo</div>
            </div>
          </div>
        </div>

        <!-- Formulario -->
        <div class="row">
          <div class="col-lg-12 d-flex align-items-strech">
            <div class="card w-100">
              <div class="card-body">
                <div class="d-sm-flex d-block align-items-center justify-content-between mb-4">
                  <div class="mb-3 mb-sm-0">
                    <h5 class="card-title fw-semibold">Título Card</h5>
                  </div>
                </div>

                <form class="row g-3" aria-labelledby="formTitle">
                  <h5 id="formTitle" class="visually-hidden">Formulario de acceso</h5>

                  <div class="col-12 col-lg-6">
                    <label for="email" class="form-label">Email address</label>
                    <input type="email" id="email" class="form-control" aria-describedby="emailHelp" required>
                    <div id="emailHelp" class="form-text">No compartiremos tu correo con nadie.</div>
                  </div>

                  <div class="col-12 col-lg-6">
                    <label for="pass" class="form-label">Password</label>
                    <input type="password" id="pass" class="form-control" required>
                  </div>

                  <div class="col-12">
                    <button type="submit" class="btn btn-warning" aria-label="Enviar formulario de acceso">Enviar</button>
                  </div>
                </form>

              </div>
            </div>
          </div>
        </div>

        <!-- Tabla -->
        <div class="col-lg-12 d-flex flex-column align-items-stretch">
          <div class="card w-100">
            <div class="card-body p-4">
              <h5 class="card-title fw-semibold mb-4">Recent Transactions</h5>

              <div class="table-responsive">
                <table id="tablaTransacciones" class="table thead-warning-solid">
                  <thead class="fs-6">
                    <tr>
                      <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Id</h6></th>
                      <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Assigned</h6></th>
                      <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Name</h6></th>
                      <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Priority</h6></th>
                      <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Budget</h6></th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td class="border-bottom-0"><p class="fw-semibold mb-0">1</p></td>
                      <td class="border-bottom-0"><h6 class="fw-normal mb-0">Sunil Joshi</h6></td>
                      <td class="border-bottom-0"><p class="mb-0 fw-normal">Elite Admin</p></td>
                      <td class="border-bottom-0"><span class="badge bg-warning rounded-3 fw-semibold">Low</span></td>
                      <td class="border-bottom-0"><h6 class="fw-semibold mb-0">$3.90</h6></td>
                    </tr>
                    <tr>
                      <td><h6 class="fw-semibold mb-0">2</h6></td>
                      <td><h6 class="fw-normal mb-0">Andrew Grant</h6></td>
                      <td><p class="mb-0 fw-normal">Landing Redesign</p></td>
                      <td><span class="badge bg-danger rounded-3 fw-semibold">High</span></td>
                      <td><h6 class="fw-semibold mb-0">$1,250.00</h6></td>
                    </tr>
                    <tr>
                      <td><h6 class="fw-semibold mb-0">3</h6></td>
                      <td><h6 class="fw-normal mb-0">Maria Lopez</h6></td>
                      <td><p class="mb-0 fw-normal">Email Campaign</p></td>
                      <td><span class="badge bg-success rounded-3 fw-semibold">Normal</span></td>
                      <td><h6 class="fw-semibold mb-0">$420.00</h6></td>
                    </tr>
                    <tr>
                      <td><h6 class="fw-semibold mb-0">4</h6></td>
                      <td><h6 class="fw-normal mb-0">Chen Wei</h6></td>
                      <td><p class="mb-0 fw-normal">CRM Cleanup</p></td>
                      <td><span class="badge bg-warning rounded-3 fw-semibold">Low</span></td>
                      <td><h6 class="fw-semibold mb-0">$95.00</h6></td>
                    </tr>
                    <tr>
                      <td><h6 class="fw-semibold mb-0">5</h6></td>
                      <td><h6 class="fw-normal mb-0">Ava Collins</h6></td>
                      <td><p class="mb-0 fw-normal">Quarterly Report</p></td>
                      <td><span class="badge bg-danger rounded-3 fw-semibold">High</span></td>
                      <td><h6 class="fw-semibold mb-0">$2,310.00</h6></td>
                    </tr>
                    <tr>
                      <td><h6 class="fw-semibold mb-0">6</h6></td>
                      <td><h6 class="fw-normal mb-0">Diego Alvarez</h6></td>
                      <td><p class="mb-0 fw-normal">App Prototype</p></td>
                      <td><span class="badge bg-success rounded-3 fw-semibold">Normal</span></td>
                      <td><h6 class="fw-semibold mb-0">$760.00</h6></td>
                    </tr>
                    <tr>
                      <td><h6 class="fw-semibold mb-0">7</h6></td>
                      <td><h6 class="fw-normal mb-0">Emily Hart</h6></td>
                      <td><p class="mb-0 fw-normal">SEO Audit</p></td>
                      <td><span class="badge bg-warning rounded-3 fw-semibold">Low</span></td>
                      <td><h6 class="fw-semibold mb-0">$150.00</h6></td>
                    </tr>
                    <tr>
                      <td><h6 class="fw-semibold mb-0">8</h6></td>
                      <td><h6 class="fw-normal mb-0">Carlos Mendes</h6></td>
                      <td><p class="mb-0 fw-normal">Billing Fixes</p></td>
                      <td><span class="badge bg-danger rounded-3 fw-semibold">High</span></td>
                      <td><h6 class="fw-semibold mb-0">$980.00</h6></td>
                    </tr>
                    <tr>
                      <td><h6 class="fw-semibold mb-0">9</h6></td>
                      <td><h6 class="fw-normal mb-0">Hana Ito</h6></td>
                      <td><p class="mb-0 fw-normal">UX Review</p></td>
                      <td><span class="badge bg-success rounded-3 fw-semibold">Normal</span></td>
                      <td><h6 class="fw-semibold mb-0">$310.00</h6></td>
                    </tr>
                    <tr>
                      <td><h6 class="fw-semibold mb-0">10</h6></td>
                      <td><h6 class="fw-normal mb-0">Luis Romero</h6></td>
                      <td><p class="mb-0 fw-normal">Inventory Sync</p></td>
                      <td><span class="badge bg-warning rounded-3 fw-semibold">Low</span></td>
                      <td><h6 class="fw-semibold mb-0">$205.00</h6></td>
                    </tr>
                    <tr>
                      <td><h6 class="fw-semibold mb-0">11</h6></td>
                      <td><h6 class="fw-normal mb-0">Nina Park</h6></td>
                      <td><p class="mb-0 fw-normal">Partner Onboarding</p></td>
                      <td><span class="badge bg-success rounded-3 fw-semibold">Normal</span></td>
                      <td><h6 class="fw-semibold mb-0">$1,120.00</h6></td>
                    </tr>
                    <tr>
                      <td><h6 class="fw-semibold mb-0">12</h6></td>
                      <td><h6 class="fw-normal mb-0">Omar Farouk</h6></td>
                      <td><p class="mb-0 fw-normal">Data Migration</p></td>
                      <td><span class="badge bg-danger rounded-3 fw-semibold">High</span></td>
                      <td><h6 class="fw-semibold mb-0">$3,450.00</h6></td>
                    </tr>
                  </tbody>
                </table>
              </div>

              <!-- Paginación -->
              <div id="txnPager" class="table-pager">
                <div class="range" data-role="range">Mostrando 0–0 de 0</div>
                <div class="pages" data-role="pages" aria-label="Paginación de tabla"></div>
              </div>

            </div>
          </div>
        </div>

      </div> <!-- /container-fluid -->
    </div>   <!-- /body-wrapper -->
  </div>     <!-- /page-wrapper -->

  <!-- Barra inferior móvil -->
  <?php include "include/menu-inferior.php"; ?>

  <!-- JS -->
  <script src="../src/assets/libs/jquery/dist/jquery.min.js"></script>
  <script src="../src/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../src/assets/js/sidebarmenu.js"></script>
  <script src="../src/assets/js/app.min.js"></script>
  <script src="../src/assets/libs/simplebar/dist/simplebar.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="../js/app.js"></script>

  <!-- Activar tab inferior por URL -->
  <script>
  (function () {
    const bar = document.querySelector('.mobile-tabbar');
    if (!bar) return;
    const tabs = bar.querySelectorAll('.tab-item');
    if (!tabs.length) return;
    if (bar.querySelector('.tab-item.active')) return;

    const path = location.pathname.toLowerCase().replace(/\/+$/, '');
    const base = path.split('/').pop();
    const stem = base.replace(/\.php$/, '');

    tabs.forEach(a => {
      const dm = (a.getAttribute('data-match') || '').toLowerCase().split(',').map(s => s.trim()).filter(Boolean);
      const href = (a.getAttribute('href') || '').toLowerCase().replace(/\/+$/, '');
      const hrefBase = href.split('/').pop();
      const hrefStem = hrefBase.replace(/\.php$/, '');

      const match = dm.includes(base) || dm.includes(stem) || path === href || base === hrefBase || stem === hrefStem;
      if (match) a.classList.add('active');
    });
  })();
  </script>

  <!-- Paginación client-side (10 por página) -->
  <script>
  (function(){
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

    document.addEventListener('DOMContentLoaded', function(){
      initTablePagerButtons('#tablaTransacciones', '#txnPager', 10);
    });
  })();
  </script>
</body>
</html>
