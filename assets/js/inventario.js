document.addEventListener('DOMContentLoaded', () => {
    const tabla = document.getElementById('tablaInventario');
    const form = document.getElementById('formInsumo');

    // 🔹 Si hay tabla, listar insumos
    if (tabla) listarInsumos();

    // 🔹 Si hay formulario, registrar nuevo insumo
    if (form) {
        form.addEventListener('submit', async e => {
            e.preventDefault();
            const datos = new FormData(form);
            try {
                const resp = await fetch('../api/inventario.php?action=crear', {
                    method: 'POST',
                    body: datos
                });
                const res = await resp.json();
                mostrarMensaje(res.mensaje, res.ok ? 'success' : 'error');
                if (res.ok) {
                    form.reset();
                    listarInsumos(); // refresca sin recargar página
                }
            } catch (error) {
                mostrarMensaje('❌ Error al conectar con el servidor', 'error');
            }
        });
    }
});

// 🔹 LISTAR INSUMOS
async function listarInsumos() {
    try {
        const resp = await fetch('../api/inventario.php?action=listar');
        const data = await resp.json();
        const tbody = document.querySelector('#tablaInventario tbody');
        tbody.innerHTML = '';

        data.forEach(i => {
            const fila = document.createElement('tr');
            fila.innerHTML = `
                <td>${i.id_insumo}</td>
                <td>${i.nombre_insumo}</td>
                <td>${i.descripcion}</td>
                <td>${i.cantidad}</td>
                <td>${i.unidad}</td>
                <td>${i.stock_minimo}</td>
                <td>${i.estado ?? 'Disponible'}</td>
                <td class="acciones">
                    <button class="btn-editar" onclick="editarInsumo(${i.id_insumo})">✏️</button>
                    <button class="btn-eliminar" onclick="eliminarInsumo(${i.id_insumo})">🗑️</button>
                </td>
            `;
            fila.classList.add('animar-fila');
            tbody.appendChild(fila);
        });
    } catch {
        mostrarMensaje('⚠️ No se pudieron cargar los insumos', 'error');
    }
}

// 🔹 ELIMINAR INSUMO
async function eliminarInsumo(id) {
    if (!confirm('¿Seguro que desea eliminar este insumo?')) return;
    try {
        const resp = await fetch(`../api/inventario.php?action=eliminar&id=${id}`);
        const res = await resp.json();
        mostrarMensaje(res.mensaje, res.ok ? 'success' : 'error');
        if (res.ok) listarInsumos();
    } catch {
        mostrarMensaje('❌ Error al eliminar el insumo', 'error');
    }
}

// 🔹 REDIRECCIÓN A PANTALLA DE EDICIÓN
function editarInsumo(id) {
    window.location.href = `editar_insumo.html?id=${id}`;
}

// 🔹 MENSAJES VISUALES BONITOS (sin alert)
function mostrarMensaje(texto, tipo = 'info') {
    const msg = document.createElement('div');
    msg.className = `mensaje ${tipo}`;
    msg.textContent = texto;
    document.body.appendChild(msg);
    setTimeout(() => msg.classList.add('mostrar'), 100);
    setTimeout(() => msg.classList.remove('mostrar'), 3000);
    setTimeout(() => msg.remove(), 3500);
}
