<?php
// Script temporal para generar hash de contraseña
$password = "admin123";
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "Contraseña: $password\n";
echo "Hash: $hash\n";
echo "\nSQL para actualizar:\n";
echo "UPDATE usuarios SET password = '$hash' WHERE usuario = 'admin';\n";
?>
