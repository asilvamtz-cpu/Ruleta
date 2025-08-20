<?php
// Conexión a la base de datos
$conexion = new mysqli("localhost", "usuario", "contraseña", "nombre_base_datos");
if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}
$resultado = $conexion->query("SELECT nombre FROM participantes");
$participantes = [];
while ($row = $resultado->fetch_assoc()) {
    $participantes[] = $row;
}
echo json_encode($participantes);
$conexion->close();
?>
