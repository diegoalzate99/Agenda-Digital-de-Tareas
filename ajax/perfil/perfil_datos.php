<?php
header('Content-Type: application/json');
require_once '../conexion.php';

$data = json_decode(file_get_contents('php://input'), true);
$uid = (int)($data['uid'] ?? 0);

if(!$uid){ echo json_encode(['ok'=>false,'msg'=>'ID inválido']); exit; }

$q = $conexion->prepare("SELECT id, nombre, correo, foto FROM usuarios WHERE id=? LIMIT 1");
$q->bind_param('i',$uid);
$q->execute();
$r = $q->get_result()->fetch_assoc();

if(!$r){ echo json_encode(['ok'=>false,'msg'=>'Usuario no encontrado']); exit; }

echo json_encode(['ok'=>true,'data'=>$r]);
$conexion->close();
