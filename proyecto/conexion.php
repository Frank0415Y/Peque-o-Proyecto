<?php
$conexion = new mysqli("localhost", "root", "", "db_mercado");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>