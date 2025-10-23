<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../conexion.php';

$data = json_decode(file_get_contents('php://input'), true);
$usuario_id = (int)($data['usuario_id'] ?? 0);

if ($usuario_id <= 0) {
  echo json_encode([]);
  exit;
}

$hoy = date('Y-m-d');
$lunes = date('Y-m-d', strtotime('monday this week', strtotime($hoy)));
$domingo = date('Y-m-d', strtotime('sunday this week', strtotime($hoy)));

$sql = "SELECT id, titulo, DATE_FORMAT(fecha, '%Y-%m-%d %H:%i') AS fecha, prioridad, estado
        FROM tareas
        WHERE usuario_id = ? AND fecha BETWEEN ? AND DATE_ADD(?, INTERVAL 1 DAY)
        ORDER BY fecha ASC";

$stmt = $conexion->prepare($sql);
$stmt->bind_param('iss', $usuario_id, $lunes, $domingo);
$stmt->execute();
$res = $stmt->get_result();

$tareas = [];
while ($row = $res->fetch_assoc()) {
  $tareas[] = $row;
}

echo json_encode($tareas, JSON_UNESCAPED_UNICODE);
