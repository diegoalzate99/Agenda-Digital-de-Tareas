// =====================
// Sidebar Toggle Persistente
// =====================
(function(){
    const WRAPPER_ID = 'main-wrapper';
    const CLASS_COLLAPSED = 'sidebar-collapsed';
    const KEY = 'sidebarState';
    const wrapper = document.getElementById(WRAPPER_ID);
    const btn = document.getElementById('sidebarTogglePersist');
    const icon = document.getElementById('sidebarToggleIcon');

    if (!wrapper) return;

    const isDesktop = () => window.matchMedia('(min-width: 1200px)').matches;
    const saved = localStorage.getItem(KEY);
    if (isDesktop() && saved === 'collapsed') wrapper.classList.add(CLASS_COLLAPSED);

    function setIcon(){
        if (!icon || !btn) return;
        const collapsed = wrapper.classList.contains(CLASS_COLLAPSED);
        icon.className = collapsed ? 'mdi mdi-menu-right mdi-24px' : 'mdi mdi-menu-open mdi-24px';
        btn.title = collapsed ? 'Expandir menú' : 'Contraer menú';
    }
    setIcon();

    btn && btn.addEventListener('click', function(){
        if (!isDesktop()) return;
        wrapper.classList.toggle(CLASS_COLLAPSED);
        localStorage.setItem(KEY, wrapper.classList.contains(CLASS_COLLAPSED) ? 'collapsed' : 'expanded');
        setIcon();
    });

    window.addEventListener('resize', () => {
        if (!isDesktop()){
            wrapper.classList.remove(CLASS_COLLAPSED);
        }else{
            if (localStorage.getItem(KEY) === 'collapsed') wrapper.classList.add(CLASS_COLLAPSED);
        }
        setIcon();
    });
})();

// =====================
// Sidebar Hover y Submenús
// =====================
(function () {
    const WRAPPER_ID = 'main-wrapper';
    const COLLAPSED_CLASS = 'sidebar-collapsed';
    const HOVER_CLASS = 'sidebar-hover';
    const wrapper = document.getElementById(WRAPPER_ID);
    const sidebar = document.querySelector('.left-sidebar');
    if (!wrapper || !sidebar) return;

    const isCollapsed = () => wrapper.classList.contains(COLLAPSED_CLASS);
    const isHoverExpanded = () => wrapper.classList.contains(HOVER_CLASS);

    function closeAllSubmenus() {
        sidebar.querySelectorAll('.collapse').forEach(el => {
            try { bootstrap.Collapse.getOrCreateInstance(el).hide(); } catch(e){}
            el.classList.remove('show');
            el.style.height = null;
        });
        sidebar.querySelectorAll('a[aria-controls]').forEach(a => {
            a.setAttribute('aria-expanded', 'false');
        });
    }

    sidebar.addEventListener('mouseenter', () => {
        if (isCollapsed()) {
            wrapper.classList.add(HOVER_CLASS);
            closeAllSubmenus();
        }
    });

    sidebar.addEventListener('mouseleave', () => {
        if (isCollapsed()) {
            wrapper.classList.remove(HOVER_CLASS);
            closeAllSubmenus();
        }
    });

    sidebar.addEventListener('show.bs.collapse', function (e) {
        if (isCollapsed() && !isHoverExpanded()) {
            e.preventDefault();
            return;
        }
        const current = e.target;
        sidebar.querySelectorAll('.collapse.show').forEach(el => {
            if (el !== current) bootstrap.Collapse.getOrCreateInstance(el).hide();
        });
        const currentId = current.id;
        sidebar.querySelectorAll('a[aria-controls]').forEach(a => {
            a.setAttribute('aria-expanded', a.getAttribute('aria-controls') === currentId ? 'true' : 'false');
        });
    });

    sidebar.addEventListener('click', function (e) {
        const trigger = e.target.closest('a[aria-controls]');
        if (!trigger) return;
        if (isCollapsed() && !isHoverExpanded()) {
            e.preventDefault();
            e.stopPropagation();
            closeAllSubmenus();
        }
    });

    document.getElementById('sidebarTogglePersist')?.addEventListener('click', function(){
        const willCollapse = !wrapper.classList.contains(COLLAPSED_CLASS);
        if (willCollapse) {
            wrapper.classList.remove(HOVER_CLASS);
            closeAllSubmenus();
        }
    });

    window.addEventListener('resize', () => {
        if (isCollapsed()) {
            wrapper.classList.remove(HOVER_CLASS);
            closeAllSubmenus();
        }
    });

    if (isCollapsed()) closeAllSubmenus();
})();

// =====================
// Theme Toggle
// =====================
(function(){
  const STORAGE_KEY = 'uiTheme';
  const root = document.documentElement;
  const btn  = document.getElementById('themeToggle');
  const icon = document.getElementById('themeToggleIcon');

  const LOGO_LIGHT = '/AgendaDigital/imagenes-principales/logof.png';
  const LOGO_DARK  = '/AgendaDigital/imagenes-principales/logof1.png';

  function setTheme(mode){
    root.classList.remove('theme-dark','theme-light');
    root.classList.add(mode === 'dark' ? 'theme-dark' : 'theme-light');
    localStorage.setItem(STORAGE_KEY, mode);

    // Ícono del botón
    if (icon) icon.className = (mode === 'dark')
      ? 'mdi mdi-weather-sunny'
      : 'mdi mdi-weather-night';

    // Cambiar logo solo del header
    const logo = document.querySelector('.topbar .header-logo');
    if (logo) {
      const newSrc = (mode === 'dark') ? LOGO_DARK : LOGO_LIGHT;
      if (logo.src.indexOf(newSrc) === -1) {
        logo.src = newSrc + '?v=' + Date.now(); // evita cache
      }
    }

    // Texto accesible del botón
    if (btn) {
      const title = (mode === 'dark') ? 'Cambiar a modo claro' : 'Cambiar a modo oscuro';
      btn.title = title;
      btn.setAttribute('aria-label', title);
    }
  }

  function applyInitialTheme(){
    const saved = localStorage.getItem(STORAGE_KEY);
    if (saved === 'dark' || saved === 'light') {
      setTheme(saved);
    } else {
      const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
      setTheme(prefersDark ? 'dark' : 'light');
    }
  }

  // Cambiar con el botón
  if (btn) {
    btn.addEventListener('click', () => {
      const isDark = root.classList.contains('theme-dark');
      setTheme(isDark ? 'light' : 'dark');
    });
  }

  // Detectar cambio del sistema en tiempo real
  const media = window.matchMedia('(prefers-color-scheme: dark)');
  media.addEventListener('change', e => {
    setTheme(e.matches ? 'dark' : 'light');
  });

  applyInitialTheme();
})();




// ===== Dropdown "portal": mueve el menú al <body> y lo posiciona fijo =====
(function () {
  const placeMenu = (btn, menu) => {
    const br = btn.getBoundingClientRect();
    // Medimos después de mostrar para conocer el ancho del menú
    const mw = menu.getBoundingClientRect().width;
    const gap = 4; // pequeño espacio
    const left = Math.max(8, br.right - mw);   // alineado a la derecha del botón
    const top  = br.bottom + gap;              // debajo del botón

    menu.style.position = 'fixed';
    menu.style.left = left + 'px';
    menu.style.top  = top  + 'px';
    menu.style.minWidth = br.width + 'px';
  };

  const onScrollOrResize = (e) => {
    const openToggle = document.querySelector('.dropdown-toggle.show, [data-bs-toggle="dropdown"].show');
    const menu = document.querySelector('.dropdown-menu.dropdown-portal.show');
    if (!openToggle || !menu) return;
    placeMenu(openToggle, menu);
  };

  document.addEventListener('show.bs.dropdown', (ev) => {
    const btn = ev.target;
    const menu = btn.nextElementSibling;
    if (!menu || !menu.classList.contains('dropdown-portal')) return;

    // Guardamos el contenedor original y movemos el menú al body
    menu.__origParent = menu.parentElement;
    document.body.appendChild(menu);
  });

  document.addEventListener('shown.bs.dropdown', (ev) => {
    const btn = ev.target;
    const menu = document.querySelector('.dropdown-menu.dropdown-portal.show');
    if (!menu) return;
    placeMenu(btn, menu);
    window.addEventListener('scroll', onScrollOrResize, { passive: true });
    window.addEventListener('resize', onScrollOrResize);
  });

  document.addEventListener('hide.bs.dropdown', (ev) => {
    const btn = ev.target;
    const menu = document.querySelector('.dropdown-menu.dropdown-portal.show');
    if (!menu) return;

    // Volvemos a su contenedor original
    if (menu.__origParent) menu.__origParent.appendChild(menu);
    // Limpiamos estilos
    menu.style.position = '';
    menu.style.left = '';
    menu.style.top = '';
    menu.style.minWidth = '';

    window.removeEventListener('scroll', onScrollOrResize);
    window.removeEventListener('resize', onScrollOrResize);
  });
})();




