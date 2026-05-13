<?php
include("config/conexion.php");

$roles = $conn->query("SELECT * FROM roles");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Registro</title>
<link rel="stylesheet" href="assets/css/estilos.css">
<style>
.roles {
    display: flex;
    justify-content: space-between;
    margin-top: 10px;
}

.roles label {
    background: #020617;
    border: 1px solid #334155;
    padding: 10px;
    border-radius: 6px;
    cursor: pointer;
    width: 30%;
    text-align: center;
    color: white;
}

.roles input {
    display: none;
}

.roles input:checked + label {
    background: #00c6ff;
    color: white;
    border: none;
}
</style>
</head>

<body>

<div class="container">

<div class="left">
    <h1>SMART BIN</h1>
    <p>Crear nuevo usuario</p>
</div>

<div class="right">

<h2>Registro</h2>

<form action="controllers/registro.php" method="POST">

<input type="text" name="nombre" placeholder="Nombre completo" required>
<input type="text" name="usuario" placeholder="Usuario" required>
<input type="password" name="password" placeholder="Contraseña" required>

<!-- ROLES VISUALES -->
<div class="roles">

<?php while($r = $roles->fetch_assoc()) { ?>
    <div>
        <input type="radio" name="rol" value="<?php echo $r['id_rol']; ?>" id="rol<?php echo $r['id_rol']; ?>" required>
        <label for="rol<?php echo $r['id_rol']; ?>">
            <?php echo $r['nombre_rol']; ?>
        </label>
    </div>
<?php } ?>

</div>

<button class="btn-login">Registrar</button>

</form>

<a href="index.php" class="btn-registro">Volver</a>

</div>

</div>

</body>
</html>