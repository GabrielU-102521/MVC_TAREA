<h2>Editar Producto</h2>
<form action="index.php?action=update" method="POST">
    <input type="hidden" name="id" value="<?= $producto['id']; ?>">

    <label>Nombre:</label><br>
    <input type="text" name="nombre" value="<?= $producto['nombre']; ?>" required><br><br>

    <label>Descripción:</label><br>
    <textarea name="descripcion"><?= $producto['descripcion']; ?></textarea><br><br>

    <label>Precio:</label><br>
    <input type="number" step="0.01" name="precio" value="<?= $producto['precio']; ?>" required><br><br>

    <label>Stock:</label><br>
    <input type="number" name="stock" value="<?= $producto['stock']; ?>" required><br><br>

    <button type="submit">Actualizar Producto</button>
    <a href="index.php">Cancelar</a>
</form>