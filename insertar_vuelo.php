<?php
include("conexion.php");

$stmt = $conn->prepare("
INSERT INTO VUELO (origen, destino, fecha, plazas_disponibles, precio)
VALUES (?, ?, ?, ?, ?)
");

$stmt->execute([
    $_POST['origen'],
    $_POST['destino'],
    $_POST['fecha'],
    $_POST['plazas'],
    $_POST['precio']
]);

echo "Vuelo agregado";