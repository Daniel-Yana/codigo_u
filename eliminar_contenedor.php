<?php
include("config/conexion.php");

$id = $_GET['id'];
$conn->query("DELETE FROM contenedores WHERE id_contenedor=$id");

header("Location: contenedores.php");