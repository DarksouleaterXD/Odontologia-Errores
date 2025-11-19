<?php
include '../conexion.php';
header('Content-Type: application/json');
$action = $_GET['action'] ?? '';

function response($data) {
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

switch ($action) {

    /* =====================
       🔹 LISTAR USUARIOS
       ===================== */
    case 'listar':
        $sql = "SELECT id_usuario, nombre, usuario, rol, correo, estado FROM usuarios ORDER BY id_usuario DESC";
        $res = $conexion->query($sql);
        $usuarios = $res->fetch_all(MYSQLI_ASSOC);
        response($usuarios);
        break;

    /* =====================
       🔹 CREAR USUARIO
       ===================== */
    case 'crear':
        $nombre = trim($_POST['nombre'] ?? '');
        $usuario = trim($_POST['usuario'] ?? '');
        $password = $_POST['password'] ?? '';
        $rol = $_POST['rol'] ?? '';
        $correo = $_POST['correo'] ?? '';

        if (!$nombre || !$usuario || !$password) {
            response(["ok" => false, "mensaje" => "Faltan datos obligatorios"]);
        }

        $passHash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conexion->prepare("INSERT INTO usuarios (nombre, usuario, password, rol, correo) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $nombre, $usuario, $passHash, $rol, $correo);
        $ok = $stmt->execute();

        response(["ok" => $ok, "mensaje" => $ok ? "✅ Usuario registrado correctamente" : "❌ Error al registrar usuario"]);
        break;

    /* =====================
       🔹 VER USUARIO POR ID
       ===================== */
    case 'ver':
        $id = intval($_GET['id'] ?? 0);
        if ($id <= 0) response(["ok" => false, "mensaje" => "ID inválido"]);

        $stmt = $conexion->prepare("SELECT * FROM usuarios WHERE id_usuario = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();

        response($res->fetch_assoc() ?: ["ok" => false, "mensaje" => "Usuario no encontrado"]);
        break;

    /* =====================
       🔹 EDITAR USUARIO
       ===================== */
    case 'editar':
        $id = intval($_POST['id_usuario'] ?? 0);
        $nombre = trim($_POST['nombre'] ?? '');
        $usuario = trim($_POST['usuario'] ?? '');
        $rol = $_POST['rol'] ?? '';
        $correo = $_POST['correo'] ?? '';
        $estado = $_POST['estado'] ?? 'inactivo';

        if ($id <= 0) response(["ok" => false, "mensaje" => "ID inválido"]);

        $stmt = $conexion->prepare("UPDATE usuarios SET nombre=?, usuario=?, rol=?, correo=?, estado=? WHERE id_usuario=?");
        $stmt->bind_param("sssssi", $nombre, $usuario, $rol, $correo, $estado, $id);
        $ok = $stmt->execute();

        response(["ok" => $ok, "mensaje" => $ok ? "✅ Usuario actualizado correctamente" : "❌ Error al actualizar"]);
        break;

    /* =====================
       🔹 ELIMINAR USUARIO
       ===================== */
    case 'eliminar':
        $id = intval($_GET['id'] ?? 0);
        if ($id <= 0) response(["ok" => false, "mensaje" => "ID inválido"]);

        $stmt = $conexion->prepare("DELETE FROM usuarios WHERE id_usuario = ?");
        $stmt->bind_param("i", $id);
        $ok = $stmt->execute();

        response(["ok" => $ok, "mensaje" => $ok ? "🗑️ Usuario eliminado correctamente" : "❌ Error al eliminar"]);
        break;

    /* =====================
       🔹 LOGIN DE USUARIO
       ===================== */
    case 'login':
        $usuario = trim($_POST['usuario'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!$usuario || !$password) response(["ok" => false, "mensaje" => "Campos vacíos"]);

        $stmt = $conexion->prepare("SELECT * FROM usuarios WHERE usuario = ? AND estado = 'activo'");
        $stmt->bind_param("s", $usuario);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res->num_rows > 0) {
            $user = $res->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                session_start();
                $_SESSION['usuario'] = $user;
                response(["ok" => true, "mensaje" => "✅ Acceso permitido"]);
            }
            response(["ok" => false, "mensaje" => "Contraseña incorrecta"]);
        }

        response(["ok" => false, "mensaje" => "Usuario no encontrado o inactivo"]);
        break;

    /* =====================
       🚫 ACCIÓN NO VÁLIDA
       ===================== */
    default:
        response(["ok" => false, "mensaje" => "Acción no válida"]);
}

$conexion->close();
?>
