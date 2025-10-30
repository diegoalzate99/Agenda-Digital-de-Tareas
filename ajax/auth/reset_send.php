<?php
if (session_status()===PHP_SESSION_NONE) session_start();
header('Content-Type: application/json');
function out($a){ echo json_encode($a,JSON_UNESCAPED_UNICODE); exit; }

if (!isset($_POST['csrf']) || $_POST['csrf']!==($_SESSION['csrf_token']??'')) out(['ok'=>false,'msg'=>'Token CSRF inválido']);
require_once __DIR__.'/../conexion.php';
require_once __DIR__.'/../../src/mail.php';

$email = trim($_POST['email']??'');
if ($email==='') out(['ok'=>false,'msg'=>'Correo requerido']);

$q=$conexion->prepare("SELECT id,nombre,correo FROM usuarios WHERE correo=? LIMIT 1");
$q->bind_param('s',$email);
$q->execute();
$r=$q->get_result();
$u=$r?$r->fetch_assoc():null;
if(!$u) out(['ok'=>false,'msg'=>'No existe ninguna cuenta con ese correo']);

$token = strtoupper(substr(bin2hex(random_bytes(4)),0,6));

$q2=$conexion->prepare("INSERT INTO recuperar_clave (usuario_id, token, vence, usado)
                        VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 10 MINUTE), 0)");
$q2->bind_param('is',$u['id'],$token);
$q2->execute();

enviar_correo($u['correo'],'Código de recuperación – Agenda Digital',
  "Tu código de recuperación es <b>$token</b>.<br>Vence en 10 minutos.<br><br>
   Si no solicitaste este cambio, ignora este mensaje.");

out(['ok'=>true,'uid'=>$u['id'],'msg'=>'Código enviado a tu correo']);
