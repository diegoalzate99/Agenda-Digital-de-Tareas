<?php
require_once __DIR__ . '/../conexion.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$id = (int)($data['id'] ?? 0);
$fecha = $data['fecha'] ?? '';

if ($id <= 0 || !$fecha)
  exit(json_encode(['ok'=>false,'msg'=>'Datos inválidos']));

$q = $conexion->prepare("UPDATE tareas SET fecha=?, actualizada=NOW() WHERE id=?");
$q->bind_param('si', $fecha, $id);
$ok = $q->execute();

echo json_encode(['ok'=>$ok]);
