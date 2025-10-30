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
:root{
  --brand:#7A3FFF; /* morado principal */
}

/* Fondo general con degradado */
body{
  background: linear-gradient(120deg, #d6c7ff 0%, #ffffff 80%);
  min-height:100vh;
  display:flex;
  align-items:center;
  justify-content:center;
  padding:24px;
}

/* Tarjeta principal */
.form-shell{
  width:min(460px,100%);
  background:#fff;
  padding:40px;
  border-radius:22px;
  box-shadow:0 24px 70px rgba(16,24,40,.10);
  position:relative;
  z-index:1;
}

h1{
  font-weight:800;
  font-size:28px;
  color:#2b2b2b;
}
.text-muted{ color:#667085!important; }
.form-control{ height:44px; border-radius:12px; }

/* Botón principal */
.btn-brand{
  background: linear-gradient(90deg, #7A3FFF 0%, #9C6BFF 100%);
  color:#fff!important;
  border:0;
  border-radius:12px;
  font-weight:700;
  height:44px;
  box-shadow:0 10px 20px rgba(122,63,255,.25);
}
.btn-brand:hover{
  filter:brightness(.97);
  box-shadow:0 12px 24px rgba(122,63,255,.35);
}

/* Campo de contraseña con botón de ojo */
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

.hidden{display:none!important;}
.alert{border-radius:12px;padding:.6rem .9rem;}
</style>
</head>
<body>

<div class="form-shell">
  <h1>Crear cuenta</h1>
  <p class="text-muted mb-4">Regístrate para comenzar a usar Agenda Digital.</p>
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
      ¿Ya tienes cuenta? <a href="/AgendaDigital/" class="link">Inicia sesión</a>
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
