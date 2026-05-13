<?php
include("config/conexion.php");

if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 3) {
    header("Location: index.php");
    exit();
}

/* CONTENEDORES SOLO IMPORTANTES PARA RECOLECTOR */
$contenedores = $conn->query("
SELECT * FROM contenedores 
WHERE estado_actual = 'Lleno' OR estado_actual = 'Medio'
");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Panel Recolector</title>
<link rel="stylesheet" href="assets/css/dashboard.css">

<style>
.card-estado {
    padding: 15px;
    border-radius: 10px;
    color: white;
    margin-bottom: 15px;
}

.lleno { background: #ef4444; }
.medio { background: #f59e0b; }

.btn {
    padding: 8px 12px;
    border-radius: 6px;
    border: none;
    cursor: pointer;
    background: white;
    color: black;
    margin-top: 10px;
}
</style>

</head>

<body>

<!-- SIDEBAR SOLO RECOLECTOR -->
<div class="sidebar">
    <h2>SMART BIN</h2>
    <a href="dashboard_recolector.php">Dashboard</a>
    <a href="alertas.php">Alertas</a>
    <a href="logout.php">Salir</a>
</div>

<div class="main">

<div class="topbar">Panel Recolector</div>

<div class="contenido">

<h1>Contenedores Prioritarios</h1>

<?php while($c = $contenedores->fetch_assoc()) {

    $clase = ($c['estado_actual'] == "Lleno") ? "lleno" : "medio";
?>

<div class="card-estado <?php echo $clase; ?>">

<strong><?php echo $c['codigo_contenedor']; ?></strong><br>
<?php echo $c['ubicacion']; ?><br>
Estado: <?php echo $c['estado_actual']; ?>

<?php if($c['estado_actual'] == "Lleno"){ ?>
<form action="marcar_recojo.php" method="GET">
<input type="hidden" name="id" value="<?php echo $c['id_contenedor']; ?>">
<button class="btn">Marcar como recogido</button>
</form>
<?php } ?>

</div>

<?php } ?>

</div>
</div>

</body>
</html>