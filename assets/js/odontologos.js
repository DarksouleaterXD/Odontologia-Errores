document.addEventListener('DOMContentLoaded', () => {
    const API_URL = "../api/odontologos.php";
    const tabla = document.getElementById("tabla-odontologos");
    const formNuevo = document.getElementById("form-nuevo-odontologo");
    const formEditar = document.getElementById("form-editar-odontologo");
    const buscarInput = document.getElementById("buscar");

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

    // ====== Función para renderizar tabla ======
    async function renderizarTabla(url = API_URL) {
        try {
            const res = await fetch(url);
            const datos = await res.json();
            if (!tabla) return;
            tabla.innerHTML = "";

            datos.forEach(o => {
                const tr = document.createElement("tr");
                tr.innerHTML = `
                    <td>${o.id_odontologo}</td>
                    <td>${o.nombre_completo}</td>
                    <td>${o.especialidad}</td>
                    <td>${o.telefono}</td>
                    <td>${o.correo}</td>
                    <td>${o.horario_atencion}</td>
                    <td>${o.disponibilidad}</td>
                    <td>
                        <a href="editar_odontologo.html?id=${o.id_odontologo}" class="btn-editar">✏️</a>
                        <button class="btn-eliminar" data-id="${o.id_odontologo}">🗑️</button>
                    </td>
                `;
                tabla.appendChild(tr);
            });

            // Delegación de eventos para eliminar
            tabla.querySelectorAll(".btn-eliminar").forEach(btn => {
                btn.addEventListener("click", async () => {
                    const id = btn.dataset.id;
                    if (!confirm("¿Seguro que deseas eliminar este odontólogo?")) return;
                    try {
                        await fetch(`${API_URL}?eliminar=${id}`);
                        mostrarMensaje("Odontólogo eliminado", "success");
                        renderizarTabla();
                    } catch {
                        mostrarMensaje("Error al eliminar odontólogo", "error");
                    }
                });
            });
        } catch {
            mostrarMensaje("Error al cargar odontólogos", "error");
        }
    }

    // ====== Crear odontólogo ======
    if (formNuevo) {
        formNuevo.addEventListener("submit", async e => {
            e.preventDefault();
            try {
                const datos = new FormData(formNuevo);
                const res = await fetch(API_URL, { method: "POST", body: datos });
                const resultado = await res.json();
                mostrarMensaje(resultado.mensaje, "success");
                setTimeout(() => location.href = "odontologos.html", 1500);
            } catch {
                mostrarMensaje("Error al agregar odontólogo", "error");
            }
        });
    }

    // ====== Editar odontólogo ======
    if (formEditar) {
        const params = new URLSearchParams(window.location.search);
        const id = params.get("id");

        (async () => {
            try {
                const res = await fetch(`${API_URL}?id=${id}`);
                const d = await res.json();
                if (!d) return mostrarMensaje("Odontólogo no encontrado", "error");

                formEditar.querySelector("#id_odontologo").value = d.id_odontologo;
                formEditar.querySelector("#nombre_completo").value = d.nombre_completo;
                formEditar.querySelector("#especialidad").value = d.especialidad;
                formEditar.querySelector("#telefono").value = d.telefono;
                formEditar.querySelector("#correo").value = d.correo;
                formEditar.querySelector("#horario_atencion").value = d.horario_atencion;
                formEditar.querySelector("#disponibilidad").value = d.disponibilidad;
            } catch {
                mostrarMensaje("Error al cargar datos", "error");
            }
        })();

        formEditar.addEventListener("submit", async e => {
            e.preventDefault();
            try {
                const datos = new FormData(formEditar);
                const res = await fetch(API_URL, { method: "POST", body: datos });
                const resultado = await res.json();
                mostrarMensaje(resultado.mensaje, "success");
                setTimeout(() => location.href = "odontologos.html", 1500);
            } catch {
                mostrarMensaje("Error al actualizar odontólogo", "error");
            }
        });
    }

    // ====== Buscar odontólogo ======
    if (buscarInput) {
        buscarInput.addEventListener("input", () => {
            const valor = buscarInput.value.trim();
            if (valor) renderizarTabla(`${API_URL}?buscar=${valor}`);
            else renderizarTabla();
        });
    }

    // ====== Cargar tabla al inicio ======
    renderizarTabla();
});
