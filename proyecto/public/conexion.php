<?php
$conexion = new mysqli("localhost", "root", "", "proyecto"); // nombre de tu BD

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>
