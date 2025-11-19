<?php
include '../conexion.php';
header('Content-Type: application/json; charset=utf-8');

$action = $_GET['action'] ?? '';

switch ($action) {

    // 🔹 LISTAR INSUMOS
    case 'listar':
        $sql = "SELECT * FROM inventario ORDER BY id_insumo DESC";
        $res = $conexion->query($sql);
        $insumos = $res->fetch_all(MYSQLI_ASSOC);
        echo json_encode($insumos);
        break;

    // 🔹 CREAR INSUMO
    case 'crear':
        $stmt = $conexion->prepare("INSERT INTO inventario 
            (nombre_insumo, descripcion, cantidad, unidad, stock_minimo, fecha_entrada) 
            VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param(
            "ssisis", 
            $_POST['nombre_insumo'], 
            $_POST['descripcion'], 
            $_POST['cantidad'], 
            $_POST['unidad'], 
            $_POST['stock_minimo'], 
            $_POST['fecha_entrada']
        );
        $ok = $stmt->execute();
        echo json_encode([
            "ok" => $ok, 
            "mensaje" => $ok ? "✅ Insumo agregado correctamente" : "❌ Error al agregar insumo"
        ]);
        break;

    // 🔹 VER INSUMO POR ID
    case 'ver':
        $id = intval($_GET['id'] ?? 0);
        $stmt = $conexion->prepare("SELECT * FROM inventario WHERE id_insumo = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
        echo json_encode($res->fetch_assoc() ?: ["mensaje" => "No se encontró el insumo"]);
        break;

    // 🔹 EDITAR INSUMO
    case 'editar':
        $stmt = $conexion->prepare("UPDATE inventario 
            SET nombre_insumo=?, descripcion=?, cantidad=?, unidad=?, stock_minimo=?, estado=? 
            WHERE id_insumo=?");
        $stmt->bind_param(
            "ssisssi",
            $_POST['nombre_insumo'],
            $_POST['descripcion'],
            $_POST['cantidad'],
            $_POST['unidad'],
            $_POST['stock_minimo'],
            $_POST['estado'],
            $_POST['id_insumo']
        );
        $ok = $stmt->execute();
        echo json_encode([
            "ok" => $ok, 
            "mensaje" => $ok ? "✅ Insumo actualizado correctamente" : "❌ Error al actualizar insumo"
        ]);
        break;

    // 🔹 ELIMINAR INSUMO
    case 'eliminar':
        $id = intval($_GET['id'] ?? 0);
        $stmt = $conexion->prepare("DELETE FROM inventario WHERE id_insumo = ?");
        $stmt->bind_param("i", $id);
        $ok = $stmt->execute();
        echo json_encode([
            "ok" => $ok, 
            "mensaje" => $ok ? "🗑️ Insumo eliminado correctamente" : "❌ Error al eliminar insumo"
        ]);
        break;

    // 🔹 ACCIÓN NO VÁLIDA
    default:
        echo json_encode(["mensaje" => "⚠️ Acción no válida"]);
}

?>
