<?php
include("config/conexion.php");

if (!isset($_SESSION['rol'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Sistema</title>
<link rel="stylesheet" href="assets/css/dashboard.css">
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

<h2>SMART BIN</h2>

<a href="dashboard_admin.php">📊 Dashboard</a>

<?php if($_SESSION['rol'] == 1){ ?>
<a href="usuarios.php">👤 Usuarios</a>
<?php } ?>

<a href="contenedores.php">🗑️ Contenedores</a>
<a href="alertas.php">🚨 Alertas</a>

<?php if($_SESSION['rol'] == 3){ ?>
<a href="contenedores.php">🚚 Recolección</a>
<?php } ?>

<a href="logout.php">🚪 Salir</a>

</div>

<!-- CONTENIDO -->
<div class="main">

<!-- TOPBAR -->
<div class="topbar">
    <span>Bienvenido Usuario</span>
</div>

<!-- CONTENIDO DINÁMICO -->
<div class="contenido"></div>
</div>
</div>
</body>
</html>