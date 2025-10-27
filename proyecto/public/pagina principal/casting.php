<?php
include("../conexion.php");

// Obtener todos los castings
$sql = "SELECT * FROM casting";
$resultado = $conexion->query($sql);

$castings = [];

if ($resultado->num_rows > 0) {
    while ($fila = $resultado->fetch_assoc()) {
        $castings[] = $fila;
    }
}

// Retornar en formato JSON (útil si vas a usar fetch en JavaScript)
header('Content-Type: application/json');
echo json_encode($castings);
?>
