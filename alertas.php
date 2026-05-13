<?php
include("config/conexion.php");

if (!isset($_SESSION['rol'])) {
    header("Location: index.php");
    exit();
}

$rol = $_SESSION['rol'];

$contenedores = $conn->query("SELECT * FROM contenedores");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Alertas</title>

<link rel="stylesheet" href="assets/css/dashboard.css">

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"></script>

<style>
#map {
    height: 350px;
    border-radius: 10px;
    margin-bottom: 20px;
}

.alerta {
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 10px;
    display: flex;
    justify-content: space-between;
}

.lleno { background: #fee2e2; }
.medio { background: #fef3c7; }
.vacio { background: #dcfce7; }

.btn-activo {
    background: #ef4444;
    color: white;
    border: none;
    padding: 8px;
    border-radius: 6px;
    cursor: pointer;
}

.btn-disabled {
    background: #cbd5e1;
    padding: 8px;
    border-radius: 6px;
    border: none;
}
</style>
</head>

<body>

<!-- SIDEBAR SEGÚN ROL -->
<div class="sidebar">
    <h2>SMART BIN</h2>

    <?php if($rol == 1){ ?>
        <a href="dashboard_admin.php">Dashboard</a>
        <a href="usuarios.php">Usuarios</a>
        <a href="contenedores.php">Contenedores</a>
        <a href="alertas.php">Alertas</a>
    <?php } ?>

    <?php if($rol == 3){ ?>
        <a href="dashboard_recolector.php">Dashboard</a>
        <a href="alertas.php">Alertas</a>
    <?php } ?>

    <a href="logout.php">Salir</a>
</div>

<div class="main">

<div class="topbar">Alertas del Sistema</div>

<div class="contenido">

<h2>Mapa</h2>
<div id="map"></div>

<h2>Contenedores</h2>

<?php while($c = $contenedores->fetch_assoc()) {

    $clase = "vacio";
    $msg = "Sin problema";

    if($c['estado_actual']=="Medio"){
        $clase = "medio";
        $msg = "Nivel medio";
    }

    if($c['estado_actual']=="Lleno"){
        $clase = "lleno";
        $msg = "Alerta: recolectar";
    }
?>

<div class="alerta <?php echo $clase; ?>">

<div>
<strong><?php echo $c['codigo_contenedor']; ?></strong><br>
<?php echo $c['ubicacion']; ?> - <?php echo $msg; ?>
</div>

<div>
<?php if($c['estado_actual']=="Lleno"){ ?>
<button class="btn-activo">Enviar recolector</button>
<?php } else { ?>
<button class="btn-disabled" disabled>No disponible</button>
<?php } ?>
</div>

</div>

<?php } ?>

</div>
</div>

<script>
var map = L.map('map').setView([-16.5, -68.15], 13);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {}).addTo(map);

L.marker([-16.5, -68.15]).addTo(map)
.bindPopup("Contenedores activos");
</script>

</body>
</html>