<?php
include '../includes/layout_header.php'; // Esto abre el HTML, carga estilos y el Header
include '../includes/sidebar.php';       // Esto carga el menú lateral
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Estado del Sistema - Shinrai Medical</title>

    <!-- ICONOS (como en la imagen) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/estado_sistema.css">

</head>
<body>

    <div class="dashboard-container">

        <!-- TITULO -->
        <h1>
            Monitoreo del Sistema
        </h1>
        <p>Vista general del estado de todas las sedes hospitalarias</p>

        <!-- SECCIÓN: Estado de Sedes -->
        <div class="card">
            <h2><i class="bi bi-hospital"></i> Estado de Sedes</h2>


            
            <div id="sedes-container" class="sedes-grid">
                <!-- JS insertará las sedes aquí -->
                <div class="loading">Cargando...</div>
            </div>
        </div>

        <!-- SECCIÓN: Backups -->
        <div class="card">
            <h2><i class="bi bi-cloud-check"></i> Estado de Backups</h2>

            <div id="backup-info" class="backup-container">
                <div class="loading">Cargando...</div>
            </div>
        </div>

        <!-- SECCIÓN: Logs -->
        <div class="card">
            <h2><i class="bi bi-list-ul"></i> Registros de Actividad Recientes</h2>

            <div id="logs-container" class="logs">
                <div class="loading">Cargando...</div>
            </div>
        </div>

    </div>

    <!-- JS -->
    <script src="assets/js/estado_sistema.js"></script>

</body>
</html>
