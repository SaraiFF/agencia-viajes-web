<?php 
session_start();
include("conexion.php");

$vuelos = $conn->query("SELECT * FROM VUELO")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="navbar">

    <div class="logo">Agencia de Viajes</div>

    <div class="menu">
        <a href="form_vuelo.php">Vuelos</a>
        <a href="form_hotel.php">Hoteles</a>
        <a href="consulta_avanzada.php">Reportes</a>
    </div>

    <a href="carrito.php" class="cart">
        🛒
        <span class="badge">
            <?= isset($_SESSION['carrito']) ? count($_SESSION['carrito']) : 0 ?>
        </span>
    </a>

</div>

<div class="container">

<h2>Encuentra tu próximo destino</h2>
<input type="text" placeholder="Buscar vuelos..." style="padding:10px;width:60%;margin:10px;">

<div class="grid">

<?php foreach($vuelos as $v): ?>
<div class="card">
    <div class="card-title"><?= $v['destino'] ?></div>
    <div class="card-sub"><?= $v['origen'] ?> → <?= $v['destino'] ?></div>
    <div class="price">$<?= number_format($v['precio'],0,',','.') ?> CLP</div>

    <a class="btn" href="agregar_carrito.php?id=<?= $v['id_vuelo'] ?>">
        Agregar
    </a>
</div>
<?php endforeach; ?>

</div>

</div>

<!-- AVIÓN -->
<div class="avion">✈️</div>

</body>
</html>