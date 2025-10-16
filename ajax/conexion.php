<?php
// Definir las credenciales directamente en el archivo
date_default_timezone_set('America/Bogota');
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASSWORD', 'passOffEngineDb');
define('DB_NAME', 'nameDb');

// Conexión a la base de datos
$conexion = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

// Verificar si la conexión fue exitosa
if ($conexion->connect_error) {
    die("Error en la conexión: " . $conexion->connect_error);
}
?>