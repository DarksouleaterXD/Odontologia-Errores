const apiURL = "../api/pacientes.php";

function escapeHtml(text) {
  const div = document.createElement('div');
  div.textContent = text;
  return div.innerHTML;
}

async function cargarPacientes() {
  const lista = document.getElementById("listaPacientes");
  if (!lista) return;

  try {
    console.log("Cargando desde:", apiURL);
    const res = await fetch(apiURL);
    if (!res.ok) throw new Error(`HTTP ${res.status}`);

    const response = await res.json();     // ← OBJETO
    const pacientes = response.data || []; // ← ARRAY

    lista.innerHTML = "";

    if (pacientes.length === 0) {
      lista.innerHTML = `<tr><td colspan="8" style="text-align:center; color:#999; padding:20px;">No hay pacientes</td></tr>`;
      return;
    }

    const fragment = document.createDocumentFragment();
    pacientes.forEach(p => {
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td>${escapeHtml(p.id_paciente)}</td>
        <td>${escapeHtml(p.nombre_completo)}</td>
        <td>${escapeHtml(p.ci)}</td>
        <td>${escapeHtml(p.telefono || '')}</td>
        <td>${escapeHtml(p.correo || '')}</td>
        <td>${escapeHtml(p.edad || '')}</td>
        <td>${escapeHtml(p.sexo || '')}</td>
        <td class="acciones">
          <a href="editar_paciente.html?id=${p.id_paciente}">Editar</a>
          <a href="ver_historial.html?id=${p.id_paciente}">Historial</a>
          <button class="btn-eliminar" data-id="${p.id_paciente}">Eliminar</button>
        </td>
      `;
      fragment.appendChild(tr);
    });
    lista.appendChild(fragment);

    lista.addEventListener('click', e => {
      const btn = e.target.closest('.btn-eliminar');
      if (btn) eliminarPaciente(btn.dataset.id);
    });

  } catch (err) {
    console.error(err);
    lista.innerHTML = `<tr><td colspan="8" style="color:red;">Error: ${escapeHtml(err.message)}</td></tr>`;
  }
}

if (document.getElementById("formNuevoPaciente")) {
  document.getElementById("formNuevoPaciente").addEventListener("submit", async e => {
    e.preventDefault();
    const formData = new FormData(e.target);
    const nombre = formData.get("nombre_completo")?.trim();
    const ci = formData.get("ci")?.trim();
    if (!nombre || !ci) return alert("Nombre y CI son obligatorios");

    try {
      const res = await fetch(apiURL, { method: "POST", body: formData });
      const data = await res.json();
      if (data.success) {
        alert(data.message);
        location.href = "pacientes.html";
      } else throw new Error(data.message);
    } catch (err) {
      alert("Error: " + err.message);
    }
  });
}

async function eliminarPaciente(id) {
  if (!confirm("¿Eliminar este paciente?")) return;
  try {
    const res = await fetch(`${apiURL}?id=${id}`, { method: "DELETE" });
    const data = await res.json();
    if (data.success) {
      alert(data.message);
      cargarPacientes();
    } else throw new Error(data.message);
  } catch (err) {
    alert("Error: " + err.message);
  }
}

// ✅ LLAMAR AL FINAL
cargarPacientes(); 