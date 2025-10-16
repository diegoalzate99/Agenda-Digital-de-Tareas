
<!-- CARRITO -->
<!-- CARRITO -->
<div class="offcanvas offcanvas-end" data-bs-scroll="true" tabindex="-1" id="offcanvasCart">
  <div class="offcanvas-header justify-content-between">
    <h4 class="mb-0">Mi carrito</h4>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
    <ul id="cartList" class="list-group mb-3">
      <!-- items por JS -->
    </ul>
    <div class="d-flex justify-content-between align-items-center mb-3">
      <span>Total</span>
      <strong id="cartTotalAmount">$0</strong>
    </div>
    <div class="d-grid gap-2">
      <button class="btn btn-outline-secondary" type="button" onclick="App.clearCart()">Vaciar carrito</button>
      <button class="btn btn-primary" type="button">Continuar al pago</button>
    </div>
  </div>
</div>


<!-- MENU DESPLEGABLE -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar">
  <div class="offcanvas-header justify-content-between">
    <h4 class="fw-normal text-uppercase fs-6">Menu</h4>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
    <!-- … tu menú de categorías … -->
  </div>
</div>

<!-- CABECERA -->
<header>
  <div class="container-fluid">
    <div class="row py-3"><!-- sin border-bottom -->
      <!-- Logo y Botón de Menú -->
      <div class="col-sm-4 col-lg-2 text-center text-sm-start d-flex gap-3 justify-content-center justify-content-md-start">
        <div class="d-flex align-items-center my-3 my-sm-0">
          <a href="index.php">
            <img id="logoModo" src="/futro/imagenes-principales/logof.png" alt="logo" class="img-fluid ms-2" style="height:35px;">
          </a>
        </div>
        <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar">
          <i class="mdi mdi-menu mdi-24px"></i>
        </button>
      </div>

      <!-- Barra de Búsqueda -->
      <div class="col-12 col-sm-10 offset-sm-1 offset-md-0 col-lg-5">
        <div class="search-bar d-flex align-items-center bg-light dark-bg-dark p-2 rounded-4 flex-wrap flex-md-nowrap gap-2">
          <select class="form-select d-none d-md-block border-0 bg-transparent text-dark dark-text-white" style="width:30%;">
            <option>Categorías</option>
            <option>Groceries</option>
            <option>Drinks</option>
            <option>Chocolates</option>
          </select>
          <form id="search-form" class="d-flex flex-grow-1" action="index.php" method="post">
            <input type="text" id="search-input" name="busqueda"
              class="form-control border-0 bg-transparent text-dark dark-text-white me-2"
              placeholder="¿Qué buscas?">
            <button type="submit" id="search-icon"
              class="btn p-0 border-0 bg-transparent text-dark dark-text-white">
              <i class="mdi mdi-magnify mdi-24px"></i>
            </button>
          </form>
        </div>
      </div>

      <!-- Navegación Principal -->
      <div class="col-lg-3">
        <ul class="navbar-nav list-unstyled d-flex flex-row gap-3 gap-lg-5 justify-content-center flex-wrap align-items-center mb-0 fw-bold text-uppercase text-dark">
          <li class="nav-item active"><a href="index.php" class="nav-link">Home</a></li>
          <li class="nav-item active"><a href="tienda.php" class="nav-link">Tienda</a></li>
        </ul>
      </div>

      <!-- Usuario / Tema / Carrito -->
      <div class="col-sm-8 col-lg-2 d-flex gap-3 align-items-center justify-content-center justify-content-sm-end">
        <div class="dropdown">
          <a class="p-2 mx-1 dropdown-toggle text-decoration-none" href="#" id="dropdownUser" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="mdi mdi-account-outline mdi-24px"></i>
          </a>
          <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="dropdownUser">
            <?php if (!empty($logueado)): ?>
              <li><h6 class="dropdown-header">Hola, <?= htmlspecialchars($nombreUsuario??'Usuario') ?></h6></li>
              <li><a class="dropdown-item" href="perfil.php"><i class="mdi mdi-account"></i> Mi perfil</a></li>
              <li><a class="dropdown-item" href="deseos.php"><i class="mdi mdi-heart-outline"></i> Mis productos guardados</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item text-danger" href="logout.php"><i class="mdi mdi-logout"></i> Cerrar sesión</a></li>
            <?php else: ?>
              <li><a class="dropdown-item" href="login.php"><i class="mdi mdi-login"></i> Ingresar / Registrarse</a></li>
              <li><a class="dropdown-item" href="deseos.php"><i class="mdi mdi-heart-outline"></i> Mis productos guardados</a></li>
            <?php endif; ?>
          </ul>
        </div>

        <a class="dropdown-item" href="#" onclick="toggleTheme()">
          <i class="mdi mdi-theme-light-dark mdi-24px position-relative"></i>
        </a>

        <a href="#" class="p-2 mx-1 position-relative" data-bs-toggle="offcanvas" data-bs-target="#offcanvasCart">
          <i class="mdi mdi-shopping-outline mdi-24px"></i>
          <span id="cartBadgeCount"
                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-primary"></span>
        </a>

      </div>
    </div>
  </div>
</header>

<script>
function toggleTheme() {
  const body = document.body;
  const esModoOscuro = body.classList.toggle('dark-mode');
  const logo = document.getElementById('logoModo');
  logo.src = esModoOscuro ? '/futro/imagenes-principales/logof2.png' : '/futro/imagenes-principales/logof.png';


  const logo1 = document.getElementById('logoModo1');
  logo1.src = esModoOscuro ? '/futro/imagenes-principales/logof2.png' : '/futro/imagenes-principales/logof.png';

  localStorage.setItem('modoOscuro', esModoOscuro ? '1' : '0');
}
document.addEventListener("DOMContentLoaded", () => {
  const modoGuardado = localStorage.getItem('modoOscuro') === '1';
  if (modoGuardado) {
    document.body.classList.add('dark-mode');
    const logo = document.getElementById('logoModo');
    if (logo) logo.src = '/futro/imagenes-principales/logof2.png';

    const logo1 = document.getElementById('logoModo1');
    if (logo1) logo1.src = '/futro/imagenes-principales/logof2.png';
  }
});
</script>
