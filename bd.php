<?php

// Conexión a la base de datos
$servername = "localhost:3306";
$username = "base-ruleta";
$password = "Lsdn8%806";
$dbname = "Ruleta-kyndryl";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>