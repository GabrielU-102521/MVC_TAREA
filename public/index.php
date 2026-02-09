<?php
// 1. Cargar la conexión y los controladores (los crearemos en el siguiente paso)
require_once '../config/db.php';
require_once '../controllers/ProductoController.php';

// 2. Definir controlador por defecto
$nombre_controlador = isset($_GET['controller']) ? $_GET['controller'] : 'producto';
$nombre_controlador = ucfirst($nombre_controlador) . 'Controller'; // Ejemplo: ProductoController

// 3. Definir acción (método) por defecto
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

// 4. Verificar si la clase existe y ejecutar la acción
if (class_exists($nombre_controlador)) {
    $controlador = new $nombre_controlador();
    
    // Si el método existe en el controlador, lo llamamos
    if (method_exists($controlador, $action)) {
        $controlador->$action();
    } else {
        echo "La acción no existe.";
    }
} else {
    echo "El controlador no existe.";
}