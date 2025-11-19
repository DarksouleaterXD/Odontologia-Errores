 <?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// 🔸 Manejar preflight (OPTIONS)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// 🔸 Conexión a la base de datos
include("conexion.php");

// 🔹 Función para responder en formato JSON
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

// 🔹 Listar pacientes
function listarPacientes($conexion) {
    try {
        $sql = "SELECT id_paciente, nombre_completo, ci, telefono, correo, edad, sexo, direccion, ocupacion, enfermedades, alergias, tratamientos_previos 
                FROM pacientes 
                ORDER BY id_paciente DESC";
        $res = $conexion->query($sql);
        if (!$res) throw new Exception("Error en la consulta: " . $conexion->error);

        $pacientes = [];
        while ($fila = $res->fetch_assoc()) {
            $pacientes[] = $fila;
        }
        responder(true, "Pacientes cargados", $pacientes);
    } catch (Exception $e) {
        http_response_code(500);
        responder(false, "Error al cargar pacientes: " . $e->getMessage());
    }
}

// 🔹 Crear paciente
function crearPaciente($conexion) {
    try {
        $nombre = trim($_POST['nombre_completo'] ?? '');
        $ci = trim($_POST['ci'] ?? '');

        if (empty($nombre) || empty($ci)) {
            http_response_code(400);
            responder(false, "Nombre y CI son obligatorios");
        }

        // Validar correo
        $correo = $_POST['correo'] ?? '';
        if (!empty($correo) && !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            responder(false, "Correo electrónico inválido");
        }

        // Validar teléfono (solo números y longitud mínima 6)
        $telefono = $_POST['telefono'] ?? '';
        if (!empty($telefono) && !preg_match('/^\d{6,15}$/', $telefono)) {
            http_response_code(400);
            responder(false, "Teléfono inválido");
        }

        // Verificar si ya existe el CI
        $check = $conexion->prepare("SELECT id_paciente FROM pacientes WHERE ci = ?");
        $check->bind_param("s", $ci);
        $check->execute();
        $check->store_result();
        if ($check->num_rows > 0) {
            $check->close();
            http_response_code(400);
            responder(false, "Ya existe un paciente con ese CI");
        }
        $check->close();

        // Preparar inserción
        $stmt = $conexion->prepare(
            "INSERT INTO pacientes 
            (nombre_completo, ci, direccion, telefono, correo, edad, sexo, ocupacion, enfermedades, alergias, tratamientos_previos) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );

        if (!$stmt) throw new Exception("Error al preparar consulta: " . $conexion->error);

        $direccion = $_POST['direccion'] ?? '';
        $edad = !empty($_POST['edad']) ? (int)$_POST['edad'] : null;
        $sexo = $_POST['sexo'] ?? '';
        $ocupacion = $_POST['ocupacion'] ?? '';
        $enfermedades = $_POST['enfermedades'] ?? '';
        $alergias = $_POST['alergias'] ?? '';
        $tratamientos = $_POST['tratamientos_previos'] ?? '';

        $stmt->bind_param(
            "sssssisssss",
            $nombre, $ci, $direccion, $telefono, $correo, $edad, $sexo, $ocupacion, $enfermedades, $alergias, $tratamientos
        );

        if ($stmt->execute()) {
            responder(true, "Paciente registrado correctamente");
        } else {
            throw new Exception("Error al guardar: " . $stmt->error);
        }

    } catch (Exception $e) {
        http_response_code(500);
        responder(false, "Error: " . $e->getMessage());
    }
}

// 🔹 Eliminar paciente
function eliminarPaciente($conexion) {
    try {
        $input = file_get_contents("php://input");
        parse_str($input, $data);
        $id = $data['id'] ?? $_GET['id'] ?? null;

        if (!$id || !is_numeric($id)) {
            http_response_code(400);
            responder(false, "ID inválido");
        }
        $id = (int)$id;

        // Verificar si existe
        $check = $conexion->prepare("SELECT id_paciente FROM pacientes WHERE id_paciente = ?");
        $check->bind_param("i", $id);
        $check->execute();
        $check->store_result();
        if ($check->num_rows === 0) {
            $check->close();
            http_response_code(404);
            responder(false, "Paciente no encontrado");
        }
        $check->close();

        // Eliminar
        $stmt = $conexion->prepare("DELETE FROM pacientes WHERE id_paciente = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute() && $stmt->affected_rows > 0) {
            responder(true, "Paciente eliminado correctamente");
        } else {
            responder(false, "No se eliminó ningún paciente");
        }

    } catch (Exception $e) {
        http_response_code(500);
        responder(false, "Error: " . $e->getMessage());
    }
}

// ======================================================
// 🔹 MÉTODO PRINCIPAL
// ======================================================
switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        listarPacientes($conexion);
        break;
    case 'POST':
        crearPaciente($conexion);
        break;
    case 'DELETE':
        eliminarPaciente($conexion);
        break;
    default:
        http_response_code(405);
        responder(false, "Método no permitido: " . $_SERVER['REQUEST_METHOD']);
}
