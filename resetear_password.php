<?php
include 'conexion.php';

$usuario = 'admin';
$nueva_password = 'admin123';
$hash = password_hash($nueva_password, PASSWORD_DEFAULT);

$stmt = $conexion->prepare("UPDATE usuarios SET password = ? WHERE usuario = ?");
$stmt->bind_param("ss", $hash, $usuario);

if ($stmt->execute()) {
    echo "✅ Contraseña actualizada correctamente para el usuario '$usuario'<br>";
    echo "Nueva contraseña: $nueva_password<br>";
    echo "Ahora puedes eliminar este archivo por seguridad.";
} else {
    echo "❌ Error al actualizar la contraseña";
}

$conexion->close();
?>
