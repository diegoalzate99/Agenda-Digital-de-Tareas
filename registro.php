<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Registro • Agenda Digital</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font@7.4.47/css/materialdesignicons.min.css">
<style>
body{
  background:#f3f5f8;
  min-height:100vh;
  display:flex;
  align-items:center;
  justify-content:center;
  padding:24px;
}
.form-shell{
  width:min(460px,100%);
  background:#fff;
  padding:40px;
  border-radius:16px;
  box-shadow:0 24px 70px rgba(16,24,40,.10);
}
h1{font-weight:800;font-size:28px;}
.form-control{height:44px;border-radius:10px;}
.btn-brand{
  background:linear-gradient(90deg,#5a67f6,#6b5ff7);
  color:#fff;border:0;border-radius:10px;font-weight:700;
}
.btn-brand:hover{filter:brightness(.97);}
.hidden{display:none!important;}
/* --- botón de ojo dentro del input --- */
.field{ position:relative; }
.toggle-pass{
  position:absolute;
  right:10px;
  top:50%;
  transform:translateY(-50%);
  border:0;
  background:transparent;
  color:#888;
  cursor:pointer;
  padding:4px;
}
.toggle-pass:hover{ color:#333; }
</style>
</head>
<body>

<div class="form-shell">
  <h1>Crear cuenta</h1>
  <p class="text-muted">Regístrate para comenzar a usar Agenda Digital.</p>
  <div id="msg" class="alert hidden"></div>

  <!-- Paso 1 -->
  <form id="frmRegister" autocomplete="off">
    <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

    <div class="mb-3">
      <label class="form-label">Nombre</label>
      <input type="text" name="nombre" class="form-control" placeholder="Tu nombre completo" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Correo electrónico</label>
      <input type="email" name="email" class="form-control" placeholder="tucorreo@dominio.com" required>
    </div>

    <div class="mb-3 field">
      <label class="form-label">Contraseña</label>
      <input type="password" name="clave" id="clave" class="form-control" placeholder="••••••••" required minlength="6">
      <button type="button" class="toggle-pass" aria-label="Mostrar u ocultar contraseña">
        <i class="mdi mdi-eye-outline"></i>
      </button>
    </div>

    <button class="btn btn-brand w-100" id="btnRegister" type="submit">Registrarme</button>
    <div class="text-center mt-3 small">
      ¿Ya tienes cuenta? <a href="/AgendaDigital/">Inicia sesión</a>
    </div>
  </form>

  <!-- Paso 2 -->
  <form id="frmVerif" class="hidden mt-4" autocomplete="off">
    <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
    <input type="hidden" name="uid" id="uid">
    <div class="mb-3 text-muted small">
      Hemos enviado un código de verificación a tu <b>correo electrónico</b>.
    </div>
    <div class="mb-3">
      <label class="form-label">Código de verificación</label>
      <input type="text" name="code" class="form-control text-center" maxlength="6" placeholder="ABC123" required>
    </div>
    <button class="btn btn-brand w-100" id="btnVerif" type="submit">Verificar cuenta</button>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="/AgendaDigital/js/register.js"></script>

<!-- 👁️ Mostrar / ocultar contraseña -->
<script>
document.querySelector('.toggle-pass')?.addEventListener('click', function(){
  const input = document.querySelector('#clave');
  if (!input) return;
  const show = input.type === 'password';
  input.type = show ? 'text' : 'password';
  this.innerHTML = '<i class="mdi ' + (show ? 'mdi-eye-off-outline' : 'mdi-eye-outline') + '"></i>';
});
</script>
</body>
</html>
