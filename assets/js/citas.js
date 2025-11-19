const apiCitas = "../api/citas.php";

function escapeHtml(text) {
  const div = document.createElement("div");
  div.textContent = text;
  return div.innerHTML;
}

// ✅ Cargar citas
async function cargarCitas() {
  const tabla = document.getElementById("tablaCitas");
  if (!tabla) return;

  try {
    console.log("Cargando citas desde:", apiCitas);
    const res = await fetch(apiCitas);
    if (!res.ok) throw new Error(`HTTP ${res.status}`);

    const response = await res.json();
    const citas = response.data || [];

    tabla.innerHTML = "";

    if (citas.length === 0) {
      tabla.innerHTML = `<tr><td colspan="7" style="text-align:center; color:#999; padding:20px;">No hay citas registradas</td></tr>`;
      return;
    }

    const fragment = document.createDocumentFragment();

    citas.forEach(c => {
      const tr = document.createElement("tr");
      tr.innerHTML = `
        <td>${escapeHtml(c.id_cita)}</td>
        <td>${escapeHtml(c.paciente)}</td>
        <td>${escapeHtml(c.odontologo)}</td>
        <td>${escapeHtml(c.fecha)}</td>
        <td>${escapeHtml(c.hora)}</td>
        <td><span class="estado ${c.estado}">${escapeHtml(c.estado || '')}</span></td>
        <td class="acciones">
          <button class="btn-editar" data-id="${c.id_cita}"><i class="fas fa-edit"></i></button>
          <button class="btn-eliminar" data-id="${c.id_cita}"><i class="fas fa-trash-alt"></i></button>
        </td>
      `;
      fragment.appendChild(tr);
    });

    tabla.appendChild(fragment);

    // Manejo de clicks (editar / eliminar)
    tabla.addEventListener("click", e => {
      const btnEditar = e.target.closest(".btn-editar");
      const btnEliminar = e.target.closest(".btn-eliminar");
      if (btnEditar) editarCita(btnEditar.dataset.id);
      if (btnEliminar) eliminarCita(btnEliminar.dataset.id);
    });

  } catch (err) {
    console.error(err);
    tabla.innerHTML = `<tr><td colspan="7" style="color:red;">Error: ${escapeHtml(err.message)}</td></tr>`;
  }
}

// ✅ Registrar nueva cita
if (document.getElementById("formNuevaCita")) {
  document.getElementById("formNuevaCita").addEventListener("submit", async e => {
    e.preventDefault();

    const datos = {
      id_paciente: document.getElementById("id_paciente").value,
      id_odontologo: document.getElementById("id_odontologo").value,
      fecha: document.getElementById("fecha").value,
      hora: document.getElementById("hora").value,
      observaciones: document.getElementById("observaciones").value
    };

    try {
      const res = await fetch(apiCitas, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(datos)
      });

      const data = await res.json();
      if (data.success) {
        alert("✅ Cita registrada correctamente");
        location.href = "citas.html";
      } else {
        throw new Error(data.message || "Error al registrar cita");
      }
    } catch (err) {
      alert("❌ " + err.message);
    }
  });
}

// ✅ Eliminar cita
async function eliminarCita(id) {
  if (!confirm("🗑️ ¿Eliminar esta cita?")) return;

  try {
    const res = await fetch(`${apiCitas}?id=${id}`, { method: "DELETE" });
    const data = await res.json();

    if (data.success) {
      alert(data.message || "Cita eliminada");
      cargarCitas();
    } else {
      throw new Error(data.message || "Error al eliminar");
    }
  } catch (err) {
    alert("❌ " + err.message);
  }
}

// ✅ Editar cita
function editarCita(id) {
  location.href = `editar_cita.html?id=${id}`;
}

// ✅ Cargar al abrir la página
document.addEventListener("DOMContentLoaded", () => {
  if (document.getElementById("tablaCitas")) cargarCitas();
});
