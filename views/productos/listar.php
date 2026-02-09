<h2>Listado de Productos</h2>
<div style="margin-bottom: 20px;">
    <form action="index.php" method="GET" style="display: inline-block;">
        <input type="hidden" name="controller" value="producto">
        <input type="hidden" name="action" value="index">
        
        <input type="text" name="busqueda" placeholder="Buscar por nombre..." 
               value="<?= isset($_GET['busqueda']) ? $_GET['busqueda'] : '' ?>">
        <button type="submit">Buscar</button>
        <a href="index.php">Limpiar</a>
    </form>
    
    <a href="index.php?action=create" style="margin-left: 20px;">+ Crear Nuevo Producto</a>
</div>

<br><br>
<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Descripción</th>
        <th>Precio</th>
        <th>Stock</th>
        <th>Acciones</th>
    </tr>
    <?php while($prod = $todosLosProductos->fetch_assoc()): ?>
        <tr>
            <td><?= $prod['id']; ?></td>
            <td><?= $prod['nombre']; ?></td>
            <td><?= $prod['descripcion']; ?></td>
            <td>$<?= $prod['precio']; ?></td>
            <td><?= $prod['stock']; ?></td>
            <td>
                <a href="index.php?action=edit&id=<?= $prod['id']; ?>">Editar</a> | 
                <a href="index.php?action=delete&id=<?= $prod['id']; ?>" 
                   onclick="return confirm('¿Estás seguro de eliminar este producto?')">Eliminar</a>
            </td>
        </tr>
    <?php endwhile; ?>
</table>