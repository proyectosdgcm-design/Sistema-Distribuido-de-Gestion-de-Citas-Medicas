document.addEventListener("DOMContentLoaded", () => {
    loadSedes();
    loadBackups();
    loadLogs();
});

// -------------------------
//  CARGAR SEDES
// -------------------------
function loadSedes() {
    fetch("api/fetch_sedes.php")
        .then(res => res.json())
        .then(data => {
            const container = document.getElementById("sedes-container");
            container.innerHTML = "";

            if (!data.status) {
                container.innerHTML = "<p>Error cargando sedes.</p>";
                return;
            }

            data.data.forEach(sede => {
                const div = document.createElement("div");
                div.classList.add("sede-card");

                // Estado con color como la imagen
                let estadoClass = "";
                if (sede.estado_sync === "En Linea") estadoClass = "ok";
                if (sede.estado_sync === "Sincronizando") estadoClass = "sync";
                if (sede.estado_sync === "Sin Conexion") estadoClass = "off";

                div.innerHTML = `
                    <div class="sede-title">
                        <i class="bi bi-hospital"></i> ${sede.nombre}
                    </div>
                    <div class="sede-status ${estadoClass}">
                        ${sede.estado_sync}
                    </div>
                `;

                container.appendChild(div);
            });
        })
        .catch(() => {
            document.getElementById("sedes-container").innerHTML =
                "<p>Error de conexión.</p>";
        });
}

// -------------------------
//  CARGAR BACKUPS
// -------------------------
function loadBackups() {
    fetch("api/fetch_backups.php")
        .then(res => res.json())
        .then(data => {
            const box = document.getElementById("backup-info");
            box.innerHTML = "";

            if (!data.status) {
                box.innerHTML = "<p>No hay backups.</p>";
                return;
            }

            data.data.forEach(b => {
                const div = document.createElement("div");
                div.classList.add("backup-item");

                let statusClass = "";
                if (b.status === "Exitoso") statusClass = "ok";
                if (b.status === "En Proceso") statusClass = "sync";
                if (b.status === "Fallido") statusClass = "off";

                div.innerHTML = `
                    <div class="backup-row">
                        <span><i class="bi bi-cloud-arrow-down"></i> ${b.type}</span>
                        <span class="${statusClass}">${b.status}</span>
                    </div>
                    <small>${b.backup_time}</small>
                    <small>Ruta: ${b.path ?? "N/A"}</small>
                `;


                box.appendChild(div);
            });
        })
        .catch(() => {
            document.getElementById("backup-info").innerHTML =
                "<p>Error de conexión.</p>";
        });
}

// -------------------------
//  CARGAR LOGS
// -------------------------
function loadLogs() {
    fetch("api/fetch_logs.php")
        .then(res => res.json())
        .then(data => {
            const logsBox = document.getElementById("logs-container");
            logsBox.innerHTML = "";

            if (!data.status) {
                logsBox.innerHTML = "<p>No hay registros recientes.</p>";
                return;
            }

            // Creamos la tabla
            const table = document.createElement("table");

            table.innerHTML = `
                <thead>
                    <tr>
                        <th>Usuario</th>
                        <th>Tipo</th>
                        <th>Mensaje</th>
                        <th>Tiempo</th>
                    </tr>
                </thead>
                <tbody></tbody>
            `;

            const tbody = table.querySelector("tbody");

            data.data.forEach(log => {

                const tr = document.createElement("tr");
                tr.innerHTML = `
                    <td>${log.usuario ?? "Sistema"}</td>
                    <td>${log.tipo}</td>
                    <td>${log.mensaje}</td>
                    <td>${log.created_at}</td>
                `;
                tbody.appendChild(tr);
            });

            logsBox.appendChild(table);
        })
        .catch(() => {
            document.getElementById("logs-container").innerHTML =
                "<p>Error de conexión.</p>";
        });
}
