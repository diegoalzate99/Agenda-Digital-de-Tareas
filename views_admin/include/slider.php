<?php
// include/slider.php — Menú lateral con submenús colapsables por defecto

/* Detecta la página/archivo actual */
$pagina_actual = basename($_SERVER['PHP_SELF']);

/* Helpers para marcar activo/abierto */
function is_active($files){ // $files: string|array
  global $pagina_actual;
  $files = (array)$files;
  return in_array($pagina_actual, $files, true);
}
function link_collapse_classes($isOpen){
  // cuando NO está abierto => agregar "collapsed" para que se vea cerrado
  return 'sidebar-link d-flex align-items-center '.($isOpen ? '' : 'collapsed');
}
function aria_expanded($isOpen){ return $isOpen ? 'true' : 'false'; }
function submenu_classes($isOpen){
  // ul del submenu: si está abierto, añadir "show"
  return 'collapse first-level ps-4'.($isOpen ? ' show' : '');
}

/* Grupos abiertos si coincide alguna página hija */
$isTareasOpen   = is_active(['lista-tareas.php','nueva-tarea.php','detalle-tarea.php']);
$isMateriasOpen = is_active(['index.php','nueva-materia.php']) && (strpos($_SERVER['REQUEST_URI'],'/materias/') !== false);

/* Rutas (ajústalas si tu carpetado cambia) */
$base = '/AgendaDigital';
?>
<aside class="left-sidebar" data-simplebar role="navigation" aria-label="Menú lateral">
  <div class="brand-logo d-flex align-items-center justify-content-center py-3">
    <a href="<?= $base ?>/principal" class="text-center">
      <img src="<?= $base ?>/imagenes-principales/logof.png" alt="Logo Unicaribe" class="header-logo" style="max-height:45px;">
    </a>

    <!-- Cerrar (mobile) del template -->
    <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer ms-2" id="sidebarCollapse" title="Cerrar menú">
      <i class="mdi mdi-close fs-5" aria-hidden="true"></i>
    </div>
  </div>

  <nav class="sidebar-nav scroll-sidebar">
    <ul id="sidebarnav" class="pt-2">

      <!-- Home -->
      <li class="nav-small-cap"><span class="hide-menu">Home</span></li>
      <li class="sidebar-item <?= is_active(['home.php','principal.php']) ? 'active' : '' ?>">
        <a class="sidebar-link" href="<?= $base ?>/principal/">
          <i class="mdi mdi-view-dashboard-outline"></i>
          <span class="hide-menu">Dashboard</span>
        </a>
      </li>

      <!-- Gestión de Tareas -->
      <li class="nav-small-cap"><span class="hide-menu">Gestión de Tareas</span></li>

      <li class="sidebar-item">
        <a class="<?= link_collapse_classes($isTareasOpen) ?>"
           href="#submenu-tareas"
           data-bs-toggle="collapse"
           role="button"
           aria-expanded="<?= aria_expanded($isTareasOpen) ?>"
           aria-controls="submenu-tareas"
           title="Tareas">
          <span class="d-inline-flex align-items-center gap-2">
            <i class="mdi mdi-clipboard-text-outline"></i>
            <span class="hide-menu">Tareas</span>
          </span>
          <i class="mdi mdi-chevron-down menu-arrow ms-auto"></i>
        </a>
        <ul id="submenu-tareas" class="<?= submenu_classes($isTareasOpen) ?>">
          <li class="sidebar-item">
            <a href="<?= $base ?>/tareas/lista-tareas.php" class="sidebar-link">
              <i class="mdi mdi-format-list-bulleted"></i>
              <span class="hide-menu">Lista de Tareas</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a href="<?= $base ?>/tareas/nueva-tarea.php" class="sidebar-link">
              <i class="mdi mdi-plus-circle-outline"></i>
              <span class="hide-menu">Nueva Tarea</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a href="<?= $base ?>/tareas/detalle-tarea.php" class="sidebar-link">
              <i class="mdi mdi-file-document-outline"></i>
              <span class="hide-menu">Detalle de Tarea</span>
            </a>
          </li>
        </ul>
      </li>

      <!-- Calendario -->
      <li class="sidebar-item <?= (strpos($_SERVER['REQUEST_URI'],'/calendario/')!==false) ? 'active' : '' ?>">
        <a class="sidebar-link" href="<?= $base ?>/calendario/index.php">
          <i class="mdi mdi-calendar-month-outline"></i>
          <span class="hide-menu">Calendario</span>
        </a>
      </li>

      <!-- Organización -->
      <li class="nav-small-cap"><span class="hide-menu">Organización</span></li>

      <li class="sidebar-item">
        <a class="<?= link_collapse_classes($isMateriasOpen) ?>"
           href="#submenu-materias"
           data-bs-toggle="collapse"
           role="button"
           aria-expanded="<?= aria_expanded($isMateriasOpen) ?>"
           aria-controls="submenu-materias"
           title="Materias">
          <span class="d-inline-flex align-items-center gap-2">
            <i class="mdi mdi-book-open-outline"></i>
            <span class="hide-menu">Materias</span>
          </span>
          <i class="mdi mdi-chevron-down menu-arrow ms-auto"></i>
        </a>
        <ul id="submenu-materias" class="<?= submenu_classes($isMateriasOpen) ?>">
          <li class="sidebar-item">
            <a href="<?= $base ?>/materias/index.php" class="sidebar-link">
              <i class="mdi mdi-book-variant-multiple"></i>
              <span class="hide-menu">Todas las Materias</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a href="<?= $base ?>/materias/nueva-materia.php" class="sidebar-link">
              <i class="mdi mdi-plus-box-outline"></i>
              <span class="hide-menu">Nueva Materia</span>
            </a>
          </li>
        </ul>
      </li>

      <li class="sidebar-item <?= (strpos($_SERVER['REQUEST_URI'],'/etiquetas/')!==false) ? 'active' : '' ?>">
        <a class="sidebar-link" href="<?= $base ?>/etiquetas/index.php">
          <i class="mdi mdi-tag-multiple-outline"></i>
          <span class="hide-menu">Etiquetas</span>
        </a>
      </li>



      <!-- Historial / Sesiones -->
      <li class="nav-small-cap"><span class="hide-menu">Historial</span></li>

      <li class="sidebar-item <?= (strpos($_SERVER['REQUEST_URI'],'/historial/')!==false) ? 'active' : '' ?>">
        <a class="sidebar-link" href="<?= $base ?>/historial/index.php">
          <i class="mdi mdi-history"></i>
          <span class="hide-menu">Historial de Tareas</span>
        </a>
      </li>

    </ul>
  </nav>
</aside>
