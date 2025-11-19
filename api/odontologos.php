<?php
include 'conexion.php';
header('Content-Type: application/json; charset=UTF-8');

// 🔹 Función para responder en formato JSON
function responder($data) {
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

// 🔹 Obtener datos (GET)
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (isset($_GET['id'])) {
        // Ver odontólogo por ID
        $id = intval($_GET['id']);
        $stmt = $conexion->prepare("SELECT * FROM odontologos WHERE id_odontologo = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $resultado = $stmt->get_result()->fetch_assoc();
        responder($resultado ?: ["error" => "Odontólogo no encontrado"]);
    } 
    
    elseif (isset($_GET['buscar'])) {
        // Buscar por nombre
        $b = "%{$_GET['buscar']}%";
        $stmt = $conexion->prepare("SELECT * FROM odontologos WHERE nombre_completo LIKE ?");
        $stmt->bind_param("s", $b);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        responder($res);
    } 
    
    elseif (isset($_GET['eliminar'])) {
        // Eliminar odontólogo
        $id = intval($_GET['eliminar']);
        $stmt = $conexion->prepare("DELETE FROM odontologos WHERE id_odontologo = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        responder(["mensaje" => "🗑️ Odontólogo eliminado correctamente"]);
    } 
    
    else {
        // Listar todos
        $sql = $conexion->query("SELECT * FROM odontologos ORDER BY id_odontologo DESC");
        $res = $sql->fetch_all(MYSQLI_ASSOC);
        responder($res);
    }
}

// 🔹 Crear o editar (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id_odontologo'] ?? null;
    $nombre = trim($_POST['nombre_completo'] ?? '');
    $esp = trim($_POST['especialidad'] ?? '');
    $tel = trim($_POST['telefono'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $horario = trim($_POST['horario_atencion'] ?? '');
    $disp = $_POST['disponibilidad'] ?? 'disponible';

    // Validación mínima
    if (empty($nombre) || empty($esp) || empty($tel) || empty($correo)) {
        responder(["error" => "Por favor, complete todos los campos requeridos."]);
    }

    if ($id) {
        // Actualizar odontólogo
        $stmt = $conexion->prepare("UPDATE odontologos 
            SET nombre_completo=?, especialidad=?, telefono=?, correo=?, horario_atencion=?, disponibilidad=? 
            WHERE id_odontologo=?");
        $stmt->bind_param("ssssssi", $nombre, $esp, $tel, $correo, $horario, $disp, $id);
        $stmt->execute();
        responder(["mensaje" => "✅ Odontólogo actualizado correctamente"]);
    } 
    else {
        // Crear odontólogo
        $stmt = $conexion->prepare("INSERT INTO odontologos (nombre_completo, especialidad, telefono, correo, horario_atencion, disponibilidad)
            VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $nombre, $esp, $tel, $correo, $horario, $disp);
        $stmt->execute();
        responder(["mensaje" => "🆕 Odontólogo agregado exitosamente"]);
    }
}

// 🔹 Cerrar conexión
$conexion->close();
?>
