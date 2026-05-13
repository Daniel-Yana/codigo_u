<?php
include("../config/conexion.php");

$nombre = $_POST['nombre'];
$usuario = $_POST['usuario'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$rol = $_POST['rol'];

$stmt = $conn->prepare("INSERT INTO usuarios (nombre, usuario, password, id_rol) VALUES (?, ?, ?, ?)");
$stmt->bind_param("sssi", $nombre, $usuario, $password, $rol);

if ($stmt->execute()) {
    header("Location: ../index.php");
} else {
    echo "Error al registrar";
}
?>