document.addEventListener('DOMContentLoaded', () => {
    const tabla = document.getElementById('tablaHistoriales');
    const formulario = document.getElementById('formHistorial');

    if (tabla) cargarHistoriales();
    if (formulario) inicializarFormulario(formulario);
});

// =========================
//   CARGAR HISTORIALES
// =========================
async function cargarHistoriales() {
    try {
        const res = await fetch('../api/historiales.php?action=listar');
        if (!res.ok) throw new Error('Error al obtener los historiales.');
        const data = await res.json();

        const tbody = document.querySelector('#tablaHistoriales tbody');
        tbody.innerHTML = '';

        if (data.length === 0) {
            tbody.innerHTML = `<tr><td colspan="6" style="text-align:center;">No hay historiales registrados</td></tr>`;
            return;
        }

        data.forEach(historial => {
            tbody.innerHTML += `
                <tr>
                    <td>${historial.id_historial}</td>
                    <td>${historial.id_paciente}</td>
                    <td>${historial.id_odontologo}</td>
                    <td>${historial.diagnostico}</td>
                    <td>${historial.fecha}</td>
                    <td class="acciones">
                        <button class="ver" title="Ver" onclick="verHistorial(${historial.id_historial})">👁️</button>
                        <button class="eliminar" title="Eliminar" onclick="eliminarHistorial(${historial.id_historial})">🗑️</button>
                    </td>
                </tr>`;
        });
    } catch (error) {
        console.error(error);
        alert('No se pudieron cargar los historiales clínicos.');
    }
}

// =========================
//   FORMULARIO (CREAR)
// =========================
function inicializarFormulario(formulario) {
    formulario.addEventListener('submit', async e => {
        e.preventDefault();
        const datos = new FormData(formulario);

        try {
            const res = await fetch('../api/historiales.php?action=crear', {
                method: 'POST',
                body: datos
            });

            const resultado = await res.json();
            alert(resultado.mensaje);

            if (res.ok) formulario.reset();
        } catch (error) {
            console.error(error);
            alert('Ocurrió un error al guardar el historial.');
        }
    });
}

// =========================
//   ELIMINAR HISTORIAL
// =========================
async function eliminarHistorial(id) {
    if (!confirm('¿Eliminar historial clínico?')) return;

    try {
        const res = await fetch(`../api/historiales.php?action=eliminar&id=${id}`);
        const resultado = await res.json();
        alert(resultado.mensaje);
        cargarHistoriales(); // recarga la tabla sin refrescar toda la página
    } catch (error) {
        console.error(error);
        alert('No se pudo eliminar el historial.');
    }
}

// =========================
//   VER HISTORIAL
// =========================
function verHistorial(id) {
    window.location.href = `ver_historial.html?id=${id}`;
}
