<?php
session_start();
include("conexion.php");

if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}
?>

<link rel="stylesheet" href="style.css">

<div class="navbar">
    <div class="logo">Carrito</div>
</div>

<div class="container">

<?php
$total = 0;

if (count($_SESSION['carrito']) > 0) {

    foreach($_SESSION['carrito'] as $id) {

        $stmt = $conn->prepare("SELECT * FROM VUELO WHERE id_vuelo=?");
        $stmt->execute([$id]);
        $v = $stmt->fetch();

        if ($v) {
            echo "<div class='card'>";
            echo "<div class='card-title'>$v[destino]</div>";
            echo "<div class='price'>$" . number_format($v['precio'],0,',','.') . " CLP</div>";
            echo "</div>";

            $total += $v['precio'];
        }
    }

    echo "<h2>Total: $" . number_format($total,0,',','.') . " CLP</h2>";
    echo "<a class='btn' href='confirmar_reserva.php'>Confirmar reserva</a>";

} else {
    echo "<p>Carrito vacío</p>";
}
?>

<br><br>
<a href="index.php" class="btn-volver">⬅ Volver</a>

</div>