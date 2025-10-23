<?php
if (session_status() === PHP_SESSION_NONE) session_start();
header('Content-Type: application/json');
function json_out($a){ echo json_encode($a, JSON_UNESCAPED_UNICODE); exit; }

if (!isset($_POST['csrf']) || $_POST['csrf'] !== ($_SESSION['csrf_token'] ?? ''))
  json_out(['ok'=>false,'msg'=>'Token CSRF inválido']);

require_once __DIR__ . '/../conexion.php';
require_once __DIR__ . '/../../src/mail.php';

if (!$conexion || $conexion->connect_error)
  json_out(['ok'=>false,'msg'=>'Error de conexión a BD']);

$nombre = trim($_POST['nombre'] ?? '');
$email  = trim($_POST['email'] ?? '');
$clave  = trim($_POST['clave'] ?? '');
$code   = strtoupper(trim($_POST['code'] ?? ''));
$uid    = (int)($_POST['uid'] ?? 0);

if ($code && $uid) {
  // Paso 2: verificar código
  $q=$conexion->prepare("SELECT id FROM verif_doble_factor
                         WHERE usuario_id=? AND codigo=? AND verificado=0 AND vence>NOW()
                         ORDER BY id DESC LIMIT 1");
  $q->bind_param('is',$uid,$code); $q->execute(); $res=$q->get_result();
  if(!$res || !$res->num_rows) json_out(['ok'=>false,'msg'=>'Código inválido o expirado']);

  $conexion->query("UPDATE verif_doble_factor SET verificado=1 WHERE usuario_id=$uid");
  $_SESSION['usuario_id']=$uid;
  $q=$conexion->prepare("SELECT nombre FROM usuarios WHERE id=?"); $q->bind_param('i',$uid);
  $q->execute(); $u=$q->get_result()->fetch_assoc();
  $_SESSION['usuario_nombre']=$u['nombre'] ?? 'Usuario';
  json_out(['ok'=>true,'redirect'=>'/AgendaDigital/principal/']);
}

/* Paso 1: registro nuevo */
if ($nombre==='' || $email==='' || $clave==='') json_out(['ok'=>false,'msg'=>'Completa todos los campos.']);

$q=$conexion->prepare("SELECT id FROM usuarios WHERE correo=? LIMIT 1");
$q->bind_param('s',$email); $q->execute(); $res=$q->get_result();
if($res && $res->num_rows) json_out(['ok'=>false,'msg'=>'Este correo ya está registrado.']);

$hash=password_hash($clave,PASSWORD_DEFAULT);
$q=$conexion->prepare("INSERT INTO usuarios (nombre,correo,clave_hash,creado) VALUES (?,?,?,NOW())");
$q->bind_param('sss',$nombre,$email,$hash);
if(!$q->execute()) json_out(['ok'=>false,'msg'=>'Error al registrar usuario.']);

$uid=$q->insert_id;

// Generar código y enviar correo
$codigo=strtoupper(substr(bin2hex(random_bytes(4)),0,6));
$q2=$conexion->prepare("INSERT INTO verif_doble_factor (usuario_id,codigo,vence,verificado,creado)
                        VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 10 MINUTE), 0, NOW())");
$q2->bind_param('is',$uid,$codigo); $q2->execute();

enviar_correo($email,'Verifica tu cuenta – Agenda Digital',
  "Tu código de verificación es <b>$codigo</b>. Vence en 10 minutos.<br><br>
   No compartas este código con nadie.<br>Si no fuiste tú, ignora este mensaje.");

json_out(['need_verif'=>true,'uid'=>$uid]);
