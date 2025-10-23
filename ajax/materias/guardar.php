<?php
header('Content-Type: application/json');
require_once '../conexion.php';

$id         = (int)($_POST['id'] ?? 0);
$nombre     = trim($_POST['nombre'] ?? '');
$color      = trim($_POST['color'] ?? '');
$usuario_id = (int)($_POST['usuario_id'] ?? 0);

// 🔍 Depuración temporal
error_log("🟣 GUARDAR: id=$id, usuario_id=$usuario_id, nombre=$nombre, color=$color");

if (!$usuario_id || !$nombre || !$color) {
  echo json_encode(['ok' => false, 'msg' => 'Datos inválidos']);
  exit;
}

// Insertar o actualizar
if ($id > 0) {
  $stmt = mysqli_prepare($conexion, "UPDATE materias SET nombre=?, color=? WHERE id=? AND usuario_id=?");
  mysqli_stmt_bind_param($stmt, 'ssii', $nombre, $color, $id, $usuario_id);
  $ok = mysqli_stmt_execute($stmt);
  $msg = $ok ? 'Materia actualizada correctamente' : 'Error al actualizar';
} else {
  $stmt = mysqli_prepare($conexion, "INSERT INTO materias (usuario_id, nombre, color, creado) VALUES (?, ?, ?, NOW())");
  mysqli_stmt_bind_param($stmt, 'iss', $usuario_id, $nombre, $color);
  $ok = mysqli_stmt_execute($stmt);
  $msg = $ok ? 'Materia registrada correctamente' : 'Error al registrar';
}

echo json_encode(['ok' => $ok, 'msg' => $msg]);
mysqli_close($conexion);
?>
