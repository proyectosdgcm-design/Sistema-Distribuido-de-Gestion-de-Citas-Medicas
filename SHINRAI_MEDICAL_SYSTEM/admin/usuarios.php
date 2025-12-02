<?php
include '../includes/layout_header.php'; // Esto abre el HTML, carga estilos y el Header
include '../includes/sidebar.php';       // Esto carga el menú lateral
include "../includes/db_connection.php";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Usuarios</title>
    <link rel="stylesheet" href="assets/css/usuarios.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<body>

<h1>Gestión de Usuarios</h1>
<p>Administre los usuarios del sistema hospitalario</p>

<div class="stats-container">
    <?php
    $total = $conn->query("SELECT COUNT(*) AS c FROM usuarios")->fetch_assoc()['c'];
    $medicos = $conn->query("SELECT COUNT(*) AS c FROM usuarios WHERE rol_id=2")->fetch_assoc()['c'];
    $pacientes = $conn->query("SELECT COUNT(*) AS c FROM usuarios WHERE rol_id=3")->fetch_assoc()['c'];
    $activos = $conn->query("SELECT COUNT(*) AS c FROM usuarios WHERE estado=1")->fetch_assoc()['c'];
    ?>
    
    <div class="stat">
        <i class="fa-solid fa-users icon"></i>
        <div class="info">
            <span class="title">Total Usuarios</span><br>
            <span class="number"><?= $total ?></span>
        </div>
    </div>

    <div class="stat">
        <i class="fa-solid fa-user-doctor icon"></i>
        <div class="info">
            <span class="title">Médicos</span><br>
            <span class="number"><?= $medicos ?></span>
        </div>
    </div>

    <div class="stat">
        <i class="fa-solid fa-user-injured icon"></i>
        <div class="info">
            <span class="title">Pacientes</span><br>
            <span class="number"><?= $pacientes ?></span>
        </div>
    </div>

    <div class="stat">
        <i class="fa-solid fa-user-check icon"></i>
        <div class="info">
            <span class="title">Activos</span><br>
            <span class="number"><?= $activos ?></span>
        </div>
    </div>
</div>


<div class="search-add-container">

    <div class="search-box">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="text" id="search" placeholder="Buscar por nombre, correo o teléfono">
    </div>

    <button id="btnAgregar" class="add-btn">
        <i class="fa-solid fa-user-plus"></i> Agregar Usuario
    </button>

</div>


<div class="tabla-contenedor">

    <div class="tabla-header">
        <i class="fa-solid fa-users"></i>
        <span>Usuarios del sistema</span>
    </div>

    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Email</th>
                <th>Teléfono</th>
                <th>Rol</th>
                <th>Especialidad</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody id="tablaUsuarios"></tbody>
    </table>

</div>


<!-- MODAL CREAR -->
<div id="modalCrear" class="modal">
    <div class="modal-content">
        <h3>Agregar Usuario</h3>
        <form id="formCrear">

            <input type="text" name="nombre" placeholder="Nombre Completo" required>
            <input type="email" name="email" placeholder="Correo" required>
            <input type="text" name="telefono" placeholder="Teléfono" required>

            <select name="rol" required>
                <option value="medico">Médico</option>
                <option value="paciente">Paciente</option>
                <option value="administrador">Administrador</option>
            </select>

            <select name="estado" required>
                <option value="activo">Activo</option>
                <option value="inactivo">Inactivo</option>
            </select>

            <input type="password" name="password" placeholder="Contraseña" required>

            <button type="submit">Guardar</button>
            <button type="button" class="cerrar">Cerrar</button>
        </form>
    </div>
</div>

<!-- MODAL EDITAR -->
<div id="modalEditar" class="modal">
    <div class="modal-content">
        <h3>Editar Usuario</h3>
        <form id="formEditar">

            <input type="hidden" name="id">

            <input type="text" name="nombre" required>
            <input type="email" name="email" required>
            <input type="text" name="telefono" required>

            <select name="rol" required>
                <option value="medico">Médico</option>
                <option value="paciente">Paciente</option>
                <option value="administrador">Administrador</option>
            </select>

            <select name="estado" required>
                <option value="activo">Activo</option>
                <option value="inactivo">Inactivo</option>
            </select>

            <button type="submit">Actualizar</button>
            <button type="button" class="cerrar">Cerrar</button>
        </form>
    </div>
</div>

<script src="assets/js/usuarios.js"></script>
</body>
</html>
