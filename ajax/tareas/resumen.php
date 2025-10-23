<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../conexion.php';

$data = json_decode(file_get_contents('php://input'), true);
$usuario_id = (int)($data['usuario_id'] ?? 0);

if ($usuario_id <= 0) {
  echo json_encode(['ok' => false, 'msg' => 'Usuario inválido']);
  exit;
}

// Próxima tarea
$sqlProx = "SELECT titulo, fecha FROM tareas
            WHERE usuario_id=? AND estado='pendiente' AND fecha >= NOW()
            ORDER BY fecha ASC LIMIT 1";
$stmt = $conexion->prepare($sqlProx);
$stmt->bind_param('i', $usuario_id);
$stmt->execute();
$prox = $stmt->get_result()->fetch_assoc();

// Pendientes
$sqlPend = "SELECT COUNT(*) AS c FROM tareas WHERE usuario_id=? AND estado='pendiente'";
$stmt = $conexion->prepare($sqlPend);
$stmt->bind_param('i', $usuario_id);
$stmt->execute();
$pend = $stmt->get_result()->fetch_assoc()['c'] ?? 0;

// Prioridad alta
$sqlAlta = "SELECT COUNT(*) AS c FROM tareas WHERE usuario_id=? AND prioridad='alta'";
$stmt = $conexion->prepare($sqlAlta);
$stmt->bind_param('i', $usuario_id);
$stmt->execute();
$alta = $stmt->get_result()->fetch_assoc()['c'] ?? 0;

echo json_encode([
  'ok' => true,
  'proxima' => $prox,
  'pendientes' => $pend,
  'alta' => $alta
], JSON_UNESCAPED_UNICODE);
