<?php
header('Content-Type: application/json; charset=utf-8');

$conexion = new mysqli("localhost", "root", "", "proyecto");

if ($conexion->connect_error) {
    echo json_encode(["error" => "Error de conexión: " . $conexion->connect_error]);
    exit;
}

$sql = "SELECT id, nombre_completo, email, telefono, edad, tipo_boleta, cantidad, dia_preferido, total, estado, fecha_reserva FROM reservas";
$resultado = $conexion->query($sql);

if ($resultado === false) {
    echo json_encode(["error" => "Error en la consulta: " . $conexion->error]);
    exit;
}

if ($resultado->num_rows > 0) {
    $reservas = [];
    while ($fila = $resultado->fetch_assoc()) {
        $reservas[] = $fila;
    }
    echo json_encode($reservas, JSON_UNESCAPED_UNICODE);
} else {
    echo json_encode([]);
}

$conexion->close();
?>


