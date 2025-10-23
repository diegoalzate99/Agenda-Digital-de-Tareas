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
  <title>Materias • Agenda Digital</title>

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

  <style>
    /* Círculo de color centrado */
    .color-cell {
      text-align: center;
      vertical-align: middle !important;
    }
    .color-dot {
      display: inline-flex;
      justify-content: center;
      align-items: center;
      margin: auto;
      width: 22px;
      height: 22px;
      border-radius: 50%;
      border: 2px solid rgba(255, 255, 255, 0.2);
      box-shadow: 0 0 3px rgba(0, 0, 0, 0.4);
    }

    /* Paginación */
    .table-pager {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-top: .75rem;
      flex-wrap: wrap;
    }
    .table-pager .range {
      color: var(--bs-body-color, #ccc);
      font-size: 0.875rem;
      opacity: 0.85;
    }
    .table-pager .pages {
      display: flex;
      gap: 0.25rem;
    }
    .table-pager .btn-page {
      min-width: 32px;
      padding: 4px 8px;
      font-size: 0.8rem;
      border-radius: 6px;
      cursor: pointer;
    }
    .table-pager .btn-page.active {
      background-color: #ffb000;
      color: #fff;
      border: 1px solid #ffb000;
    }

    /* Círculo de color alineado a la izquierda */
    .color-cell {
      vertical-align: middle !important;
      text-align: left !important;
      padding-left: 1.25rem;
    }
    .color-dot {
      display: inline-flex;
      justify-content: center;
      align-items: center;
      width: 22px;
      height: 22px;
      border-radius: 50%;
      border: 2px solid rgba(255, 255, 255, 0.2);
      box-shadow: 0 0 4px rgba(0, 0, 0, 0.5);
    }

    /* Modal adaptable al modo oscuro o claro */
    .theme-dark .modal-content {
      background-color: #1e1e1e !important;
      color: #f0f0f0 !important;
      border: 1px solid #444 !important;
    }
    .theme-dark .modal-header {
      background-color: #2a2a2a !important;
      border-bottom: 1px solid #444;
    }
    .theme-dark .modal-footer {
      border-top: 1px solid #444;
    }
    .theme-dark .form-control,
    .theme-dark .form-control-color {
      background-color: #2a2a2a;
      color: #f0f0f0;
      border-color: #555;
    }
    .theme-dark .form-control:focus {
      border-color: #741791;
      box-shadow: 0 0 0 0.2rem rgba(116, 23, 145, 0.25);
    }

    /* Modo claro mantiene el estilo Bootstrap */
    .theme-light .modal-content {
      background-color: #fff !important;
      color: #212529 !important;
      border: 1px solid #ddd !important;
    }

  </style>

</head>

<body>
  <a href="#mainContent" class="visually-hidden-focusable">Saltar al contenido</a>

  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6"
       data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed">

    <!-- Sidebar -->
    <aside class="left-sidebar">
      <?php include "include/slider.php"; ?>
    </aside>

    <!-- Contenido -->
    <div class="body-wrapper">
      <div class="topbar">
        <?php include "include/header.php"; ?>
      </div>

      <input type="hidden" id="txt_id" name="txt_id" value="<?php echo $estudianteId; ?>">

      <div class="container-fluid" id="mainContent">
        <!-- Encabezado con botón a la derecha -->
        <div class="content-header mb-3 d-flex justify-content-between align-items-center flex-wrap">
          <div>
            <h2 class="h4 fw-semibold mb-0">Materias</h2>
            <p class="text-muted mb-0">Gestiona las materias asociadas a tu cuenta.</p>
          </div>
          <button class="btn btn-warning text-white mt-2 mt-sm-0" data-bs-toggle="modal" data-bs-target="#modalMateria">
            <i class="mdi mdi-plus"></i> Nueva Materia
          </button>
        </div>

        <!-- Buscador -->
        <!-- Buscador -->
<div class="d-flex align-items-center mb-3 flex-nowrap" style="gap: .5rem;">
  <input 
    type="text" 
    id="buscarMateria" 
    class="form-control" 
    placeholder="Buscar materia..."
    style="flex: 1;"
  >
  <button 
    id="btnBuscar" 
    class="btn btn-warning text-white fw-semibold px-4 d-flex align-items-center justify-content-center"
    style="white-space: nowrap;"
  >
   Buscar
  </button>
</div>



        <!-- Tabla -->
        <div class="card">
          <div class="card-body p-4">
            <h5 class="card-title fw-semibold mb-4">Listado de Materias</h5>

            <div class="table-responsive">
              <table id="tablaMaterias" class="table thead-warning-solid">
                <thead class="thead-warning-solid">
                  <tr>
                    <th style="width:5%;">#</th>
                    <th style="width:40%;">Nombre</th>
                    <th style="width:15%;">Color</th>
                    <th style="width:25%;">Creado</th>
                    <th style="width:15%;">Acciones</th>
                  </tr>
                </thead>
                <tbody>
                  <tr><td colspan="5" class="text-center text-muted py-4">Cargando materias...</td></tr>
                </tbody>
              </table>
            </div>

            <div id="pagerMaterias" class="table-pager">
              <div class="range small text-muted" data-role="range">Mostrando 0–0 de 0</div>
              <div class="pages btn-group" data-role="pages"></div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal -->
  <div class="modal fade" id="modalMateria" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header bg-warning text-white">
          <h5 class="modal-title" id="modalTitle">Registrar Materia</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <form id="formMateria">
            <input type="hidden" id="materiaId" name="id">
            <div class="mb-3">
              <label for="nombre" class="form-label">Nombre</label>
              <input type="text" id="nombre" name="nombre" class="form-control" required>
            </div>
            <div class="mb-3">
              <label for="color" class="form-label">Color</label>
              <input type="color" id="color" name="color" class="form-control form-control-color" value="#741791">
            </div>
            <button type="submit" class="btn btn-warning text-white w-100">Guardar</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <?php include "include/menu-inferior.php"; ?>

  <!-- JS -->
  <script src="../src/assets/libs/jquery/dist/jquery.min.js"></script>
  <script src="../src/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../src/assets/js/sidebarmenu.js"></script>
  <script src="../src/assets/js/app.min.js"></script>
  <script src="../src/assets/libs/simplebar/dist/simplebar.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="../js/app.js"></script>
  <script src="../js/materias.js"></script>
</body>
</html>
