<?php
include("config/conexion.php");

if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 1) {
    header("Location: index.php");
    exit();
}

$totalUsuarios = $conn->query("SELECT COUNT(*) as t FROM usuarios")->fetch_assoc()['t'];
$totalContenedores = $conn->query("SELECT COUNT(*) as t FROM contenedores")->fetch_assoc()['t'];
$totalAlertas = $conn->query("SELECT COUNT(*) as t FROM contenedores WHERE estado_actual='Lleno'")->fetch_assoc()['t'];
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Dashboard</title>
<link rel="stylesheet" href="assets/css/dashboard.css">
</head>

<body>

<div class="sidebar">
    <h2>SMART BIN</h2>
    <a href="dashboard_admin.php">📊 Dashboard</a>
    <a href="usuarios.php">👤 Usuarios</a>
    <a href="contenedores.php">🗑️ Contenedores</a>
    <a href="alertas.php">🚨 Alertas</a>

    <!-- NUEVOS MÓDULOS -->
    <a href="#">📍 Estado del Contenedor</a>
    <a href="#">🚚 Recorrido del Recolector</a>

    <a href="logout.php">🚪 Salir</a>
</div>

<div class="main">

<div class="topbar">Panel Administrador</div>

<div class="contenido">

<h1>Resumen General</h1>

<div class="cards">

<div class="card">
<h3>Usuarios</h3>
<p><?php echo $totalUsuarios; ?></p>
</div>

<div class="card">
<h3>Contenedores</h3>
<p><?php echo $totalContenedores; ?></p>
</div>

<div class="card">
<h3>Alertas Activas</h3>
<p><?php echo $totalAlertas; ?></p>
</div>

</div>

<h2>Estado de Contenedores</h2>

<table>
<tr>
<th>Código</th>
<th>Ubicación</th>
<th>Estado</th>
</tr>

<?php
$lista = $conn->query("SELECT * FROM contenedores LIMIT 6");
while($c = $lista->fetch_assoc()) {

    $clase = "verde";
    if($c['estado_actual']=="Medio") $clase="naranja";
    if($c['estado_actual']=="Lleno") $clase="rojo";
?>

<tr>
<td><?php echo $c['codigo_contenedor']; ?></td>
<td><?php echo $c['ubicacion']; ?></td>
<td><span class="badge <?php echo $clase; ?>"><?php echo $c['estado_actual']; ?></span></td>
</tr>

<?php } ?>

</table>

</div>
</div>

</body>
</html>