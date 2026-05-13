<?php
include("config/conexion.php");

$id = $_GET['id'];

$usuario = $conn->query("SELECT * FROM usuarios WHERE id_usuario = $id")->fetch_assoc();
$roles = $conn->query("SELECT * FROM roles");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = $_POST['nombre'];
    $user = $_POST['usuario'];
    $rol = $_POST['rol'];

    $stmt = $conn->prepare("UPDATE usuarios SET nombre=?, usuario=?, id_rol=? WHERE id_usuario=?");
    $stmt->bind_param("ssii", $nombre, $user, $rol, $id);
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

<div class="topbar">Editar Usuario</div>

<div class="contenido">

<div class="form-box">

<form method="POST">

<input name="nombre" value="<?php echo $usuario['nombre']; ?>" required>
<input name="usuario" value="<?php echo $usuario['usuario']; ?>" required>

<select name="rol">
<?php while($r = $roles->fetch_assoc()) { ?>
<option value="<?php echo $r['id_rol']; ?>"
<?php if($usuario['id_rol'] == $r['id_rol']) echo "selected"; ?>>
<?php echo $r['nombre_rol']; ?>
</option>
<?php } ?>
</select>

<button>Actualizar</button>

</form>

</div>

</div>
</div>

</body>
</html>