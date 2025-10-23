<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../conexion.php';

if (!empty($_COOKIE['device_token']) && isset($_SESSION['usuario_id']) && $conexion) {
  $hash = hash('sha256', $_COOKIE['device_token']);
  $q = $conexion->prepare("DELETE FROM tokens_sesion WHERE usuario_id=? AND token=?");
  $q->bind_param('is', $_SESSION['usuario_id'], $hash);
  $q->execute();
  setcookie('device_token','', time()-3600, '/', '', isset($_SERVER['HTTPS']), true);
}
$_SESSION = []; session_destroy();
header('Location: /AgendaDigital/'); exit;
