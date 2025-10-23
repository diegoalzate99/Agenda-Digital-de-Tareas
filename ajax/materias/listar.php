<?php
header('Content-Type: application/json');
require_once '../conexion.php';

$data = json_decode(file_get_contents('php://input'), true);
$usuario_id = (int)($data['usuario_id'] ?? 0);

if (!$usuario_id) {
  echo json_encode(['ok' => false, 'msg' => 'Usuario no válido']);
  exit;
}

$query = "SELECT id, nombre, color, creado FROM materias WHERE usuario_id = ? ORDER BY creado DESC";
$stmt = mysqli_prepare($conexion, $query);
mysqli_stmt_bind_param($stmt, 'i', $usuario_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$materias = [];
while ($row = mysqli_fetch_assoc($result)) {
  $materias[] = $row;
}

echo json_encode(['ok' => true, 'materias' => $materias], JSON_UNESCAPED_UNICODE);
mysqli_close($conexion);
?>
