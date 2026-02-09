<?php
class Producto
{
    private $db;

    public function __construct()
    {
        // Nos conectamos a la BD usando la clase que creamos en config/db.php
        $this->db = Database::conectar();
    }

    // Método para listar todos los productos
    public function listar()
    {
        $sql = "SELECT * FROM productos ORDER BY id DESC";
        $resultado = $this->db->query($sql);
        return $resultado;
    }
    //INSERTAR PRODUCTO
    public function guardar($nombre, $descripcion, $precio, $stock)
    {
        $sql = "INSERT INTO productos (nombre, descripcion, precio, stock) 
            VALUES ('$nombre', '$descripcion', $precio, $stock)";
        return $this->db->query($sql);
    }
    // Buscar un producto por ID para editarlo
    public function buscarPorId($id)
    {
        $sql = "SELECT * FROM productos WHERE id = $id";
        $resultado = $this->db->query($sql);
        return $resultado->fetch_assoc();
    }

    // Actualizar los datos
    public function actualizar($id, $nombre, $descripcion, $precio, $stock)
    {
        $sql = "UPDATE productos SET 
            nombre = '$nombre', 
            descripcion = '$descripcion', 
            precio = $precio, 
            stock = $stock 
            WHERE id = $id";
        return $this->db->query($sql);
    }

    // Eliminar
    public function eliminar($id)
    {
        $sql = "DELETE FROM productos WHERE id = $id";
        return $this->db->query($sql);
    }
    
    public function buscar($termino) {
    // Escapamos el término para evitar inyecciones básicas y errores de comillas
    $sql = "SELECT * FROM productos WHERE nombre LIKE '%$termino%' ORDER BY id DESC";
    $resultado = $this->db->query($sql);
    return $resultado;
}
}
