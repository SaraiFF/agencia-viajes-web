<link rel="stylesheet" href="style.css">

<div class="navbar">
    <div class="logo">Agencia de Viajes</div>
</div>

<div class="form-container">

<form action="insertar_hotel.php" method="POST">
<h2>Agregar Hotel</h2>

Nombre:
<input type="text" name="nombre" required>

Ubicación:
<input type="text" name="ubicacion" required>

Habitaciones:
<input type="number" name="habitaciones" required>

Tarifa:
<input type="number" name="tarifa" required>

<button>Guardar</button>

<br><br>

<a href="index.php" class="btn-volver">⬅ Volver</a>

</form>

</div>