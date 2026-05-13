<?php
include("config/conexion.php");

if ($_SESSION['rol'] != 1) {
    header("Location: index.php");
    exit();
}

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $codigo = $_POST['codigo'];
    $ubicacion = $_POST['ubicacion'];
    $capacidad = $_POST['capacidad'];
    $estado = $_POST['estado'];

    $stmt = $conn->prepare("INSERT INTO contenedores (codigo_contenedor, ubicacion, capacidad, estado_actual) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssis", $codigo, $ubicacion, $capacidad, $estado);
    $stmt->execute();

    header("Location: contenedores.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="assets/css/dashboard.css">

<style>
.estado-box {
    display: flex;
    gap: 10px;
    margin-top: 10px;
}

.estado-box input {
    display: none;
}

.estado-box label {
    flex: 1;
    padding: 10px;
    text-align: center;
    border-radius: 6px;
    cursor: pointer;
    color: white;
}

/* COLORES */
.vacio { background: #22c55e; }
.medio { background: #f59e0b; }
.lleno { background: #ef4444; }

.estado-box input:checked + label {
    border: 2px solid black;
}
</style>

</head>

<body>

<div class="sidebar">
    <h2>SMART BIN</h2>
    <a href="dashboard_admin.php">Dashboard</a>
    <a href="usuarios.php">Usuarios</a>
    <a href="contenedores.php">Contenedores</a>
    <a href="logout.php">Salir</a>
</div>

<div class="main">
<div class="topbar">Nuevo Contenedor</div>

<div class="contenido">

<div class="form-box">

<form method="POST">

<input name="codigo" placeholder="Código" required>
<input name="ubicacion" placeholder="Ubicación" required>
<input type="number" name="capacidad" placeholder="Capacidad" required>

<!-- ESTADO VISUAL -->
<div class="estado-box">

<input type="radio" name="estado" value="Vacío" id="vacio" required>
<label for="vacio" class="vacio">Vacío</label>

<input type="radio" name="estado" value="Medio" id="medio">
<label for="medio" class="medio">Medio</label>

<input type="radio" name="estado" value="Lleno" id="lleno">
<label for="lleno" class="lleno">Lleno</label>

</div>

<button>Guardar</button>

</form>

</div>

</div>
</div>

</body>
</html>