<?php
include "../../includes/db_connection.php";

$nombre = $_POST['nombre'];
$email = $_POST['email'];
$telefono = $_POST['telefono'];
$rol = $_POST['rol'];
$estado = $_POST['estado'];
$password = $_POST['password'];

$sql = "INSERT INTO usuarios (nombre, email, telefono, rol, estado, password)
VALUES ('$nombre', '$email', '$telefono', '$rol', '$estado', '$password')";

echo json_encode(["success" => $conn->query($sql)]);
