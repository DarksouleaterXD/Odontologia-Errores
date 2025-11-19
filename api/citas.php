<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// 🔸 Manejar preflight (OPTIONS)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// 🔸 Conexión
include_once("conexion.php");

// 🔹 Función para responder en formato JSON unificado
function responder($success, $message = "", $data = []) {
    echo json_encode([
        "success" => $success,
        "message" => $message,
        "data" => $data
    ], JSON_UNESCAPED_UNICODE);
    exit();
}

// ======================================================
// 🔹 FUNCIONES CRUD
// ======================================================

// 🔹 Listar citas
function listarCitas($conexion) {
    try {
        $sql = "SELECT c.id_cita, 
                       p.nombre_completo AS paciente, 
                       o.nombre AS odontologo, 
                       c.fecha, c.hora, c.estado, c.observaciones
                FROM citas c
                JOIN pacientes p ON c.id_paciente = p.id_paciente
                JOIN odontologos o ON c.id_odontologo = o.id_odontologo
                ORDER BY c.id_cita DESC";
        
        $res = $conexion->query($sql);
        if (!$res) throw new Exception("Error en la consulta: " . $conexion->error);

        $citas = [];
        while ($fila = $res->fetch_assoc()) {
            $citas[] = $fila;
        }
        responder(true, "Citas cargadas", $citas);
    } catch (Exception $e) {
        http_response_code(500);
        responder(false, "Error al cargar citas: " . $e->getMessage());
    }
}

// 🔹 Crear nueva cita
function crearCita($conexion) {
    try {
        $data = json_decode(file_get_contents("php://input"), true);
        if (!isset($data["id_paciente"], $data["id_odontologo"], $data["fecha"], $data["hora"])) {
            http_response_code(400);
            responder(false, "Datos incompletos");
        }

        $stmt = $conexion->prepare("
            INSERT INTO citas (id_paciente, id_odontologo, fecha, hora, observaciones, estado)
            VALUES (?, ?, ?, ?, ?, 'Pendiente')
        ");
        $stmt->bind_param("iisss",
            $data["id_paciente"],
            $data["id_odontologo"],
            $data["fecha"],
            $data["hora"],
            $data["observaciones"]
        );

        if ($stmt->execute()) {
            responder(true, "Cita registrada correctamente");
        } else {
            throw new Exception("Error al registrar cita: " . $stmt->error);
        }
    } catch (Exception $e) {
        http_response_code(500);
        responder(false, $e->getMessage());
    }
}

// 🔹 Actualizar cita
function actualizarCita($conexion) {
    try {
        $data = json_decode(file_get_contents("php://input"), true);
        if (!isset($data["id_cita"], $data["fecha"], $data["hora"], $data["estado"])) {
            http_response_code(400);
            responder(false, "Datos incompletos");
        }

        $stmt = $conexion->prepare("
            UPDATE citas
            SET fecha = ?, hora = ?, estado = ?, observaciones = ?
            WHERE id_cita = ?
        ");
        $stmt->bind_param("ssssi",
            $data["fecha"],
            $data["hora"],
            $data["estado"],
            $data["observaciones"],
            $data["id_cita"]
        );

        if ($stmt->execute()) {
            responder(true, "Cita actualizada correctamente");
        } else {
            throw new Exception("Error al actualizar cita: " . $stmt->error);
        }
    } catch (Exception $e) {
        http_response_code(500);
        responder(false, $e->getMessage());
    }
}

// 🔹 Eliminar cita
function eliminarCita($conexion) {
    try {
        $id = $_GET["id"] ?? 0;
        if (!$id || !is_numeric($id)) {
            http_response_code(400);
            responder(false, "ID inválido");
        }
        $id = (int)$id;

        $stmt = $conexion->prepare("DELETE FROM citas WHERE id_cita = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute() && $stmt->affected_rows > 0) {
            responder(true, "Cita eliminada correctamente");
        } else {
            responder(false, "No se eliminó ninguna cita");
        }
    } catch (Exception $e) {
        http_response_code(500);
        responder(false, $e->getMessage());
    }
}

// ======================================================
// 🔹 MÉTODO PRINCIPAL
// ======================================================
switch ($_SERVER["REQUEST_METHOD"]) {
    case "GET":
        listarCitas($conexion);
        break;
    case "POST":
        crearCita($conexion);
        break;
    case "PUT":
        actualizarCita($conexion);
        break;
    case "DELETE":
        eliminarCita($conexion);
        break;
    default:
        http_response_code(405);
        responder(false, "Método no permitido: " . $_SERVER["REQUEST_METHOD"]);
}
?>
