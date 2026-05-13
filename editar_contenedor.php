<?php
include("config/conexion.php");

$id = $_GET['id'];
$c = $conn->query("SELECT * FROM contenedores WHERE id_contenedor=$id")->fetch_assoc();

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $codigo = $_POST['codigo'];
    $ubicacion = $_POST['ubicacion'];
    $capacidad = $_POST['capacidad'];
    $estado = $_POST['estado'];

    $stmt = $conn->prepare("UPDATE contenedores SET codigo_contenedor=?, ubicacion=?, capacidad=?, estado_actual=? WHERE id_contenedor=?");
    $stmt->bind_param("ssisi", $codigo, $ubicacion, $capacidad, $estado, $id);
    $stmt->execute();

    header("Location: contenedores.php");
}
?>

<form method="POST">
<input name="codigo" value="<?php echo $c['codigo_contenedor']; ?>">
<input name="ubicacion" value="<?php echo $c['ubicacion']; ?>">
<input name="capacidad" value="<?php echo $c['capacidad']; ?>">

<select name="estado">
<option>Vacío</option>
<option>Medio</option>
<option>Lleno</option>
</select>

<button>Actualizar</button>
</form>
