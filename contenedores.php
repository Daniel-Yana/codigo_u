<?php
include("config/conexion.php");

if (!isset($_SESSION['rol'])) {
    header("Location: index.php");
    exit();
}

$sql = "SELECT * FROM contenedores ORDER BY id_contenedor DESC";
$res = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Contenedores</title>
<link rel="stylesheet" href="assets/css/dashboard.css">
<style>
.badge { padding:6px 10px; border-radius:6px; color:#fff; font-size:12px; }
.verde{ background:#22c55e;}
.amarillo{ background:#f59e0b;}
.rojo{ background:#ef4444;}
.btn{ padding:6px 10px; border-radius:6px; text-decoration:none; color:#fff; }
.btn-add{ background:#2563eb;}
.btn-edit{ background:#0ea5e9;}
.btn-del{ background:#ef4444;}
</style>
</head>

<body>

<div class="sidebar">
    <h2>Sistema</h2>
    <a href="dashboard_admin.php">Dashboard</a>
    <a href="usuarios.php">Usuarios</a>
    <a href="contenedores.php">Contenedores</a>
    <a href="alertas.php">Alertas</a>
    <a href="logout.php">Salir</a>
</div>

<div class="main">

<h1>Contenedores</h1>

<?php if($_SESSION['rol'] == 1){ ?>
<a class="btn btn-add" href="crear_contenedor.php">➕ Nuevo Contenedor</a>
<?php } ?>

<table>
<tr>
<th>ID</th>
<th>Código</th>
<th>Ubicación</th>
<th>Capacidad</th>
<th>Estado</th>
<th>Acciones</th>
</tr>

<?php while($c = $res->fetch_assoc()) {

    $clase = "verde";
    if($c['estado_actual']=="Medio") $clase="amarillo";
    if($c['estado_actual']=="Lleno") $clase="rojo";
?>

<tr>
<td><?php echo $c['id_contenedor']; ?></td>
<td><?php echo $c['codigo_contenedor']; ?></td>
<td><?php echo $c['ubicacion']; ?></td>
<td><?php echo $c['capacidad']; ?></td>
<td><span class="badge <?php echo $clase; ?>"><?php echo $c['estado_actual']; ?></span></td>

<td>
<?php if($_SESSION['rol'] == 1){ ?>
<a class="btn btn-edit" href="editar_contenedor.php?id=<?php echo $c['id_contenedor']; ?>">Editar</a>
<a class="btn btn-del" href="eliminar_contenedor.php?id=<?php echo $c['id_contenedor']; ?>">Eliminar</a>
<?php } ?>

<?php if($_SESSION['rol'] == 3 && $c['estado_actual'] != "Vacío"){ ?>
<a class="btn btn-add" href="marcar_recojo.php?id=<?php echo $c['id_contenedor']; ?>">Recoger</a>
<?php } ?>
</td>

</tr>
<?php } ?>

</table>

</div>
</body>
</html>