<?php
session_start();
include("conexion.php");

if (!empty($_SESSION['carrito'])) {

    foreach($_SESSION['carrito'] as $id_vuelo) {

        $stmt = $conn->prepare("
        INSERT INTO RESERVA (id_cliente, fecha_reserva, id_vuelo, id_hotel)
        VALUES (?, CURDATE(), ?, ?)
        ");

        $stmt->execute([rand(1,100), $id_vuelo, 1]); // hotel fijo para demo
    }

    $_SESSION['carrito'] = [];
}

echo "Reserva confirmada";