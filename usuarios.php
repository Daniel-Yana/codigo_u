<?php
include("config/conexion.php");

if ($_SESSION['rol'] != 1) {
    header("Location: index.php");
    exit();
}

$usuarios = $conn->query("
SELECT u.*, r.nombre_rol 
FROM usuarios u 
JOIN roles r ON u.id_rol = r.id_rol
");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Usuarios</title>
<link rel="stylesheet" href="assets/css/dashboard.css">

<style>
.btn {
    padding: 6px 10px;
    border-radius: 6px;
    text-decoration: none;
    color: white;
}

.btn-add { background: #22c55e; }
.btn-edit { background: #3b82f6; }
.btn-del { background: #ef4444; }
.btn-back { background: #64748b; }

.top-actions {
    margin-bottom: 15px;
}
</style>

</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>SMART BIN</h2>
    <a href="dashboard_admin.php">Dashboard</a>
    <a href="usuarios.php">Usuarios</a>
    <a href="contenedores.php">Contenedores</a>
    <a href="alertas.php">Alertas</a>
    <a href="logout.php">Salir</a>
</div>

<div class="main">

<div class="topbar">Gestión de Usuarios</div>

<div class="contenido">

<div class="top-actions">
<a class="btn btn-add" href="crear_usuario.php">➕ Nuevo Usuario</a>
<a class="btn btn-back" href="dashboard_admin.php">⬅ Volver</a>
</div>

<table>
<tr>
<th>ID</th>
<th>Nombre</th>
<th>Usuario</th>
<th>Rol</th>
<th>Acciones</th>
</tr>

<?php while($u = $usuarios->fetch_assoc()) { ?>

<tr>
<td><?php echo $u['id_usuario']; ?></td>
<td><?php echo $u['nombre']; ?></td>
<td><?php echo $u['usuario']; ?></td>
<td><?php echo $u['nombre_rol']; ?></td>

<td>
<a class="btn btn-edit" href="editar_usuario.php?id=<?php echo $u['id_usuario']; ?>">Editar</a>
<a class="btn btn-del" href="eliminar_usuario.php?id=<?php echo $u['id_usuario']; ?>">Eliminar</a>
</td>

</tr>

<?php } ?>

</table>

</div>
</div>

</body>
</html>