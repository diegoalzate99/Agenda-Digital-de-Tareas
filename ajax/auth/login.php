<?php
if (session_status() === PHP_SESSION_NONE) session_start();
header('Content-Type: application/json');
function json_out($arr){ echo json_encode($arr, JSON_UNESCAPED_UNICODE); exit; }

if (!isset($_POST['csrf']) || !isset($_SESSION['csrf_token']) || $_POST['csrf'] !== $_SESSION['csrf_token'])
  json_out(['ok'=>false,'msg'=>'Token CSRF inválido']);

require_once __DIR__ . '/../conexion.php';
require_once __DIR__ . '/../../src/mail.php'; // función enviar_correo()

if (!$conexion || $conexion->connect_error)
  json_out(['ok'=>false,'msg'=>'BD no disponible']);

/* ---------------------------------------------------------- */
$email    = trim($_POST['email'] ?? '');
$pass     = (string)($_POST['password'] ?? '');
$remember = !empty($_POST['remember']);
$resend   = !empty($_POST['resend']);
$uidParam = (int)($_POST['uid'] ?? 0);

/* ────────────────────── Reenviar código ────────────────────── */
if ($resend && $uidParam>0) {
  $q = $conexion->prepare("SELECT id, correo, nombre FROM usuarios WHERE id=? LIMIT 1");
  if (!$q) json_out(['ok'=>false,'msg'=>'Error SQL: '.$conexion->error]);
  $q->bind_param('i',$uidParam);
  $q->execute();
  $res = $q->get_result();
  if(!$res || !$res->num_rows) json_out(['ok'=>false,'msg'=>'Usuario no encontrado']);
  $usr = $res->fetch_assoc();

  $code = strtoupper(substr(bin2hex(random_bytes(4)),0,6));
  $q2 = $conexion->prepare("INSERT INTO verif_doble_factor (usuario_id, codigo, vence, verificado)
                            VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 10 MINUTE), 0)");
  $q2->bind_param('is',$usr['id'],$code);
  $q2->execute();

  enviar_correo($usr['correo'], 'Código de verificación – Agenda Digital',
    "Tu código de verificación es <b>$code</b>. Vence en 10 minutos.<br><br>
    No compartas este código con nadie.<br>Si no fuiste tú, ignora este correo.");

  json_out(['need_2fa'=>true,'uid'=>$usr['id'],'msg'=>'Código reenviado por correo.']);
}

/* ────────────────────── Validar credenciales ────────────────────── */
if ($email==='' || $pass==='') json_out(['ok'=>false,'msg'=>'Completa email y contraseña']);

$q = $conexion->prepare("SELECT id, nombre, correo, clave_hash FROM usuarios WHERE correo=? LIMIT 1");
if (!$q) json_out(['ok'=>false,'msg'=>'Error SQL: '.$conexion->error]);
$q->bind_param('s',$email);
$q->execute();
$res = $q->get_result();
$u = $res ? $res->fetch_assoc() : null;

if (!$u || !password_verify($pass, $u['clave_hash']))
  json_out(['ok'=>false,'msg'=>'Credenciales inválidas']);

/* ────────────────────── Verificar token recordado ────────────────────── */
if (!empty($_COOKIE['device_token'])) {
  $token_hash = hash('sha256', $_COOKIE['device_token']);
  $q = $conexion->prepare("SELECT id FROM tokens_sesion WHERE usuario_id=? AND token=? AND valido_hasta>NOW() LIMIT 1");
  if ($q) {
    $q->bind_param('is',$u['id'],$token_hash);
    $q->execute();
    $res=$q->get_result();
    if($res && $res->num_rows){
      $_SESSION['usuario_id'] = (int)$u['id'];
      $_SESSION['usuario_nombre'] = $u['nombre'];
      json_out(['ok'=>true,'redirect'=>'/AgendaDigital/principal/']);
    }
  }
}

/* ────────────────────── Generar y enviar código 2FA ────────────────────── */
$code = strtoupper(substr(bin2hex(random_bytes(4)),0,6));
$q2 = $conexion->prepare("INSERT INTO verif_doble_factor (usuario_id, codigo, vence, verificado)
                          VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 10 MINUTE), 0)");
if (!$q2) json_out(['ok'=>false,'msg'=>'Error SQL: '.$conexion->error]);
$q2->bind_param('is',$u['id'],$code);
$q2->execute();

enviar_correo($u['correo'], 'Código de verificación – Agenda Digital',
  "Tu código de verificación es <b>$code</b>. Vence en 10 minutos.<br><br>
  No compartas este código con nadie.<br>Si no fuiste tú, ignora este correo.");

$_SESSION['login_remember'] = $remember ? 1 : 0;
$_SESSION['login_user_id']  = (int)$u['id'];

json_out(['need_2fa'=>true,'uid'=>$u['id'],'msg'=>'Código enviado a tu correo.']);
