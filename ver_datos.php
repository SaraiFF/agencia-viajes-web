<?php
include("conexion.php");
?>

<link rel="stylesheet" href="style.css">

<header>📋 Datos</header>

<h2 style="text-align:center;">Vuelos</h2>

<table>
<tr><th>Origen</th><th>Destino</th><th>Precio</th></tr>

<?php
foreach($conn->query("SELECT * FROM VUELO") as $v){
    echo "<tr>
    <td>$v[origen]</td>
    <td>$v[destino]</td>
    <td>$ " . number_format($v['precio'],0,',','.') . "</td>
    </tr>";
}
?>

</table>