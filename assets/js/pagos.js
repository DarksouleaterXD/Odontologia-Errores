// ====== Función para mostrar mensajes flotantes ======
function mostrarMensaje(texto, tipo = "info") {
    const msg = document.createElement("div");
    msg.className = `mensaje ${tipo}`;
    msg.textContent = texto;
    document.body.appendChild(msg);
    setTimeout(() => msg.classList.add("mostrar"), 100);
    setTimeout(() => msg.classList.remove("mostrar"), 3000);
    setTimeout(() => msg.remove(), 3500);
}

document.addEventListener('DOMContentLoaded', () => {
    const tabla = document.getElementById('tablaPagos');
    const formulario = document.getElementById('formPago');

    if (tabla) {
        cargarPagos();
    }

    if (formulario) {
        formulario.addEventListener('submit', async e => {
            e.preventDefault();
            const datos = new FormData(formulario);

            try {
                const res = await fetch('../api/pagos.php?action=crear', { method: 'POST', body: datos });
                const result = await res.json();

                if (result.status === "success") {
                    mostrarMensaje(result.message || "Pago registrado", "success");
                    formulario.reset();
                    cargarPagos();
                } else {
                    mostrarMensaje(result.message || "Error al registrar el pago", "error");
                }
            } catch (err) {
                console.error(err);
                mostrarMensaje("⚠️ Error de conexión", "error");
            }
        });
    }
});

async function cargarPagos() {
    try {
        const res = await fetch('../api/pagos.php?action=listar');
        const data = await res.json();

        const tbody = document.querySelector('#tablaPagos tbody');
        if (!tbody) return;
        tbody.innerHTML = '';

        data.data?.forEach(pago => {
            tbody.innerHTML += `
                <tr>
                    <td>${pago.id_pago}</td>
                    <td>${pago.id_paciente}</td>
                    <td>${pago.id_tratamiento}</td>
                    <td>${pago.fecha_pago}</td>
                    <td>${pago.monto}</td>
                    <td>${pago.metodo_pago}</td>
                    <td>${pago.estado}</td>
                    <td>${pago.numero_factura}</td>
                    <td>
                        <button onclick="editarPago(${pago.id_pago})">✏️</button>
                        <button onclick="eliminarPago(${pago.id_pago})">🗑️</button>
                    </td>
                </tr>`;
        });
    } catch (err) {
        console.error(err);
        mostrarMensaje("⚠️ Error al cargar los pagos", "error");
    }
}

async function eliminarPago(id) {
    if (!confirm("¿Eliminar pago?")) return;

    try {
        const res = await fetch(`../api/pagos.php?action=eliminar&id=${id}`);
        const result = await res.json();

        if (result.status === "success") {
            mostrarMensaje(result.message || "Pago eliminado", "success");
            cargarPagos();
        } else {
            mostrarMensaje(result.message || "Error al eliminar el pago", "error");
        }
    } catch (err) {
        console.error(err);
        mostrarMensaje("⚠️ Error de conexión", "error");
    }
}
