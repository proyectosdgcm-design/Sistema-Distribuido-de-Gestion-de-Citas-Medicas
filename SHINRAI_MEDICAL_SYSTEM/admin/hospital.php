<?php
include '../includes/layout_header.php'; // Esto abre el HTML, carga estilos y el Header
include '../includes/sidebar.php';       // Esto carga el menú lateral
?>
<?php
require_once "../includes/db_connection.php";

// ====== CONSULTAS ======
$total_sedes = $conn->query("SELECT COUNT(*) AS total FROM sedes")->fetch_assoc()['total'];
$total_medicos = $conn->query("SELECT COUNT(*) AS total FROM perfil_medico")->fetch_assoc()['total'];
$total_especialidades = $conn->query("SELECT COUNT(DISTINCT especialidad) AS total FROM perfil_medico")->fetch_assoc()['total'];
$sedes_activas = $conn->query("SELECT COUNT(*) AS total FROM sedes WHERE estado_sync = 'En Linea'")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Gestión del Hospital</title>


<!-- CSS DE ESTA PÁGINA -->
<link rel="stylesheet" href="assets/css/hospital.css">

<!-- Tailwind -->
<script src="https://cdn.tailwindcss.com"></script>

<!-- Iconos -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>


<div class="ml-64 p-8">

    <h2 class="text-2xl font-semibold mb-2">Gestión del Hospital</h2>
    <p class="text-gray-600 mb-6">Administre sedes, médicos y especialidades del sistema</p>

    <!-- TARJETAS -->
    <div class="grid grid-cols-4 gap-5">

        <div class="stats-box">
            <i class="fa-solid fa-building stats-icon"></i>
            <div>
                <div class="stats-text">Total Sedes</div>
                <div class="stats-number"><?= $total_sedes ?></div>
            </div>
        </div>

        <div class="stats-box">
            <i class="fa-solid fa-user-doctor stats-icon"></i>
            <div>
                <div class="stats-text">Total Médicos</div>
                <div class="stats-number"><?= $total_medicos ?></div>
            </div>
        </div>

        <div class="stats-box">
            <i class="fa-solid fa-briefcase-medical stats-icon"></i>
            <div>
                <div class="stats-text">Especialidades</div>
                <div class="stats-number"><?= $total_especialidades ?></div>
            </div>
        </div>

        <div class="stats-box">
            <i class="fa-solid fa-signal stats-icon"></i>
            <div>
                <div class="stats-text">Sedes En Linea</div>
                <div class="stats-number"><?= $sedes_activas ?></div>
            </div>
        </div>

    </div>

    <!-- TABS -->
    <div class="flex items-center gap-4 mt-8">
        <button class="tab-btn active" data-tab="sedes">
            <i class="fa-solid fa-building"></i> Sedes
        </button>

        <button class="tab-btn" data-tab="medicos">
            <i class="fa-solid fa-user-doctor"></i> Médicos
        </button>

        <button class="tab-btn" data-tab="especialidades">
            <i class="fa-solid fa-briefcase-medical"></i> Especialidades
        </button>

    </div>

<div class="flex items-center justify-between mt-8">
    <h2>Sedes del Hospital Shinrai</h2>

    <button id="btnAgregarSede" class="btn-agregar">
        <i class="fa-solid fa-plus"></i> Agregar Sede
    </button>
</div>


    <!-- CONTENEDOR PRINCIPAL -->
    <div class="box-container mt-6" id="content-area">
        <h3 class="title-box">
            <i class="fa-solid fa-building"></i>
            Listado de Sedes
        </h3>

        

<!-- === SECCIÓN: SEDES DEL HOSPITAL === -->



    <div class="tabla-container">
        <table class="tabla-sedes">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Dirección</th>
                    <th>Teléfono</th>
                    <th>Médicos</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody id="tablaSedesBody">
                <!-- Se llena dinámicamente con hospital.js -->
            </tbody>
        </table>
    </div>


<!-- === MODAL AGREGAR / EDITAR SEDE === -->

<div id="modalSede" class="modal">
    <div class="modal-content">
        <h2 id="modalSedeTitulo">Agregar Sede</h2>

        <label>Nombre</label>
        <input type="text" id="sedeNombre">

        <label>Dirección</label>
        <input type="text" id="sedeDireccion">

        <label>Teléfono</label>
        <input type="text" id="sedeTelefono">

        <label>Estado</label>
        <select id="sedeEstado">
            <option value="1">Activa</option>
            <option value="0">Inactiva</option>
        </select>

        <div class="modal-buttons">
            <button id="btnGuardarSede" class="btn-primario">Guardar</button>
            <button id="btnCancelarSede" class="btn-secundario">Cancelar</button>
        </div>

    </div>
</div>



    </div>

</div>

<!-- JS de esta página -->
<script src="assets/js/hospital.js"></script>

</body>
</html>
