<?php
include("config/conexion.php");

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $usuario = $_POST['usuario'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE usuario = ?");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        $row = $result->fetch_assoc();

        if (password_verify($password, $row['password'])) {

            $_SESSION['id'] = $row['id_usuario'];
            $_SESSION['rol'] = $row['id_rol'];

            if ($row['id_rol'] == 1) {
                header("Location: dashboard_admin.php");
            } elseif ($row['id_rol'] == 2) {
                header("Location: dashboard_supervisor.php");
            } else {
                header("Location: dashboard_recolector.php");
            }
            exit();

        } else {
            $error = "Contraseña incorrecta";
        }

    } else {
        $error = "Usuario no existe";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Login</title>
<link rel="stylesheet" href="assets/css/estilos.css">
</head>

<body>

<div class="container">

<div class="left">
    <h1>SMART BIN</h1>
    <p>Monitoreo de contenedores en tiempo real</p>
</div>

<div class="right">

    <h2>Iniciar Sesión</h2>

    <?php if($error != "") echo "<div class='error'>$error</div>"; ?>

    <form method="POST">
        <input type="text" name="usuario" placeholder="Usuario" required>
        <input type="password" name="password" placeholder="Contraseña" required>

        <button type="submit" class="btn-login">Ingresar</button>
    </form>

    <p class="registro-texto">¿No tienes cuenta?</p>
    <a href="registro.php" class="btn-registro">Crear cuenta</a>

</div>

</div>

</body>
</html>