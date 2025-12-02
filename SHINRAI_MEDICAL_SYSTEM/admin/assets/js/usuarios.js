function cargarUsuarios(search = "") {
    fetch("get_users.php?search=" + search)
        .then(res => res.json())
        .then(data => {
            let html = "";

            data.forEach(u => {
                html += `
                    <tr>
                        <td>${u.nombre_completo}</td>
                        <td>${u.email}</td>
                        <td>${u.telefono ?? "-"}</td>
                        <td>${u.rol}</td>
                        <td>${u.especialidad}</td>
                        <td>
                            <button class="btn-edit" onclick="abrirEditar(${u.id})">
                                <i class="fa-solid fa-pen"></i>
                            </button>
                            <button class="btn-delete" onclick="eliminar(${u.id})">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
            });

            document.getElementById("tablaUsuarios").innerHTML = html;
        });
}


cargarUsuarios();

document.getElementById("search").addEventListener("keyup", e => {
    cargarUsuarios(e.target.value);
});

// ---- Crear Usuario ----
document.getElementById("btnAgregar").onclick = () => {
    document.getElementById("modalCrear").style.display = "flex";
};

document.querySelectorAll(".cerrar").forEach(btn => {
    btn.onclick = () => {
        document.querySelectorAll(".modal").forEach(m => m.style.display = "none");
    };
});

document.getElementById("formCrear").onsubmit = e => {
    e.preventDefault();
    let data = new FormData(e.target);

    fetch("create.php", { method: "POST", body: data })
        .then(r => r.json())
        .then(res => {
            if (res.success) {
                alert("Usuario agregado");
                cargarUsuarios();
            }
        });

    document.getElementById("modalCrear").style.display = "none";
};

// ---- Editar Usuario ----
function abrirEditar(id) {
    fetch("get_users.php")
        .then(r => r.json())
        .then(data => {
            let u = data.find(x => x.id == id);

            let f = document.getElementById("formEditar");
            f.id.value = u.id;
            f.nombre.value = u.nombre;
            f.email.value = u.email;
            f.telefono.value = u.telefono;
            f.rol.value = u.rol;
            f.estado.value = u.estado;

            document.getElementById("modalEditar").style.display = "flex";
        });
}

document.getElementById("formEditar").onsubmit = e => {
    e.preventDefault();
    let data = new FormData(e.target);

    fetch("update.php", { method: "POST", body: data })
        .then(r => r.json())
        .then(res => {
            if (res.success) {
                alert("Actualizado");
                cargarUsuarios();
            }
        });

    document.getElementById("modalEditar").style.display = "none";
};

// ---- Eliminar ----
function eliminar(id) {
    if (!confirm("¿Eliminar este usuario?")) return;

    let data = new FormData();
    data.append("id", id);

    fetch("delete.php", { method: "POST", body: data })
        .then(r => r.json())
        .then(res => {
            if (res.success) {
                alert("Eliminado");
                cargarUsuarios();
            }
        });
}
