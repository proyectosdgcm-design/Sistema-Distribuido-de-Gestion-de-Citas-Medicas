<?php
header("Content-Type: application/json");
require_once "../../includes/db_connection.php";

$response = ["status" => false, "data" => [], "message" => ""];

$sql = "SELECT al.id, u.usuario, al.tipo, al.mensaje, al.created_at
        FROM activity_logs al
        LEFT JOIN usuarios u ON u.id = al.user_id
        ORDER BY al.created_at DESC
        LIMIT 10";

$result = $conn->query($sql);

if ($result) {
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $response["data"][] = $row;
        }
        $response["status"] = true;
    } else {
        $response["message"] = "No hay registros de actividad.";
    }
} else {
    $response["message"] = "Error SQL: " . $conn->error;
}

echo json_encode($response);

