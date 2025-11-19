<?php
include '../conexion.php';
header('Content-Type: application/json; charset=utf-8');

$action = $_GET['action'] ?? '';

switch ($action) {
    // 🟢 LISTAR HISTORIALES
    case 'listar':
        $sql = "SELECT * FROM historiales ORDER BY fecha DESC";
        $res = $conexion->query($sql);

        if ($res && $res->num_rows > 0) {
            $historiales = $res->fetch_all(MYSQLI_ASSOC);
            echo json_encode($historiales);
        } else {
            echo json_encode([]);
        }
        break;

    // 🟢 CREAR HISTORIAL
    case 'crear':
        $id_paciente = $_POST['id_paciente'] ?? '';
        $id_odontologo = $_POST['id_odontologo'] ?? '';
        $diagnostico = $_POST['diagnostico'] ?? '';
        $observaciones = $_POST['observaciones'] ?? '';
        $fecha = $_POST['fecha'] ?? date('Y-m-d');

        if (!$id_paciente || !$id_odontologo || !$diagnostico) {
            echo json_encode(["mensaje" => "Campos obligatorios faltantes"]);
            exit;
        }

        $stmt = $conexion->prepare("INSERT INTO historiales (id_paciente, id_odontologo, diagnostico, observaciones, fecha) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("iisss", $id_paciente, $id_odontologo, $diagnostico, $observaciones, $fecha);

        if ($stmt->execute()) {
            echo json_encode(["mensaje" => "✅ Historial registrado correctamente"]);
        } else {
            echo json_encode(["mensaje" => "❌ Error al registrar historial"]);
        }
        $stmt->close();
        break;

    // 🟢 VER HISTORIAL POR ID
    case 'ver':
        $id = intval($_GET['id'] ?? 0);
        if ($id <= 0) {
            echo json_encode(["mensaje" => "ID inválido"]);
            exit;
        }

        $stmt = $conexion->prepare("SELECT * FROM historiales WHERE id_historial = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows > 0) {
            echo json_encode($resultado->fetch_assoc());
        } else {
            echo json_encode(["mensaje" => "Historial no encontrado"]);
        }
        $stmt->close();
        break;

    // 🟢 ELIMINAR HISTORIAL
    case 'eliminar':
        $id = intval($_GET['id'] ?? 0);
        if ($id <= 0) {
            echo json_encode(["mensaje" => "ID inválido"]);
            exit;
        }

        $stmt = $conexion->prepare("DELETE FROM historiales WHERE id_historial = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            echo json_encode(["mensaje" => "🗑️ Historial eliminado correctamente"]);
        } else {
            echo json_encode(["mensaje" => "❌ Error al eliminar historial"]);
        }
        $stmt->close();
        break;

    // 🔴 ACCIÓN NO VÁLIDA
    default:
        echo json_encode(["mensaje" => "Acción no válida"]);
        break;
}


?>
