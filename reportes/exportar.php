<?php
include '../conexion.php';

$fecha_inicio = $_GET['fecha_inicio'] ?? null;
$fecha_fin = $_GET['fecha_fin'] ?? null;
$json = isset($_GET['json']) ? true : false;

// Preparar filtros
$where = '';
if ($fecha_inicio && $fecha_fin) {
    $where = "WHERE fecha_pago BETWEEN '$fecha_inicio' AND '$fecha_fin'";
}

// 1️⃣ Ingresos por tratamiento
$sql = "SELECT t.nombre_tratamiento, SUM(p.monto) as total
        FROM pagos p
        JOIN tratamientos t ON p.id_tratamiento = t.id_tratamiento
        $where
        GROUP BY t.id_tratamiento";
$res = $conexion->query($sql);
$tratamientos = [];
while($fila = $res->fetch_assoc()) $tratamientos[] = $fila;

// 2️⃣ Pacientes atendidos
$sql2 = "SELECT pa.nombre_completo as nombre, COUNT(c.id_cita) as cantidad
         FROM pacientes pa
         JOIN citas c ON pa.id_paciente = c.id_paciente
         $where
         GROUP BY pa.id_paciente";
$res2 = $conexion->query($sql2);
$pacientes = [];
while($fila = $res2->fetch_assoc()) $pacientes[] = $fila;

if ($json) {
    echo json_encode(['tratamientos'=>$tratamientos, 'pacientes'=>$pacientes]);
    exit;
}

// Exportar a Excel
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Reporte_odontologia.xls");

echo "Tratamiento\tTotal\n";
foreach($tratamientos as $t) echo "{$t['nombre_tratamiento']}\t{$t['total']}\n";

echo "\nPacientes\tCantidad de citas\n";
foreach($pacientes as $p) echo "{$p['nombre']}\t{$p['cantidad']}\n";
