<?php
include("conexion.php");
?>

<link rel="stylesheet" href="style.css">

<div class="navbar">
    <div class="logo">Reportes</div>
</div>

<div class="container">

<h2>📊 Reservas por Hotel</h2>

<?php
$sql = "
SELECT 
    h.nombre,
    h.ubicacion,
    COUNT(r.id_reserva) AS total
FROM HOTEL h
LEFT JOIN RESERVA r ON h.id_hotel = r.id_hotel
GROUP BY h.id_hotel
";

$result = $conn->query($sql);

echo "<div class='grid'>";

foreach ($result as $row) {
    echo "<div class='card'>";
    echo "<div class='card-title'>{$row['nombre']}</div>";
    echo "<div class='card-sub'>{$row['ubicacion']}</div>";
    echo "<div class='price'>Reservas: {$row['total']}</div>";
    echo "</div>";
}

echo "</div>";
?>

<br>

<h2>🔥 Hoteles con más de 2 reservas</h2>

<?php
$sql2 = "
SELECT 
    h.nombre,
    COUNT(r.id_reserva) AS total
FROM HOTEL h
INNER JOIN RESERVA r ON h.id_hotel = r.id_hotel
GROUP BY h.id_hotel
HAVING total > 2
";

$result2 = $conn->query($sql2);

echo "<div class='grid'>";

foreach ($result2 as $row) {
    echo "<div class='card'>";
    echo "<div class='card-title'>{$row['nombre']}</div>";
    echo "<div class='price'>🔥 {$row['total']} reservas</div>";
    echo "</div>";
}

echo "</div>";
?>

</div>