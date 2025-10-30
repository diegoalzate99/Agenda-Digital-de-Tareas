<?php
header('Content-Type: application/json');
require_once '../conexion.php';

$data = json_decode(file_get_contents('php://input'), true);
$uid = (int)($data['uid'] ?? 0);
$code = strtoupper(trim($data['code'] ?? ''));

if(!$uid || !$code){ echo json_encode(['ok'=>false,'msg'=>'Datos incompletos']); exit; }

$q = $conexion->prepare("SELECT codigo, vence, verificado FROM verif_doble_factor WHERE usuario_id=? ORDER BY id DESC LIMIT 1");
$q->bind_param('i',$uid);
$q->execute();
$r = $q->get_result()->fetch_assoc();

if(!$r) { echo json_encode(['ok'=>false,'msg'=>'No hay código pendiente']); exit; }

if($r['verificado']){ echo json_encode(['ok'=>false,'msg'=>'Código ya verificado']); exit; }
if(strtoupper($r['codigo'])!==$code){ echo json_encode(['ok'=>false,'msg'=>'Código incorrecto']); exit; }

$conexion->query("UPDATE verif_doble_factor SET verificado=1 WHERE usuario_id=$uid");

$q2 = $conexion->prepare("UPDATE usuarios u
  JOIN verif_doble_factor v ON u.id=v.usuario_id
  SET u.correo=(SELECT correo FROM verif_doble_factor WHERE usuario_id=? ORDER BY id DESC LIMIT 1)
  WHERE u.id=?");
$q2->bind_param('ii',$uid,$uid);
$q2->execute();

echo json_encode(['ok'=>true,'msg'=>'Correo actualizado correctamente']);
$conexion->close();
