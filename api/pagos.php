<?php
header('Content-Type: application/json');
include '../conexion.php';

$action = $_GET['action'] ?? '';

$response = ["status" => "error", "message" => "Acción no válida"];

switch ($action) {
    case 'listar':
        $sql = "SELECT * FROM pagos";
        $result = $conexion->query($sql);

        if ($result) {
            $pagos = [];
            while ($fila = $result->fetch_assoc()) {
                $pagos[] = $fila;
            }
            $response = ["status" => "success", "data" => $pagos];
        } else {
            $response = ["status" => "error", "message" => "Error al obtener los pagos"];
        }
        break;

    case 'crear':
        $id_paciente = $_POST['id_paciente'] ?? null;
        $id_tratamiento = $_POST['id_tratamiento'] ?? null;
        $fecha_pago = $_POST['fecha_pago'] ?? null;
        $monto = $_POST['monto'] ?? null;
        $metodo_pago = $_POST['metodo_pago'] ?? null;
        $estado = $_POST['estado'] ?? null;
        $numero_factura = $_POST['numero_factura'] ?? null;

        if ($id_paciente && $id_tratamiento && $fecha_pago && $monto) {
            $stmt = $conexion->prepare("INSERT INTO pagos (id_paciente, id_tratamiento, fecha_pago, monto, metodo_pago, estado, numero_factura) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("iisdsss", $id_paciente, $id_tratamiento, $fecha_pago, $monto, $metodo_pago, $estado, $numero_factura);

            if ($stmt->execute()) {
                $response = ["status" => "success", "message" => "Pago registrado"];
            } else {
                $response = ["status" => "error", "message" => "Error al registrar el pago"];
            }

            $stmt->close();
        } else {
            $response = ["status" => "error", "message" => "Faltan datos obligatorios"];
        }
        break;

    case 'eliminar':
        $id = $_GET['id'] ?? null;
        if ($id) {
            $stmt = $conexion->prepare("DELETE FROM pagos WHERE id_pago = ?");
            $stmt->bind_param("i", $id);

            if ($stmt->execute()) {
                $response = ["status" => "success", "message" => "Pago eliminado"];
            } else {
                $response = ["status" => "error", "message" => "Error al eliminar el pago"];
            }

            $stmt->close();
        } else {
            $response = ["status" => "error", "message" => "ID no proporcionado"];
        }
        break;
}

echo json_encode($response);
$conexion->close();
?>

