document.addEventListener('DOMContentLoaded', () => {
    const tabla = document.getElementById('tablaUsuarios');
    const form = document.getElementById('formUsuario');

    // Si existe tabla, listar usuarios al cargar
    if (tabla) listarUsuarios();

    // Si existe formulario, manejar el envío
    if (form) {
        form.addEventListener('submit', e => {
            e.preventDefault();
            const datos = new FormData(form);

            fetch('../api/usuarios.php?action=crear', {
                method: 'POST',
                body: datos
            })
            .then(r => r.json())
            .then(res => {
                if (res.ok) {
                    mostrarMensaje("✅ Usuario guardado correctamente", "exito");
                    form.reset();
                    if (tabla) listarUsuarios();
                } else {
                    mostrarMensaje(res.mensaje || "❌ Error al guardar usuario", "error");
                }
            })
            .catch(() => mostrarMensaje("⚠️ Error de conexión con el servidor", "error"));
        });
    }
});

// ====== Función: Listar usuarios ======
function listarUsuarios() {
    fetch('../api/usuarios.php?action=listar')
        .then(r => r.json())
        .then(data => {
            const tbody = document.querySelector('#tablaUsuarios tbody');
            tbody.innerHTML = '';

            if (data.length === 0) {
                tbody.innerHTML = `<tr><td colspan="6" style="text-align:center;">Sin usuarios registrados</td></tr>`;
                return;
            }

            data.forEach(u => {
                tbody.innerHTML += `
                    <tr>
                        <td>${u.id_usuario}</td>
                        <td>${u.nombre}</td>
                        <td>${u.usuario}</td>
                        <td>${u.rol}</td>
                        <td>${u.estado}</td>
                        <td class="acciones">
                            <button class="btn-editar" onclick="editarUsuario(${u.id_usuario})">✏️</button>
                            <button class="btn-eliminar" onclick="eliminarUsuario(${u.id_usuario})">🗑️</button>
                        </td>
                    </tr>`;
            });
        })
        .catch(() => mostrarMensaje("⚠️ Error al cargar los usuarios", "error"));
}

// ====== Función: Eliminar usuario ======
function eliminarUsuario(id) {
    if (!confirm("¿Seguro que deseas eliminar este usuario?")) return;

    fetch(`../api/usuarios.php?action=eliminar&id=${id}`)
        .then(r => r.json())
        .then(res => {
            mostrarMensaje(res.mensaje || "Usuario eliminado", "exito");
            listarUsuarios();
        })
        .catch(() => mostrarMensaje("⚠️ Error al eliminar usuario", "error"));
}

// ====== Función: Editar usuario ======
function editarUsuario(id) {
    window.location.href = `editar_usuario.html?id=${id}`;
}

// ====== Función: Mostrar mensajes flotantes ======
function mostrarMensaje(texto, tipo = "info") {
    const msg = document.createElement("div");
    msg.className = `mensaje ${tipo}`;
    msg.textContent = texto;
    document.body.appendChild(msg);

    // Animaciones
    setTimeout(() => msg.classList.add("mostrar"), 100);
    setTimeout(() => msg.classList.remove("mostrar"), 3000);
    setTimeout(() => msg.remove(), 3500);
}
