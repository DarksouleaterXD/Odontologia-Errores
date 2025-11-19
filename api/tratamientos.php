<?php
include 'conexion.php';
header('Content-Type: application/json; charset=utf-8');

// ✅ Función para enviar respuestas JSON más limpias
function respuesta($data, $status = 200) {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    switch ($_SERVER['REQUEST_METHOD']) {

        // 🔹 LISTAR, BUSCAR, OBTENER, ELIMINAR
        case 'GET':
            if (isset($_GET['id'])) {
                // Obtener tratamiento por ID
                $stmt = $conexion->prepare("SELECT * FROM tratamientos WHERE id_tratamiento = ?");
                $stmt->bind_param("i", $_GET['id']);
                $stmt->execute();
                $res = $stmt->get_result()->fetch_assoc();
                respuesta($res ?: ["mensaje" => "No encontrado"]);

            } elseif (isset($_GET['buscar'])) {
                // Buscar por nombre
                $busqueda = "%" . $_GET['buscar'] . "%";
                $stmt = $conexion->prepare("SELECT * FROM tratamientos WHERE nombre_tratamiento LIKE ?");
                $stmt->bind_param("s", $busqueda);
                $stmt->execute();
                $res = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
                respuesta($res);

            } elseif (isset($_GET['eliminar'])) {
                // Eliminar tratamiento
                $stmt = $conexion->prepare("DELETE FROM tratamientos WHERE id_tratamiento = ?");
                $stmt->bind_param("i", $_GET['eliminar']);
                $ok = $stmt->execute();
                respuesta(["mensaje" => $ok ? "Tratamiento eliminado correctamente" : "Error al eliminar"]);

            } else {
                // Listar todos
                $sql = $conexion->query("SELECT * FROM tratamientos ORDER BY id_tratamiento DESC");
                $res = [];
                while ($fila = $sql->fetch_assoc()) $res[] = $fila;
                respuesta($res);
            }
            break;

        // 🔹 CREAR O EDITAR
        case 'POST':
            $id = $_POST['id_tratamiento'] ?? null;
            $nombre = trim($_POST['nombre_tratamiento'] ?? '');
            $descripcion = trim($_POST['descripcion'] ?? '');
            $costo = $_POST['costo'] ?? 0;
            $duracion = trim($_POST['duracion'] ?? '');

            // Validación simple
            if ($nombre === '' || $costo === '') {
                respuesta(["mensaje" => "Faltan datos requeridos (nombre o costo)."], 400);
            }

            if ($id) {
                // Actualizar tratamiento existente
                $stmt = $conexion->prepare("UPDATE tratamientos SET nombre_tratamiento=?, descripcion=?, costo=?, duracion=? WHERE id_tratamiento=?");
                $stmt->bind_param("ssdsi", $nombre, $descripcion, $costo, $duracion, $id);
                $ok = $stmt->execute();
                respuesta(["mensaje" => $ok ? "Tratamiento actualizado correctamente" : "Error al actualizar"]);

            } else {
                // Crear nuevo tratamiento
                $stmt = $conexion->prepare("INSERT INTO tratamientos (nombre_tratamiento, descripcion, costo, duracion) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("ssds", $nombre, $descripcion, $costo, $duracion);
                $ok = $stmt->execute();
                respuesta(["mensaje" => $ok ? "Tratamiento creado correctamente" : "Error al crear"]);
            }
            break;

        default:
            respuesta(["mensaje" => "Método no permitido"], 405);
    }

} catch (Exception $e) {
    respuesta(["mensaje" => "Error interno: " . $e->getMessage()], 500);
}

$conexion->close();
?>
