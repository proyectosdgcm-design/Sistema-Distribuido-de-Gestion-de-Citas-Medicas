// Cambiar pestañas
document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', () => {

        // Quitar active a todos
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));

        // Activar el seleccionado
        btn.classList.add('active');

        const tab = btn.dataset.tab;

        // Cambiar el título del contenedor
        let content = document.getElementById("content-area");

        if (tab === "sedes") {
            content.innerHTML = `
                <h3 class="title-box">
                    <i class="fa-solid fa-building"></i>
                    Listado de Sedes
                </h3>
                <p class="text-gray-500">Aquí se mostrará la tabla de sedes…</p>
            `;
        }

        if (tab === "medicos") {
            content.innerHTML = `
                <h3 class="title-box">
                    <i class="fa-solid fa-user-doctor"></i>
                    Listado de Médicos
                </h3>
                <p class="text-gray-500">Aquí se mostrará la tabla de médicos…</p>
            `;
        }

        if (tab === "especialidades") {
            content.innerHTML = `
                <h3 class="title-box">
                    <i class="fa-solid fa-briefcase-medical"></i>
                    Especialidades
                </h3>
                <p class="text-gray-500">Aquí se mostrará la tabla de especialidades…</p>
            `;
        }

    });
});

// =======================
//   CARGAR SEDES
// =======================

function cargarSedes() {
    fetch("../get_sedes.php")
        .then(r => r.json())
        .then(data => {
            let html = "";

            data.forEach(s => {
                html += `
                <tr>
                    <td>${s.nombre}</td>
                    <td>${s.direccion}</td>
                    <td>${s.telefono}</td>

                    <td>
                        <span class="badge-medicos">${s.total_medicos} médicos</span>
                    </td>

                    <td>
                        <span class="estado ${s.estado == 1 ? 'activo' : 'inactivo'}">
                            ${s.estado == 1 ? 'Activa' : 'Inactiva'}
                        </span>
                    </td>

                    <td>
                        <button class="btn-editar" onclick="editarSede(${s.id})">
                            Editar
                        </button>
                        <button class="btn-eliminar" onclick="eliminarSede(${s.id})">
                            Eliminar
                        </button>
                    </td>
                </tr>`;
            });

            document.getElementById("tablaSedesBody").innerHTML = html;
        });
}

document.addEventListener("DOMContentLoaded", cargarSedes);



// =======================
//   ABRIR MODAL
// =======================

const modal = document.getElementById("modalSede");
document.getElementById("btnAgregarSede").onclick = () => {
    modal.style.display = "flex";
    document.getElementById("modalSedeTitulo").innerText = "Agregar Sede";
    sedeEditando = null;
};

document.getElementById("btnCancelarSede").onclick = () => {
    modal.style.display = "none";
};



// =======================
//   GUARDAR SEDE
// =======================

let sedeEditando = null;

document.getElementById("btnGuardarSede").onclick = () => {

    let formData = new FormData();

    formData.append("nombre", document.getElementById("sedeNombre").value);
    formData.append("direccion", document.getElementById("sedeDireccion").value);
    formData.append("telefono", document.getElementById("sedeTelefono").value);
    formData.append("estado", document.getElementById("sedeEstado").value);

    if (sedeEditando) formData.append("id", sedeEditando);

    fetch("backend/save_sede.php", { method: "POST", body: formData })
        .then(r => r.text())
        .then(res => {
            modal.style.display = "none";
            cargarSedes();
        });
};



// =======================
//   EDITAR
// =======================

function editarSede(id) {
    fetch("backend/get_sede.php?id=" + id)
        .then(r => r.json())
        .then(s => {
            sedeEditando = id;

            document.getElementById("modalSedeTitulo").innerText = "Editar Sede";

            document.getElementById("sedeNombre").value = s.nombre;
            document.getElementById("sedeDireccion").value = s.direccion;
            document.getElementById("sedeTelefono").value = s.telefono;
            document.getElementById("sedeEstado").value = s.estado;

            modal.style.display = "flex";
        });
}



// =======================
//   ELIMINAR
// =======================

function eliminarSede(id) {
    if (!confirm("¿Seguro que deseas eliminar esta sede?")) return;

    fetch("backend/delete_sede.php?id=" + id)
        .then(r => r.text())
        .then(() => cargarSedes());
}
