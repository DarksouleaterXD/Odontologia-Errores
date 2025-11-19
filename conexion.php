<?php
// Configuración de la base de datos
$host = "localhost";
$port = 3307;
$user = "root";
$password = "root123";
$database = "odontologia";

$conexion = new mysqli($host, $user, $password, $database, $port);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$conexion->set_charset("utf8mb4");

// Conexión establecida
?>
