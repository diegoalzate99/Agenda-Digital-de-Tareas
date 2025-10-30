<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Restablecer contraseña • Agenda Digital</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font@7.4.47/css/materialdesignicons.min.css">
<style>
:root{
  --brand:#7A3FFF;
  --radius:22px;
}
body{
  background:linear-gradient(120deg,#d6c7ff 0%,#ffffff 80%);
  min-height:100vh;
  display:flex;
  align-items:center;
  justify-content:center;
  padding:24px;
}
.shell{
  width:min(460px,100%);
  background:#fff;
  padding:40px;
  border-radius:var(--radius);
  box-shadow:0 24px 70px rgba(16,24,40,.10);
}
h1{font-weight:800;font-size:28px;margin-bottom:8px;}
.muted{color:#667085;}
.form-control{
  height:44px;
  border-radius:12px;
  padding-right:42px; /* espacio para el ícono */
}
.btn-brand{
  background:linear-gradient(90deg,#7A3FFF 0%,#9C6BFF 100%);
  border:0;color:#fff!important;height:44px;
  border-radius:12px;font-weight:700;
  box-shadow:0 10px 20px rgba(122,63,255,.25);
}
.btn-brand:hover{filter:brightness(.97);box-shadow:0 12px 24px rgba(122,63,255,.35);}
.hidden{display:none!important;}

/* campo con icono de ojo */
.field{position:relative;}
.toggle-pass{
  position:absolute;
  top:50%;
  right:10px;
  transform:translateY(-50%);
  border:none;
  background:transparent;
  color:#7a7a7a;
  cursor:pointer;
  font-size:20px;
  line-height:1;
  display:flex;
  align-items:center;
  justify-content:center;
}
.toggle-pass:hover{color:#4b4b4b;}
</style>
</head>
<body>

<div class="shell">
  <h1>Recuperar acceso</h1>
  <p class="muted mb-4">Ingresa tu correo para recibir un código de verificación.</p>
  <div id="msg" class="alert hidden"></div>

  <!-- Paso 1: ingresar correo -->
  <form id="frmCorreo" autocomplete="off">
    <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
    <div class="mb-3">
      <label class="form-label">Correo electrónico</label>
      <input type="email" name="email" class="form-control" placeholder="tucorreo@dominio.com" required>
    </div>
    <button class="btn btn-brand w-100" type="submit" id="btnCorreo">Enviar código</button>
    <div class="text-center small mt-3">
      <a href="/AgendaDigital/">Volver al inicio de sesión</a>
    </div>
  </form>

  <!-- Paso 2: verificar código -->
  <form id="frmCodigo" class="hidden mt-4" autocomplete="off">
    <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
    <input type="hidden" name="uid" id="uid">
    <div class="muted small mb-2">Revisa tu correo, hemos enviado un código de verificación.</div>
    <div class="mb-3">
      <label class="form-label">Código recibido</label>
      <input type="text" name="code" maxlength="6" class="form-control text-center" placeholder="ABC123" required>
    </div>
    <button class="btn btn-brand w-100" id="btnCodigo" type="submit">Verificar código</button>
  </form>

  <!-- Paso 3: cambiar contraseña -->
  <form id="frmReset" class="hidden mt-4" autocomplete="off">
    <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
    <input type="hidden" name="uid" id="uid_reset">
    <div class="mb-3 field">
      <label class="form-label">Nueva contraseña</label>
      <input type="password" name="clave" id="clave" class="form-control" placeholder="••••••••" required minlength="6">
      <button type="button" class="toggle-pass" id="togglePass" aria-label="Mostrar u ocultar contraseña">
        <i class="mdi mdi-eye-outline"></i>
      </button>
    </div>
    <button class="btn btn-brand w-100" id="btnReset" type="submit">Guardar nueva contraseña</button>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="/AgendaDigital/js/reset.js"></script>

<!-- 👁️ Script para mostrar/ocultar contraseña -->
<script>
document.querySelector('#togglePass')?.addEventListener('click', function(){
  const input = document.querySelector('#clave');
  if (!input) return;
  const show = input.type === 'password';
  input.type = show ? 'text' : 'password';
  this.innerHTML = '<i class="mdi ' + (show ? 'mdi-eye-off-outline' : 'mdi-eye-outline') + '"></i>';
});
</script>

</body>
</html>
