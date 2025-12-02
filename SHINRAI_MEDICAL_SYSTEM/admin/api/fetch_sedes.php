<?php
header("Content-Type: application/json");
require_once "../../includes/db_connection.php";

$response = ["status" => false, "data" => [], "message" => ""];

$sql = "SELECT id, nombre, estado_sync FROM sedes ORDER BY id ASC";
$result = $conn->query($sql);

if ($result) {
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $response["data"][] = $row;
        }
        $response["status"] = true;
    } else {
        $response["message"] = "No hay sedes registradas.";
    }
} else {
    $response["message"] = "Error en consulta SQL: " . $conn->error;
}

echo json_encode($response);

