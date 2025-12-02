<?php
header("Content-Type: application/json");
require_once "../../includes/db_connection.php";

$response = ["status" => false, "data" => [], "message" => ""];

$sql = "SELECT id, backup_time, type, status, path, created_by
        FROM backups
        ORDER BY backup_time DESC
        LIMIT 5";

$result = $conn->query($sql);

if ($result) {
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $response["data"][] = $row;
        }
        $response["status"] = true;
    } else {
        $response["message"] = "No hay backups registrados.";
    }
} else {
    $response["message"] = "Error SQL: " . $conn->error;
}

echo json_encode($response);

