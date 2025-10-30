<?php
session_start();

require_once __DIR__ . '/_auth_guard.php';

$uid = $_SESSION['estudiante_id'];
$nombre = $_SESSION['estudiante_nombre'] ?? '';
$correo = $_SESSION['estudiante_correo'] ?? '';
?>

<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mi Perfil • Agenda Digital</title>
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
    .perfil-avatar { width:120px; height:120px; border-radius:50%; object-fit:cover; }
    .avatar-list img { width:70px; height:70px; border-radius:50%; margin:5px; cursor:pointer; border:2px solid transparent; }
    .avatar-list img.active { border-color:#741791; }
  </style>
</head>

<body>
  <div class="page-wrapper" id="main-wrapper">
    <?php include "include/slider.php"; ?>
    <div class="body-wrapper">
      <?php include "include/header.php"; ?>

      <div class="container-fluid" id="mainContent">
        <h3 class="fw-semibold mb-4">Mi Perfil</h3>

        <div class="card p-4 shadow-sm">
          <div class="text-center mb-4">
            <img id="fotoActual" src="../imagenes-principales/perfil1.png" class="perfil-avatar" alt="Foto de perfil">
            <div class="avatar-list d-flex justify-content-center flex-wrap mt-3">
              <?php for($i=1;$i<=6;$i++): ?>
                <img src="../imagenes-principales/perfil<?=$i?>.png" 
                     data-foto="perfil<?=$i?>.png" 
                     alt="perfil<?=$i?>" 
                     onclick="seleccionarFoto(this)">
              <?php endfor; ?>
            </div>
          </div>

          <form id="formPerfil" class="row g-3">
            <input type="hidden" id="uid" name="uid" value="<?=$uid?>">

            <div class="col-md-6">
              <label class="form-label fw-semibold">Nombre completo</label>
              <input type="text" class="form-control" name="nombre" id="nombre" value="<?=htmlspecialchars($nombre)?>">
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold">Correo electrónico</label>
              <input type="email" class="form-control" name="correo" id="correo" value="<?=htmlspecialchars($correo)?>">
              <div class="form-text">Si cambias el correo, se enviará un código de verificación.</div>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold">Nueva contraseña</label>
              <input type="password" class="form-control" name="clave1" id="clave1" placeholder="Dejar en blanco si no deseas cambiarla">
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold">Confirmar contraseña</label>
              <input type="password" class="form-control" name="clave2" id="clave2" placeholder="Repite la nueva contraseña">
            </div>

            <div class="col-12">
              <button type="submit" class="btn btn-warning text-white"><i class="mdi mdi-content-save"></i> Guardar cambios</button>
            </div>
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
  <script src="../js/perfil.js"></script>
</body>
</html>
