<?php
if (session_status()===PHP_SESSION_NONE) session_start();
header('Content-Type: application/json');
function out($a){ echo json_encode($a,JSON_UNESCAPED_UNICODE); exit; }

if (!isset($_POST['csrf']) || $_POST['csrf']!==($_SESSION['csrf_token']??'')) out(['ok'=>false,'msg'=>'Token inválido']);
require_once __DIR__.'/../conexion.php';

$uid=(int)($_POST['uid']??0);
$clave=trim($_POST['clave']??'');
if($uid<=0||strlen($clave)<6) out(['ok'=>false,'msg'=>'Contraseña no válida']);

$hash=password_hash($clave,PASSWORD_BCRYPT);

$q=$conexion->prepare("UPDATE usuarios SET clave_hash=? WHERE id=? LIMIT 1");
$q->bind_param('si',$hash,$uid);
$q->execute();

out(['ok'=>true,'msg'=>'Contraseña actualizada correctamente']);
