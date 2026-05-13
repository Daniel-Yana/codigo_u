<?php
include("config/conexion.php");

$id = $_GET['id'];
$user = $_SESSION['id'];

$conn->query("UPDATE contenedores SET estado_actual='Vacío' WHERE id_contenedor=$id");

$conn->query("INSERT INTO historial_recoleccion (id_contenedor, id_usuario, observacion)
VALUES ($id, $user, 'Recolectado')");

header("Location: contenedores.php");