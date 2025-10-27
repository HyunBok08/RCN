<?php
include("../conexion.php");
header('Content-Type: application/json; charset=utf-8');

$query = "SELECT * FROM casting ORDER BY id DESC";
$resultado = $conexion->query($query);

$castings = [];

if ($resultado && $resultado->num_rows > 0) {
    while ($fila = $resultado->fetch_assoc()) {
        $castings[] = $fila;
    }
}

echo json_encode($castings);
?>
