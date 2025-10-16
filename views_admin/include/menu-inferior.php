<?php
// -------- Detectar y normalizar la "vista actual" --------
$uriPath     = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$currentPath = rtrim(strtolower($uriPath), '/');           // /agendadigital/tareas/lista-tareas
$currentBase = strtolower(basename($currentPath));         // lista-tareas.php
$currentStem = preg_replace('/\.php$/', '', $currentBase); // lista-tareas

// Si usas front-controller con parámetro (ajusta nombres si usas otro)
$paramNames = ['route','r','page','p','view','u'];
foreach ($paramNames as $pn) {
  if (!empty($_GET[$pn])) {
    $route = trim(strtolower((string)$_GET[$pn]), '/');
    if ($route !== '') {
      $currentPath = '/' . $route;
      $currentBase = basename($route);
      $currentStem = preg_replace('/\.php$/', '', $currentBase);
      break;
    }
  }
}

// Fallback a home en raíz exacta
if ($currentBase === '') { $currentBase = 'home.php'; $currentStem = 'home'; }

function normTargets($t){
  $items = (array)$t; $list = [];
  foreach($items as $item){
    $p = parse_url($item, PHP_URL_PATH) ?? $item;
    $p = rtrim(strtolower($p), '/');
    $b = strtolower(basename($p));
    $s = preg_replace('/\.php$/', '', $b);
    $list[] = ['path'=>$p, 'base'=>$b, 'stem'=>$s];
  }
  return $list;
}

function tabItem($href, $iconMdi, $label, $matches = null){
  global $currentPath, $currentBase, $currentStem;

  $targets = normTargets($matches ?: $href);

  $isActive = false;
  foreach($targets as $t){
    if ($currentPath === $t['path'] || $currentBase === $t['base'] || $currentStem === $t['stem']){
      $isActive = true; break;
    }
  }

  $activeCls   = $isActive ? ' active' : '';
  $ariaCurrent = $isActive ? ' aria-current="page"' : '';

  $dmList = array_map(function($t){ return isset($t['base']) ? $t['base'] : ''; }, $targets);
  $dm = htmlspecialchars(implode(',', $dmList), ENT_QUOTES, 'UTF-8');

  $hrefEsc  = htmlspecialchars($href, ENT_QUOTES, 'UTF-8');
  $iconEsc  = htmlspecialchars($iconMdi, ENT_QUOTES, 'UTF-8');
  $labelEsc = htmlspecialchars($label, ENT_QUOTES, 'UTF-8');

  echo <<<HTML
  <a class="tab-item{$activeCls}" href="{$hrefEsc}" data-match="{$dm}"{$ariaCurrent}>
    <span class="mdi {$iconEsc}"></span>
    <span>{$labelEsc}</span>
  </a>
  HTML;
}
?>
<nav class="mobile-tabbar" role="navigation" aria-label="Navegación inferior">
  <?php
    /* 1) Inicio (Dashboard) */
    tabItem('/AgendaDigital/principal/', 'mdi mdi-home-variant', 'Inicio', [
      '/AgendaDigital/principal','/AgendaDigital/principal/',
      'home.php','index.php','/'
    ]);

    /* 2) Tareas */
    tabItem('/AgendaDigital/tareas/lista-tareas.php', 'mdi mdi-clipboard-text-outline', 'Tareas', [
      '/AgendaDigital/tareas','/AgendaDigital/tareas/',
      '/AgendaDigital/tareas/lista-tareas.php',
      '/AgendaDigital/tareas/nueva-tarea.php',
      '/AgendaDigital/tareas/detalle-tarea.php',
      'lista-tareas','nueva-tarea','detalle-tarea','tareas'
    ]);

    /* 3) Calendario */
    tabItem('/AgendaDigital/calendario/index.php', 'mdi mdi-calendar-month-outline', 'Calendario', [
      '/AgendaDigital/calendario','/AgendaDigital/calendario/',
      '/AgendaDigital/calendario/index.php','calendario'
    ]);

    /* 4) Materias */
    tabItem('/AgendaDigital/materias/index.php', 'mdi mdi-book-open-outline', 'Materias', [
      '/AgendaDigital/materias','/AgendaDigital/materias/',
      '/AgendaDigital/materias/index.php',
      '/AgendaDigital/materias/nueva-materia.php',
      'materias','nueva-materia'
    ]);

    /* 5) Perfil */
    tabItem('/AgendaDigital/perfil/index.php', 'mdi mdi-account-circle', 'Perfil', [
      '/AgendaDigital/perfil','/AgendaDigital/perfil/',
      '/AgendaDigital/perfil/index.php',
      'perfil','perfil-editar'
    ]);
  ?>
</nav>
