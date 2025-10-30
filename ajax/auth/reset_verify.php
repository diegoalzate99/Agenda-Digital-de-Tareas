<?php
if (session_status()===PHP_SESSION_NONE) session_start();
header('Content-Type: application/json');
function out($a){ echo json_encode($a,JSON_UNESCAPED_UNICODE); exit; }

if (!isset($_POST['csrf']) || $_POST['csrf']!==($_SESSION['csrf_token']??'')) out(['ok'=>false,'msg'=>'Token inválido']);
require_once __DIR__.'/../conexion.php';

$uid=(int)($_POST['uid']??0);
$code=strtoupper(trim($_POST['code']??''));
if($uid<=0||$code==='') out(['ok'=>false,'msg'=>'Datos incompletos']);

$q=$conexion->prepare("SELECT id FROM recuperar_clave 
                       WHERE usuario_id=? AND token=? AND usado=0 AND vence>NOW()
                       ORDER BY id DESC LIMIT 1");
$q->bind_param('is',$uid,$code);
$q->execute(); 
$r=$q->get_result();
$row=$r?$r->fetch_assoc():null;
if(!$row) out(['ok'=>false,'msg'=>'Código inválido o expirado']);

$q=$conexion->prepare("UPDATE recuperar_clave SET usado=1 WHERE id=?");
$q->bind_param('i',$row['id']); 
$q->execute();

out(['ok'=>true,'uid'=>$uid]);
