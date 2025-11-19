const API_URL = "../api/tratamientos.php";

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

// ====== Cargar lista de tratamientos ======
async function cargarTratamientos(filtro = "") {
    try {
        const url = filtro ? `${API_URL}?buscar=${encodeURIComponent(filtro)}` : API_URL;
        const res = await fetch(url);
        const datos = await res.json();
        const tabla = document.getElementById("tabla-tratamientos");
        if (!tabla) return;

        tabla.innerHTML = "";
        if (datos.length === 0) {
            tabla.innerHTML = `<tr><td colspan="6">No se encontraron tratamientos</td></tr>`;
            return;
        }

        datos.forEach(t => {
            tabla.innerHTML += `
                <tr>
                    <td>${t.id_tratamiento}</td>
                    <td>${t.nombre_tratamiento}</td>
                    <td>${t.descripcion || ""}</td>
                    <td>${t.costo ? t.costo + " Bs." : ""}</td>
                    <td>${t.duracion || ""}</td>
                    <td>
                        <a href="editar_tratamiento.html?id=${t.id_tratamiento}" class="btn-editar">✏️</a>
                        <button onclick="eliminarTratamiento(${t.id_tratamiento})">🗑️</button>
                    </td>
                </tr>
            `;
        });
    } catch (error) {
        mostrarMensaje("Error al cargar tratamientos", "error");
        console.error(error);
    }
}

// ====== Guardar nuevo tratamiento ======
const formNuevo = document.getElementById("form-nuevo-tratamiento");
if (formNuevo) {
    formNuevo.addEventListener("submit", async e => {
        e.preventDefault();
        try {
            const datos = new FormData(formNuevo);
            const res = await fetch(API_URL, { method: "POST", body: datos });
            const result = await res.json();
            mostrarMensaje(result.mensaje, "exito");
            setTimeout(() => location.href = "tratamientos.html", 1500);
        } catch {
            mostrarMensaje("Error al guardar tratamiento", "error");
        }
    });
}

// ====== Editar tratamiento ======
const formEditar = document.getElementById("form-editar-tratamiento");
if (formEditar) {
    const params = new URLSearchParams(window.location.search);
    const id = params.get("id");

    // Cargar datos actuales
    fetch(`${API_URL}?id=${id}`)
        .then(r => r.json())
        .then(d => {
            if (!d || !d.id_tratamiento) {
                mostrarMensaje("Tratamiento no encontrado", "error");
                return;
            }
            formEditar.id_tratamiento.value = d.id_tratamiento;
            formEditar.nombre_tratamiento.value = d.nombre_tratamiento;
            formEditar.descripcion.value = d.descripcion;
            formEditar.costo.value = d.costo;
            formEditar.duracion.value = d.duracion;
        });

    // Guardar cambios
    formEditar.addEventListener("submit", async e => {
        e.preventDefault();
        try {
            const datos = new FormData(formEditar);
            const res = await fetch(API_URL, { method: "POST", body: datos });
            const result = await res.json();
            mostrarMensaje(result.mensaje, "exito");
            setTimeout(() => location.href = "tratamientos.html", 1500);
        } catch {
            mostrarMensaje("Error al actualizar tratamiento", "error");
        }
    });
}

// ====== Eliminar tratamiento ======
async function eliminarTratamiento(id) {
    if (!confirm("¿Seguro que deseas eliminar este tratamiento?")) return;
    try {
        const res = await fetch(`${API_URL}?eliminar=${id}`);
        const result = await res.json();
        mostrarMensaje(result.mensaje, "exito");
        cargarTratamientos();
    } catch {
        mostrarMensaje("Error al eliminar tratamiento", "error");
    }
}

// ====== Buscar tratamientos en tiempo real ======
const buscar = document.getElementById("buscar");
if (buscar) {
    buscar.addEventListener("input", e => {
        cargarTratamientos(e.target.value.trim());
    });
}

// ====== Cargar automáticamente ======
document.addEventListener("DOMContentLoaded", cargarTratamientos);
