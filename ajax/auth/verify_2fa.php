<?php
if (session_status() === PHP_SESSION_NONE) session_start();
header('Content-Type: application/json');
function json_out($a){ echo json_encode($a, JSON_UNESCAPED_UNICODE); exit; }

if (!isset($_POST['csrf']) || !isset($_SESSION['csrf_token']) || $_POST['csrf'] !== $_SESSION['csrf_token'])
  json_out(['ok'=>false,'msg'=>'Token CSRF inválido']);

require_once __DIR__ . '/../conexion.php';
if (!$conexion || $conexion->connect_error) json_out(['ok'=>false,'msg'=>'BD no disponible']);

$uid  = (int)($_POST['uid'] ?? 0);
$code = strtoupper(trim($_POST['code'] ?? ''));
if ($uid<=0 || $code==='') json_out(['ok'=>false,'msg'=>'Datos incompletos']);

/* ────────────── Validar código vigente ────────────── */
$q=$conexion->prepare("SELECT id FROM verif_doble_factor
                       WHERE usuario_id=? AND codigo=? AND verificado=0 AND vence>NOW()
                       ORDER BY id DESC LIMIT 1");
$q->bind_param('is',$uid,$code); $q->execute(); $res=$q->get_result();
$row = $res ? $res->fetch_assoc() : null;

if (!$row) json_out(['ok'=>false,'msg'=>'Código inválido o expirado']);

/* Marcar usado */
$q=$conexion->prepare("UPDATE verif_doble_factor SET verificado=1 WHERE id=?");
$q->bind_param('i',$row['id']); $q->execute();

/* Cargar usuario */
$q=$conexion->prepare("SELECT id, nombre, correo FROM usuarios WHERE id=? LIMIT 1");
$q->bind_param('i',$uid); $q->execute(); $res=$q->get_result();
$usr=$res ? $res->fetch_assoc() : null;
if(!$usr) json_out(['ok'=>false,'msg'=>'Usuario no encontrado']);

/* Crear sesión */
$_SESSION['usuario_id']     = (int)$usr['id'];
$_SESSION['usuario_nombre'] = $usr['nombre'];

/* Guardar token recordado (15 días) */
if (!empty($_SESSION['login_remember'])) {
  $token_raw  = bin2hex(random_bytes(32));
  $token_hash = hash('sha256',$token_raw);
  $ip = $_SERVER['REMOTE_ADDR'] ?? '';
  $ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
  $q=$conexion->prepare("INSERT INTO tokens_sesion (usuario_id, token, ip, navegador, valido_hasta)
                         VALUES (?, ?, ?, ?, DATE_ADD(NOW(), INTERVAL 15 DAY))");
  $q->bind_param('isss',$usr['id'],$token_hash,$ip,$ua); $q->execute();
  setcookie('device_token',$token_raw,[
    'expires'=>time()+1296000, // 15 días
    'path'=>'/',
    'secure'=>isset($_SERVER['HTTPS']),
    'httponly'=>true,
    'samesite'=>'Lax'
  ]);
}
unset($_SESSION['login_remember'], $_SESSION['login_user_id']);

json_out(['ok'=>true,'redirect'=>'/AgendaDigital/principal/']);
