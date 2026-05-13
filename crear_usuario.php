<?php
include("config/conexion.php");

$roles = $conn->query("SELECT * FROM roles");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = $_POST['nombre'];
    $usuario = $_POST['usuario'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $rol = $_POST['rol'];

    $stmt = $conn->prepare("INSERT INTO usuarios (nombre, usuario, password, id_rol) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssi", $nombre, $usuario, $password, $rol);
    $stmt->execute();

    header("Location: usuarios.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="assets/css/dashboard.css">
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

<div class="topbar">Nuevo Usuario</div>

<div class="contenido">

<div class="form-box">

<form method="POST">

<input name="nombre" placeholder="Nombre completo" required>
<input name="usuario" placeholder="Usuario" required>
<input type="password" name="password" placeholder="Contraseña" required>

<select name="rol">
<?php while($r = $roles->fetch_assoc()) { ?>
<option value="<?php echo $r['id_rol']; ?>">
<?php echo $r['nombre_rol']; ?>
</option>
<?php } ?>
</select>

<button>Guardar</button>

</form>

<a href="usuarios.php" class="btn btn-back">⬅ Volver</a>

</div>

</div>
</div>

</body>
</html>