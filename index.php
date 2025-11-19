<?php
session_start();
include 'conexion.php';

// Validar conexión
if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

// Validar sesión
if (!isset($_SESSION['usuario'])) {
    header("Location: usuarios/login.html");
    exit();
}

// Consultas rápidas para el Dashboard
$pacientesQuery = $conexion->query("SELECT COUNT(*) as total FROM pacientes");
$pacientes = $pacientesQuery ? $pacientesQuery->fetch_assoc()['total'] : 0;

$citasHoyQuery = $conexion->query("SELECT COUNT(*) as total FROM citas WHERE fecha = CURDATE()");
$citasHoy = $citasHoyQuery ? $citasHoyQuery->fetch_assoc()['total'] : 0;

$ingresosQuery = $conexion->query("SELECT IFNULL(SUM(monto),0) as total FROM pagos WHERE estado='Pagado' AND MONTH(fecha_pago)=MONTH(CURDATE())");
$ingresos = $ingresosQuery ? $ingresosQuery->fetch_assoc()['total'] : 0;

$tratamientosQuery = $conexion->query("SELECT COUNT(*) as total FROM tratamientos");
$tratamientosActivos = $tratamientosQuery ? $tratamientosQuery->fetch_assoc()['total'] : 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dental System - Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://kit.fontawesome.com/a81368914c.js" crossorigin="anonymous"></script>
</head>
<body>
    <div class="dashboard-container">
        <!-- Menú lateral -->
        <aside class="sidebar">
            <h2>Dental System</h2>
            <ul>
                <li><a href="index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="pacientes/pacientes.html"><i class="fas fa-user-injured"></i> Pacientes</a></li>
                <li><a href="citas/citas.html"><i class="fas fa-calendar-alt"></i> Citas</a></li>
                <li><a href="odontologos/odontologos.html"><i class="fas fa-user-md"></i> Odontólogos</a></li>
                <li><a href="tratamientos/tratamientos.html"><i class="fas fa-tooth"></i> Tratamientos</a></li>
                <li><a href="pagos/pagos.html"><i class="fas fa-dollar-sign"></i> Pagos</a></li>
                <li><a href="historiales/historiales.html"><i class="fas fa-file-medical"></i> Historias Clínicas</a></li>
                <li><a href="usuarios/usuarios.html"><i class="fas fa-users-cog"></i> Usuarios</a></li>
                <li><a href="inventario/inventario.html"><i class="fas fa-boxes"></i> Inventario</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Salir</a></li>
            </ul>
        </aside>

        <!-- Contenido principal -->
        <main class="main-content">
            <h1>Dashboard</h1>
            <div class="cards">
                <div class="card">
                    <h3>Pacientes</h3>
                    <p><?php echo $pacientes; ?></p>
                    <i class="fas fa-user-injured"></i>
                </div>
                <div class="card">
                    <h3>Citas Hoy</h3>
                    <p><?php echo $citasHoy; ?></p>
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div class="card">
                    <h3>Ingresos Mes</h3>
                    <p>$<?php echo number_format($ingresos, 2); ?></p>
                    <i class="fas fa-dollar-sign"></i>
                </div>
                <div class="card">
                    <h3>Tratamientos</h3>
                    <p><?php echo $tratamientosActivos; ?></p>
                    <i class="fas fa-tooth"></i>
                </div>
            </div>

            <section class="reportes">
                <h2>Reportes rápidos</h2>
                <ul>
                    <li><a href="reportes/reportes.html">Ver reportes completos</a></li>
                    <li><a href="pacientes/pacientes.html">Pacientes activos</a></li>
                    <li><a href="citas/citas.html">Próximas citas</a></li>
                    <li><a href="pagos/pagos.html">Pagos pendientes</a></li>
                </ul>
            </section>
        </main>
    </div>
</body>
</html>
