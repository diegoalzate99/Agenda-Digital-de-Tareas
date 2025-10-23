<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../conexion.php'; // ✅ usa la misma conexión mysqli

try {
  // Leer el cuerpo JSON recibido
  $data = json_decode(file_get_contents("php://input"), true);
  $id = (int)($data['id'] ?? 0);

  if ($id <= 0) {
    echo json_encode(["ok" => false, "msg" => "ID de materia inválido."]);
    exit;
  }

  // Verificar si existe la materia
  $stmt = $conexion->prepare("SELECT id FROM materias WHERE id = ?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $stmt->store_result();

  if ($stmt->num_rows === 0) {
    echo json_encode(["ok" => false, "msg" => "La materia no existe o ya fue eliminada."]);
    $stmt->close();
    exit;
  }
  $stmt->close();

  // Eliminar la materia
  $stmt = $conexion->prepare("DELETE FROM materias WHERE id = ?");
  $stmt->bind_param("i", $id);
  $stmt->execute();

  if ($stmt->affected_rows > 0) {
    echo json_encode(["ok" => true, "msg" => "Materia eliminada correctamente."]);
  } else {
    echo json_encode(["ok" => false, "msg" => "No se pudo eliminar la materia."]);
  }

  $stmt->close();
  $conexion->close();

} catch (Exception $e) {
  echo json_encode(["ok" => false, "msg" => "Error: " . $e->getMessage()]);
}
