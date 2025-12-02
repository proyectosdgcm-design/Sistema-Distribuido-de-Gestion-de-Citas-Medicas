<?php
include "../../includes/db_connection.php";


$id = $_POST['id'];
$nombre = $_POST['nombre'];
$email = $_POST['email'];
$telefono = $_POST['telefono'];
$rol = $_POST['rol'];
$estado = $_POST['estado'];

$sql = "UPDATE usuarios 
        SET nombre='$nombre', email='$email', telefono='$telefono', 
        rol='$rol', estado='$estado'
        WHERE id=$id";

echo json_encode(["success" => $conn->query($sql)]);
