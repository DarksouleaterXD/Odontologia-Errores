document.addEventListener("DOMContentLoaded", () => {
    fetch('api/pacientes.php')
        .then(res => res.json())
        .then(data => {
            document.getElementById('totalPacientes').textContent = data.total;
        });

    fetch('api/citas.php')
        .then(res => res.json())
        .then(data => {
            document.getElementById('citasHoy').textContent = data.hoy;
        });

    fetch('api/facturacion.php')
        .then(res => res.json())
        .then(data => {
            document.getElementById('ingresosMes').textContent = `$${data.mes}`;
        });

    fetch('api/tratamientos.php')
        .then(res => res.json())
        .then(data => {
            document.getElementById('tratamientosActivos').textContent = data.activos;
        });
});
