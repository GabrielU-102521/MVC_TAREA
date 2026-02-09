<?php
require_once '../models/Producto.php';

class ProductoController
{

    public function index() {
    $p = new Producto();
    
    // Verificamos si existe el parámetro 'busqueda' en la URL
    if (isset($_GET['busqueda']) && !empty($_GET['busqueda'])) {
        $todosLosProductos = $p->buscar($_GET['busqueda']);
    } else {
        $todosLosProductos = $p->listar();
    }
    
    require_once '../views/productos/listar.php';
}

    public function create()
    {
        require_once '../views/productos/crear.php';
    }

    // Procesa el formulario y guarda en la BD
    public function store()
    {
        if ($_POST) {
            $nombre = $_POST['nombre'];
            $precio = $_POST['precio'];
            $stock = $_POST['stock'];
            $descripcion = $_POST['descripcion'];

            // Validaciones básicas
            if (strlen($nombre) >= 3 && $precio > 0 && $stock >= 0) {
                $p = new Producto();
                $p->guardar($nombre, $descripcion, $precio, $stock);

                // Redirigir al listado tras guardar
                header("Location: index.php");
            } else {
                echo "Error: Datos no válidos. El nombre debe tener +3 caracteres, precio > 0 y stock >= 0.";
                echo "<br><a href='index.php?action=create'>Volver</a>";
            }
        }
    }
    public function edit()
    {
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $p = new Producto();
            $producto = $p->buscarPorId($id); // Obtenemos los datos actuales
            require_once '../views/productos/editar.php';
        }
    }

    public function update()
    {
        if ($_POST) {
            $id = $_POST['id'];
            $nombre = $_POST['nombre'];
            $precio = $_POST['precio'];
            $stock = $_POST['stock'];
            $descripcion = $_POST['descripcion'];

            $p = new Producto();
            $p->actualizar($id, $nombre, $descripcion, $precio, $stock);
            header("Location: index.php");
        }
    }

    public function delete()
    {
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $p = new Producto();
            $p->eliminar($id);
            header("Location: index.php");
        }
    }
}
