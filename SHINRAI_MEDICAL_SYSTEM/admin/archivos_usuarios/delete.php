<?php
include "../../includes/db_connection.php";

$id = $_POST['id'];

$sql = "DELETE FROM usuarios WHERE id=$id";

echo json_encode(["success" => $conn->query($sql)]);
