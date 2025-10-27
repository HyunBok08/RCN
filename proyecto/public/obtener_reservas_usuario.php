<?php
session_start();
$conexion = new mysqli("localhost", "root", "", "tomorrowland");

if ($conexion->connect_error) {
    die(json_encode(["error" => "Error de conexión: " . $conexion->connect_error]));
}

// Verificar si hay una sesión activa
if (!isset($_SESSION['rol'])) {
    echo json_encode(["error" => "No hay una sesión activa."]);
    exit;
}

$rol = $_SESSION['rol'];

// ✅ Si es empleado → puede ver TODAS las reservas
if ($rol === 'empleado') {
    $sql = "SELECT * FROM reservas ORDER BY fecha_reserva DESC";
    $stmt = $conexion->prepare($sql);
}

// ✅ Si es usuario → solo sus reservas
elseif ($rol === 'usuario' && isset($_SESSION['id_usuario'])) {
    $id_usuario = $_SESSION['id_usuario'];
    $sql = "SELECT * FROM reservas WHERE id_usuario = ? ORDER BY fecha_reserva DESC";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $id_usuario);
} 
else {
    echo json_encode(["error" => "Rol no reconocido o sesión inválida."]);
    exit;
}

// Ejecutar y obtener resultados
$stmt->execute();
$resultado = $stmt->get_result();

$reservas = [];
while ($fila = $resultado->fetch_assoc()) {
    $reservas[] = $fila;
}

header('Content-Type: application/json');
echo json_encode($reservas);

$stmt->close();
$conexion->close();
?>

