<?php
include '../includes/layout_header.php'; // Esto abre el HTML, carga estilos y el Header
include '../includes/sidebar.php';       // Esto carga el menú lateral
?>

<?php
include "../includes/db_connection.php";
$search = $_GET["search"] ?? "";

/*
    Combina nombres según el tipo de usuario 
    (admin, médico o paciente)
*/

$sql = "
SELECT 
    u.id,
    u.email,
    u.telefono,
    u.rol_id,
    r.nombre AS rol,

    COALESCE(a.nombres, m.nombres, p.nombres) AS nombres,
    COALESCE(a.apellidos, m.apellidos, p.apellidos) AS apellidos,

    CASE 
        WHEN u.rol_id = 2 THEN m.especialidad
        ELSE ''
    END AS especialidad

FROM usuarios u
INNER JOIN roles r ON u.rol_id = r.id

LEFT JOIN perfil_admin a   ON a.usuario_id = u.id
LEFT JOIN perfil_medico m  ON m.usuario_id = u.id
LEFT JOIN perfil_paciente p ON p.usuario_id = u.id

WHERE 
    COALESCE(a.nombres, m.nombres, p.nombres) LIKE '%$search%'
    OR COALESCE(a.apellidos, m.apellidos, p.apellidos) LIKE '%$search%'
    OR u.email LIKE '%$search%'
    OR u.telefono LIKE '%$search%'
";


$res = $conn->query($sql);

$data = [];

while ($row = $res->fetch_assoc()) {
    $row["nombre_completo"] = $row["nombres"] . " " . $row["apellidos"];
    $data[] = $row;
}

echo json_encode($data);