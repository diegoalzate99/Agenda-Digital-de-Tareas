<?php
// _auth_guard.php — Protección de vistas privadas en AgendaDigital

if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '../../ajax/conexion.php'; // ajusta la ruta si hace falta

// Tiempo máximo sin actividad (en minutos)
define('MAX_INACTIVIDAD', 15);

// Página de login (ajusta la ruta si cambias)
$LOGIN_URL = '/AgendaDigital/login/';

// Si el usuario ya está logueado y la sesión sigue activa:
if (!empty($_SESSION['usuario_id'])) {
  // Verificar inactividad
  if (isset($_SESSION['ultimo_movimiento'])) {
    $inactivo = (time() - $_SESSION['ultimo_movimiento']) / 60;
    if ($inactivo > MAX_INACTIVIDAD) {
      session_unset();
      session_destroy();
      setcookie('device_token', '', time() - 3600, '/');
      header("Location: $LOGIN_URL?timeout=1");
      exit;
    }
  }

  // Refrescar el tiempo de actividad
  $_SESSION['ultimo_movimiento'] = time();
  return; // ✅ Ya autenticado, seguimos con la página
}

// Si no hay sesión, verificar si hay token recordado
if (empty($_SESSION['usuario_id']) && !empty($_COOKIE['device_token'])) {
  $token_raw = $_COOKIE['device_token'];
  $token_hash = hash('sha256', $token_raw);

  $q = $conexion->prepare("SELECT t.usuario_id, u.nombre, u.correo
                           FROM tokens_sesion t
                           JOIN usuarios u ON u.id = t.usuario_id
                           WHERE t.token=? AND t.valido_hasta > NOW()
                           LIMIT 1");
  $q->bind_param('s', $token_hash);
  $q->execute();
  $res = $q->get_result();

  if ($res && $res->num_rows) {
    // ✅ Token válido, restaurar sesión
    $u = $res->fetch_assoc();
    session_regenerate_id(true);
    $_SESSION['usuario_id'] = (int)$u['usuario_id'];
    $_SESSION['usuario_nombre'] = $u['nombre'];
    $_SESSION['usuario_correo'] = $u['correo'];
    $_SESSION['ultimo_movimiento'] = time();

    // Renovar vigencia del token (15 días más)
    $conexion->query("UPDATE tokens_sesion 
                      SET valido_hasta = DATE_ADD(NOW(), INTERVAL 15 DAY)
                      WHERE token='$token_hash'");

    // Actualizar cookie
    setcookie('device_token', $token_raw, [
      'expires'  => time() + 1296000, // 15 días
      'path'     => '/',
      'secure'   => isset($_SERVER['HTTPS']),
      'httponly' => true,
      'samesite' => 'Lax'
    ]);

    return; // ✅ Continuar normalmente
  }
}

// Si llegamos hasta aquí → no hay sesión ni token válido
// Evitar bucle: solo redirigir si NO estamos en el login
$current = strtolower($_SERVER['SCRIPT_NAME'] ?? '');
if (strpos($current, '/AgendaDigital/login/') === false && strpos($current, '/AgendaDigital/registrarme/') === false) {
  header("Location: $LOGIN_URL");
  exit;
}
?>
