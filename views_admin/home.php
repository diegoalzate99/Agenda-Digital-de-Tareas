<?php
require_once __DIR__ . '/_auth_guard.php';

$estudianteId     = (int)($_SESSION['usuario_id'] ?? 0);
$estudianteNombre = (string)($_SESSION['usuario_nombre'] ?? '');
?>

<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
  <title>Dashboard • Agenda Digital</title>

  <link rel="shortcut icon" type="image/png" href="../imagenes-principales/icon.png" />
  <link rel="stylesheet" href="../src/assets/css/styles.min.css" />
  <link rel="stylesheet" href="../css/estilos_adicionales.css" />
  <link rel="stylesheet" href="../css/estilo_recogerMenu.css" />
  <link rel="stylesheet" href="../css/estilos_header.css" />
  <link rel="stylesheet" href="../css/estilos_adEspacio.css" />
  <link rel="stylesheet" href="../css/estilo_modoOscuro.css" />
  <link rel="stylesheet" href="../css/estilo_AdaptarPagina.css" />
  <link rel="stylesheet" href="../css/validar_campos.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font@7.4.47/css/materialdesignicons.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css">

  <style>
  /* --- Tarjetas resumen --- */
  .dash-row { display: flex; flex-wrap: wrap; gap: 1rem; }
  .dash-row > div { display: flex; flex: 1; min-width: 240px; }
  .dash-card {
    flex: 1;
    border-radius: 14px;
    transition: all .25s ease;
    height: 100%;
    background-color: var(--surface-1);
  }
  .dash-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 16px rgba(0,0,0,0.15);
  }
  .dash-card h6 { color: #222; }
  .dash-card .text-muted { color: #555; }
  body.dark-mode .dash-card { background-color: #1d1d1d; }
  body.dark-mode .dash-card h6,
  body.dark-mode .dash-card .text-muted { color: #f2f2f2 !important; }

  .icon {
    display: flex; align-items: center; justify-content: center;
    width: 48px; height: 48px;
    border-radius: 12px;
  }

  /* --- Calendario --- */
  #calendar {
    min-height: 540px;
    border-radius: 16px;
    overflow: hidden;
    padding: .5rem;
    background-color: var(--surface-1);
    transition: background-color .3s ease, color .3s ease;
  }

  .fc .fc-toolbar-title {
    font-size: 1.05rem;
    font-weight: 600;
    color: #222;
  }
  body.dark-mode .fc .fc-toolbar-title { color: #fff; }

  /* --- Rango semanal --- */
  #calendarRange { color: #222; }
  body.dark-mode #calendarRange { color: #f2f2f2; }

  /* --- Botones calendario --- */
  .fc .fc-button {
    background-color: #741791;
    border: none;
    border-radius: 8px;
    color: #fff;
    padding: .4rem .8rem;
    font-weight: 500;
  }
  .fc .fc-button:hover { background-color: #8c2baf; }

  /* --- Bordes y fondo calendario --- */
  .fc-theme-standard td, .fc-theme-standard th {
    border-color: rgba(128,128,128,0.15);
  }
  .fc .fc-daygrid-day-frame, .fc .fc-timegrid-slot { border: none !important; }

  /* Texto horario y cabeceras */
  .fc .fc-timegrid-slot-label,
  .fc .fc-col-header-cell-cushion {
    color: #222;
    font-weight: 500;
  }
  body.dark-mode .fc .fc-timegrid-slot-label,
  body.dark-mode .fc .fc-col-header-cell-cushion {
    color: #f2f2f2 !important;
  }

  /* --- Eventos personalizados --- */
  .fc-event {
    border: none !important;
    color: #fff;
    font-size: 0.85rem;
    border-radius: 10px !important;
    box-shadow: 0 2px 5px rgba(0,0,0,0.08);
    padding: 4px 6px;
  }

  /* --- Fondo oscuro --- */
  body.dark-mode .fc .fc-scrollgrid { background-color: #171717; }
  body.dark-mode .fc-theme-standard td, 
  body.dark-mode .fc-theme-standard th { border-color: rgba(255,255,255,0.08); }

  /* --- Modal elegante --- */
  .modal-content {
    border-radius: 16px;
    border: 1px solid rgba(255,255,255,0.08);
    backdrop-filter: blur(14px);
    background: rgba(255,255,255,0.9);
    box-shadow: 0 8px 24px rgba(0,0,0,0.2);
    transition: all .3s ease;
  }
  .modal.fade .modal-dialog {
    transform: scale(0.95);
    transition: transform 0.25s ease-out;
  }
  .modal.show .modal-dialog { transform: scale(1); }
  .modal-header {
    background: linear-gradient(135deg, #741791, #8c2baf);
    color: #fff;
    border-bottom: none;
    border-top-left-radius: 16px;
    border-top-right-radius: 16px;
    display: flex; align-items: center;
  }
  .modal-header .mdi {
    font-size: 1.4rem;
    margin-right: .5rem;
  }
  .modal-body { padding: 1.5rem; font-size: .95rem; }
  .modal-body p { margin-bottom: .4rem; }

  body.dark-mode .modal-content {
    background: rgba(25,25,25,0.9);
    border: 1px solid rgba(255,255,255,0.1);
    color: #f5f5f5;
    box-shadow: 0 0 25px rgba(116,23,145,0.35);
  }
  body.dark-mode .modal-header {
    background: linear-gradient(135deg, #8c2baf, #741791);
  }

  /* --- Responsivo --- */
  @media (max-width: 768px) {
    #calendar { min-height: 420px; }
    .fc .fc-toolbar-title { font-size: .9rem; }
  }

    /* --- Corregir visibilidad de horas en modo oscuro --- */
  .fc .fc-timegrid-slot-label,
  .fc .fc-timegrid-axis-frame,
  .fc .fc-timegrid-slot-label-cushion {
    color: #222; /* modo claro */
    font-weight: 500;
  }

  body.dark-mode .fc .fc-timegrid-slot-label,
  body.dark-mode .fc .fc-timegrid-axis-frame,
  body.dark-mode .fc .fc-timegrid-slot-label-cushion {
    color: #f9f9f9 !important; /* modo oscuro brillante */
  }

  /* También asegurar líneas divisorias más suaves */
  body.dark-mode .fc-theme-standard td,
  body.dark-mode .fc-theme-standard th {
    border-color: rgba(255,255,255,0.1);
  }

</style>


</head>

<body>
  <a href="#mainContent" class="visually-hidden-focusable">Saltar al contenido</a>

  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6"
       data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed">

    <aside class="left-sidebar" role="navigation" aria-label="Menú lateral">
      <?php include "include/slider.php"; ?>
    </aside>

    <div class="body-wrapper">
      <div class="topbar" role="banner" aria-label="Barra superior">
        <?php include "include/header.php"; ?>
      </div>

      <div class="container-fluid" id="mainContent">
        <div class="content-header mb-4">
          <h2 class="h4 fw-semibold mb-1">Hola, <?= htmlspecialchars($estudianteNombre) ?> 👋</h2>
          <p class="text-muted mb-3">Aquí tienes una vista rápida de tus actividades.</p>
        </div>

        <!-- Tarjetas resumen -->
        <div class="row g-3 mb-4 dash-row">
          <div class="col-lg-3 col-md-6">
            <div class="card dash-card border-0 shadow-sm p-3">
              <div class="d-flex align-items-center">
                <div class="icon bg-light-warning text-warning me-3"><i class="mdi mdi-calendar-clock-outline fs-4"></i></div>
                <div>
                  <h6 class="fw-bold mb-1">Próxima tarea</h6>
                  <div id="proximaTarea" class="small text-muted">Cargando...</div>
                  <div id="proximaFecha" class="small text-muted"></div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-3 col-md-6">
            <div class="card dash-card border-0 shadow-sm p-3">
              <div class="d-flex align-items-center">
                <div class="icon bg-light-primary text-primary me-3"><i class="mdi mdi-clipboard-list-outline fs-4"></i></div>
                <div>
                  <h6 class="fw-bold mb-1">Pendientes</h6>
                  <div id="tareasPendientes" class="small text-muted">0 tareas</div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-3 col-md-6">
            <div class="card dash-card border-0 shadow-sm p-3">
              <div class="d-flex align-items-center">
                <div class="icon bg-light-warning text-warning me-3"><i class="mdi mdi-calendar-week fs-4"></i></div>
                <div>
                  <h6 class="fw-bold mb-1">Tareas de esta semana</h6>
                  <div id="tareasSemanaCount" class="small text-muted">0 tareas</div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-3 col-md-6">
            <div class="card dash-card border-0 shadow-sm p-3">
              <div class="d-flex align-items-center">
                <div class="icon bg-light-danger text-danger me-3"><i class="mdi mdi-fire fs-4"></i></div>
                <div>
                  <h6 class="fw-bold mb-1">Prioridad alta</h6>
                  <div id="tareasAlta" class="small text-muted">0 tareas</div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Calendario -->
        <div class="card border-0 shadow-sm rounded-4">
          <div class="card-body">
            <h5 class="fw-bold mb-3 d-flex align-items-center justify-content-between">
              <span><i class="mdi mdi-calendar-month-outline me-2 text-warning"></i> Calendario semanal</span>
              <span id="calendarRange" class="small text-muted fw-normal"></span>
            </h5>
            <div id="calendar"></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Detalle Tarea -->
  <div class="modal fade" id="modalTarea" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <i class="mdi mdi-clipboard-text-outline"></i>
          <h5 class="modal-title fw-bold mb-0" id="tareaTitulo">Detalle de tarea</h5>
          <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body" id="tareaDetalle"></div>
      </div>
    </div>
  </div>


  <?php include "include/menu-inferior.php"; ?>

  <script src="../src/assets/libs/jquery/dist/jquery.min.js"></script>
  <script src="../src/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../src/assets/js/sidebarmenu.js"></script>
  <script src="../src/assets/js/app.min.js"></script>
  <script src="../src/assets/libs/simplebar/dist/simplebar.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/locales/es.global.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    const USER_ID = <?= $estudianteId ?>;
  </script>
  <script src="../js/dashboard.js"></script>
  <script src="../js/app.js"></script>
</body>
</html>
