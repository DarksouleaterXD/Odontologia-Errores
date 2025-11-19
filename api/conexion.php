<?php
// Desactivar display_errors para no romper el JSON
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

$host = "localhost";
$port = 3307;
$user = "root";
$pass = "root123";
$db   = "odontologia";

$conexion = new mysqli($host, $user, $pass, $db, $port);

if ($conexion->connect_error) {
    header('Content-Type: application/json');
    echo json_encode(["success" => false, "message" => "Error de conexión a la base de datos"]);
    exit;
}

$conexion->set_charset("utf8mb4");
?>
