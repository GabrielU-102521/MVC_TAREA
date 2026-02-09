<h2>Crear Nuevo Producto</h2>
<form action="index.php?controller=producto&action=store" method="POST">
    <label>Nombre:</label><br>
    <input type="text" name="nombre" required minlength="3"><br><br>

    <label>Descripción:</label><br>
    <textarea name="descripcion"></textarea><br><br>

    <label>Precio:</label><br>
    <input type="number" step="0.01" name="precio" required><br><br>

    <label>Stock:</label><br>
    <input type="number" name="stock" required><br><br>

    <button type="submit">Guardar Producto</button>
    <a href="index.php">Cancelar</a>
</form>