<?php
$servidor = "localhost";
$usuario = "root"; 
$password = ""; 
$base_datos = "masa_erp_db";

// Crear la conexión a la base de datos
$conn = new mysqli($servidor, $usuario, $password, $base_datos);

// Forzar codificación para aceptar tildes, ñ y símbolos de moneda
$conn->set_charset("utf8mb4");

// Verificar si hay errores de conexión
if ($conn->connect_error) {
    die("La conexión ha fallado: " . $conn->connect_error);
}
?>