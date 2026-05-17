<link rel="stylesheet" href="style.css">

<div class="navbar">
    <div class="logo">Agencia de Viajes</div>
</div>

<div class="form-container">

<form action="insertar_vuelo.php" method="POST">
<h2>Agregar Vuelo</h2>

Origen:
<input type="text" name="origen" required>

Destino:
<input type="text" name="destino" required>

Fecha:
<input type="date" name="fecha" required>

Plazas:
<input type="number" name="plazas" required>

Precio:
<input type="number" name="precio" required>

<button>Guardar</button>

<br><br>

<a href="index.php" class="btn-volver">⬅ Volver</a>

</form>

</div>