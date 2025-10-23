<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
if (!empty($_SESSION['usuario_id'])) { header('Location: /AgendaDigital/principal/'); exit; }
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Agenda Digital – Iniciar sesión</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font@7.4.47/css/materialdesignicons.min.css">
<style>
:root{
  --brand:#5f6ef7;
  --hero-url: url('/AgendaDigital/img/tasks.jpg'); /* Cambia esta imagen */
  --radius: 22px;
}
body{ background:#f3f5f8; min-height:100vh; display:flex; align-items:center; justify-content:center; padding:24px; }
.auth-shell{
  width:min(1140px,100%); min-height:640px; background:#fff; border-radius:var(--radius);
  box-shadow:0 24px 70px rgba(16,24,40,.10); overflow:hidden; display:grid; grid-template-columns: 1.2fr 1fr;
}

/* Panel derecho */
.auth-hero{
  position:relative;
  background:
    radial-gradient(1200px 700px at 20% 20%, #4158d02b 0%, transparent 60%),
    radial-gradient(1000px 500px at 80% 80%, #c850c02b 0%, transparent 60%),
    linear-gradient(120deg, #3f5efb 0%, #8f94fb 60%, #3f5efb 100%);
  display:flex; align-items:flex-end; justify-content:flex-end; padding:40px;
}
.auth-hero::after{
  content:""; position:absolute; inset:0; background-image:var(--hero-url);
  background-size:cover; background-position:center; opacity:.35; mix-blend-mode:soft-light; z-index:0;
}
.auth-hero::before{
  content:""; position:absolute; inset:0;
  background: linear-gradient(135deg, rgba(15,23,42,.65), rgba(15,23,42,.35));
  z-index:0;
}
.hero-content{ position:relative; z-index:1; color:#fff; max-width:520px; text-align:right; }
.hero-title{ font-size: clamp(26px, 3.2vw, 44px); font-weight:800; line-height:1.12; text-shadow:0 2px 18px rgba(0,0,0,.35); }
.auth-hero .muted{ color:rgba(255,255,255,.9); }

/* Formulario */
.auth-form{ padding:40px 38px; display:flex; align-items:center; justify-content:center; }
.card-login{ width:min(460px,100%); }
.card-login h1{ font-size:28px; font-weight:800; margin-bottom:6px; }
.muted{ color:#667085; }
.form-control{ height:44px; border-radius:12px; }

/* Botones */
.btn-brand{
  background: linear-gradient(90deg, #5a67f6 0%, #6b5ff7 100%);
  border:0; color:#fff !important;
  height:44px; border-radius:12px; font-weight:700;
  box-shadow:0 10px 20px rgba(94,106,245,.25);
}
.btn-brand:hover{ filter:brightness(.97); box-shadow:0 12px 24px rgba(94,106,245,.28); }

/* Ojo contraseña */
.field{ position:relative; }
.field .toggle-pass{ position:absolute; right:10px; top:50%; transform:translateY(-50%); border:0; background:transparent; color:#98a2b3; }

.alert{ border-radius:12px; padding:.6rem .9rem; }
.hidden{ display:none !important; }

@media (max-width: 992px){
  .auth-shell{ grid-template-columns: 1fr; min-height:auto; }
  .auth-hero{ display:none; }
  body{ padding:16px; }
}
</style>
</head>
<body>

<div class="auth-shell">
  <aside class="auth-form">
    <div class="card-login">
      <h1>Bienvenido</h1>
      <div class="muted mb-4">Inicia sesión para gestionar tus tareas.</div>
      <div id="msg" class="alert alert-danger hidden"></div>

      <!-- Paso 1 -->
      <form id="frmLogin" autocomplete="off" novalidate>
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
        <div class="mb-3">
          <label class="form-label">Correo electrónico</label>
          <input type="email" name="email" class="form-control" placeholder="tucorreo@dominio.com" required autofocus>
        </div>
        <div class="mb-2">
          <div class="d-flex justify-content-between align-items-center">
            <label class="form-label mb-1">Contraseña</label>
            <a href="/recuperar/" class="small link">¿Olvidaste tu contraseña?</a>
          </div>
          <div class="field">
            <input type="password" name="password" id="pass" class="form-control" placeholder="••••••••" required>
            <button type="button" class="toggle-pass"><i class="mdi mdi-eye-outline"></i></button>
          </div>
        </div>
        <div class="form-check my-3">
          <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1">
          <label class="form-check-label" for="remember">Recordar sesión (15 días)</label>
        </div>
        <button class="btn btn-brand w-100" id="btnLogin" type="submit">Iniciar sesión</button>
        <div class="text-center mt-3 small">
          ¿No tienes cuenta? <a href="/AgendaDigital/registrarme/" class="link">Regístrate aquí</a>
        </div>
      </form>

      <!-- Paso 2 -->
      <form id="frm2FA" class="hidden mt-4" autocomplete="off" novalidate>
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
        <input type="hidden" name="uid" id="uid">
        <div class="muted small mb-2">Hemos enviado un código a tu <b>correo electrónico</b>.</div>
        <div class="mb-3">
          <label class="form-label">Código de verificación</label>
          <input type="text" name="code" class="form-control text-center" maxlength="6" placeholder="ABC123" required>
        </div>
        <button class="btn btn-brand w-100" id="btn2FA" type="submit">Verificar</button>
        <div class="text-center small mt-2">
          ¿No llegó? <a href="#" id="resend" class="link">Reenviar código</a>
        </div>
      </form>
    </div>
  </aside>

  <aside class="auth-hero">
    <div class="hero-content">
      <div class="hero-title">Organiza tus tareas<br>de forma sencilla</div>
      <div class="muted mt-3">Agenda Digital • Gestiona • Prioriza • Cumple tus metas</div>
    </div>
  </aside>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="/AgendaDigital/js/login.js"></script>
<script>
document.querySelector('.toggle-pass')?.addEventListener('click', function(){
  const inp = document.getElementById('pass');
  const show = inp.type === 'password';
  inp.type = show ? 'text' : 'password';
  this.innerHTML = '<i class="mdi ' + (show ? 'mdi-eye-off-outline' : 'mdi-eye-outline') + '"></i>';
});
</script>
</body>
</html>
