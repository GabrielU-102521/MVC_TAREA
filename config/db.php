<?php
class Database {
    public static function conectar() {
        $host = "localhost";
        $user = "root";
        $pass = ""; // Por defecto en XAMPP es vacío
        $db = "tienda";

        $conexion = new mysqli($host, $user, $pass, $db);
        $conexion->query("SET NAMES 'utf8'");
        
        return $conexion;
    }
}
?>
