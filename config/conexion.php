<?php
$conn = new mysqli("localhost", "root", "", "sistema_contenedores");

if ($conn->connect_error) {
    die("Error de conexión");
}

session_start();
?>