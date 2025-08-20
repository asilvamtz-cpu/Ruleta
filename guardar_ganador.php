<?php
include 'bd.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nombre'])) {
    $nombre = $conn->real_escape_string($_POST['nombre']);
    $sql = "INSERT INTO ganadores (nombre, fecha_ganador) VALUES ('$nombre', NOW())";
    $conn->query($sql);
}
$conn->close();
?>
