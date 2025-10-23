<?php
// Este archivo se incluye en todas las páginas privadas.
// Requiere que la sesión ya tenga $estudianteNombre (y opcionalmente $estudiantePrograma, $estudianteRol)
?>
<!-- Topbar única (100% ancho + clicable) -->
<div class="topbar" role="banner" aria-label="Barra de navegación superior">
  <nav class="navbar navbar-light w-100" style="height:64px;">
    <!-- LEFT | [logo centrado] | RIGHT -->
    <div class="d-flex align-items-center justify-content-between w-100 px-3 position-relative" style="height:100%; z-index:1;">

      <!-- IZQUIERDA -->
      <div class="d-flex align-items-center gap-2 flex-shrink-0" style="min-width:0;">
        <!-- Colapsar menú (desktop) -->
        <button id="sidebarTogglePersist"
          class="btn-agenda-accent btn-sm d-none d-xl-inline-flex align-items-center p-1"
          type="button" title="Contraer o expandir menú lateral" aria-label="Contraer o expandir menú lateral">
          <i id="sidebarToggleIcon" class="mdi mdi-menu-open" style="font-size:18px;" aria-hidden="true"></i>
        </button>
        <!-- Menú móvil -->
        <li class="nav-item d-block d-xl-none list-unstyled">
          <a class="nav-link sidebartoggler nav-icon-hover" id="headerCollapse" href="javascript:void(0)"
             title="Abrir menú lateral" aria-label="Abrir menú lateral">
            <i class="mdi mdi-menu" style="font-size: 1.5rem;" aria-hidden="true"></i>
          </a>
        </li>
      </div>


      <!-- LOGO CENTRADO CLICKEABLE -->
      <div class="topbar-logo-wrapper">
        <a href="/AgendaDigital/principal"
          class="navbar-brand header-logo-link"
          aria-label="Ir a la página de inicio" title="Página de inicio">
          <img src="/AgendaDigital/imagenes-principales/logof.png"
              alt="Logo Unicaribe"
              class="header-logo">
        </a>
      </div>



      <!-- DERECHA -->
      <div class="navbar-collapse justify-content-end px-0 pe-4 flex-shrink-0" id="navbarNav" style="overflow:visible; z-index:2;">
        <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end" style="overflow:visible;">
          <!-- Tema -->
          <li class="nav-item me-3">
            <button id="themeToggle" class="btn btn-icon-theme p-0" type="button"
                    aria-label="Cambiar tema entre oscuro y claro" title="Cambiar tema">
              <i id="themeToggleIcon" class="mdi mdi-weather-night" style="font-size:20px;" aria-hidden="true"></i>
            </button>
          </li>

          <!-- Usuario -->
          <li class="nav-item dropdown">
            <a class="nav-link nav-icon-hover d-flex align-items-center gap-2 flex-nowrap"
               href="#" id="dropUser" data-bs-toggle="dropdown"
               aria-expanded="false" aria-haspopup="true"
               aria-label="Abrir menú de usuario" title="Cuenta de usuario" style="min-width:0;">

              <small class="user-name d-none d-sm-inline-block fw-semibold text-truncate"
                     style="max-width: clamp(120px, 28vw, 240px); white-space: nowrap;">
                <?= htmlspecialchars($estudianteNombre ?? '') ?>
              </small>

              <img src="/AgendaDigital/src/assets/images/profile/user-1.jpg" alt="Avatar de usuario"
                   width="35" height="35" class="rounded-circle flex-shrink-0 me-3">
            </a>

            <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="dropUser">
              <div class="message-body">
                <a href="/AgendaDigital/mi-perfil/" class="d-flex align-items-center gap-2 dropdown-item" aria-label="Ver mi perfil">
                  <i class="mdi mdi-account-circle-outline fs-6" aria-hidden="true"></i>
                  <p class="mb-0 fs-3">Mi perfil</p>
                </a>
                <a href="/AgendaDigital/ajax/auth/logout.php" class="btn btn-warning mx-3 mt-2 d-block" aria-label="Cerrar sesión">
                  Cerrar sesión
                </a>
              </div>
            </div>
          </li>
        </ul>
      </div>

    </div>
  </nav>
</div>

<!-- Tooltips Bootstrap -->
<script>
document.addEventListener('DOMContentLoaded', () => {
  [...document.querySelectorAll('[data-bs-toggle="tooltip"]')]
    .forEach(el => new bootstrap.Tooltip(el));
});
</script>
