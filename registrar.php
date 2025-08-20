<?php
include 'bd.php';


// Recibir datos del formulario
$nombre = $_POST['nombre'] ?? '';
$correo = $_POST['correo'] ?? '';
$telefono = $_POST['telefono'] ?? '';
$area = $_POST['area'] ?? '';
$puesto = $_POST['puesto'] ?? '';
$tipo_empresa = $_POST['tipo_empresa'] ?? '';
$portafolio = $_POST['portafolio'] ?? '';
$partnership = $_POST['partnership'] ?? '';
$llamada = $_POST['llamada'] ?? '';

// Insertar datos en la base de datos
$sql = "INSERT INTO registros (nombre, correo, telefono, area_trabajo, puesto, tipo_empresa, portafolio, partnership, llamada) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    echo "Error en la preparación de la consulta: " . $conn->error;
    $conn->close();
    exit;
}
$stmt->bind_param("sssssssss", $nombre, $correo, $telefono, $area, $puesto, $tipo_empresa, $portafolio, $partnership, $llamada);

if ($stmt->execute()) {
    echo "OK";
} else {
    echo "Error al registrar: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
