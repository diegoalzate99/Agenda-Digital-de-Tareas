<?php
require_once __DIR__ . '/../conexion.php';
header('Content-Type: application/json');

$usuario_id = (int)($_POST['usuario_id'] ?? 0);
if ($usuario_id <= 0) {
  echo json_encode([]);
  exit;
}

$sql = "SELECT 
          t.id,
          t.titulo,
          t.descripcion,
          t.fecha AS start,
          t.hora_fin AS end,
          t.prioridad,
          m.color AS color_materia
        FROM tareas t
        LEFT JOIN materias m ON m.id = t.materia_id
        WHERE t.usuario_id = ?
        ORDER BY t.fecha ASC";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();

$eventos = [];
while ($row = $result->fetch_assoc()) {
  $color = $row['color_materia'] ?: '#741791';
  $eventos[] = [
    'id' => $row['id'],
    'title' => $row['titulo'],
    'start' => $row['start'],
    'end' => $row['end'],
    'descripcion' => $row['descripcion'],
    'prioridad' => $row['prioridad'],
    'backgroundColor' => $color,
    'borderColor' => $color,
    'textColor' => '#fff'
  ];
}

echo json_encode($eventos, JSON_UNESCAPED_UNICODE);
