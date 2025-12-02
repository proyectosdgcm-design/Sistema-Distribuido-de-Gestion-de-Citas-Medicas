<?php
include '../includes/layout_header.php'; // Esto abre el HTML, carga estilos y el Header
include '../includes/sidebar.php';       // Esto carga el menú lateral
?>
<?php
require_once "../includes/db_connection.php"; // Ajusta la ruta si es necesario

header("Content-Type: application/json; charset=utf-8");

// Consulta para obtener las sedes
$sql = "SELECT id, nombre, direccion, telefono FROM sedes ORDER BY nombre ASC";
$result = $conn->query($sql);

$sedes = [];

while ($row = $result->fetch_assoc()) {
    $sedes[] = $row;
}

echo json_encode($sedes, JSON_UNESCAPED_UNICODE);
?>
