<?php
session_start();
include("../conexion.php");

// Verificar si la sesión está activa y si hay un usuario autenticado
if (
    !isset($_SESSION['rol']) || 
    $_SESSION['rol'] !== 'usuario' || 
    !isset($_SESSION['id_usuario'])
) {
    echo json_encode(["success" => false, "message" => "Acceso no autorizado o sesión expirada."]);
    exit;
}

// Recibir los datos enviados desde el formulario (JSON)
$data = json_decode(file_get_contents("php://input"), true);

// Validar que existan los datos
if (
    empty($data['fullName']) || empty($data['email']) || empty($data['phone']) ||
    empty($data['age']) || empty($data['ticketName']) || empty($data['ticketPrice']) ||
    empty($data['ticketQuantity']) || empty($data['totalAmount'])
) {
    echo json_encode(["success" => false, "message" => "Faltan datos"]);
    exit;
}

// Asignar variables
$nombre_completo = $data['fullName'];
$email = $data['email'];
$telefono = $data['phone'];
$edad = $data['age'];
$tipo_boleta = $data['ticketName'];
$precio_boleta = $data['ticketPrice'];
$dia_preferido = $data['preferredDay'];
$cantidad = $data['ticketQuantity'];
$total = $data['totalAmount'];
$fecha_reserva = date('Y-m-d H:i:s');
$estado = 'Confirmado';
$id_usuario = $_SESSION['id_usuario'];

// Validar conexión
if (!$conexion) {
    echo json_encode(["success" => false, "message" => "Error de conexión con la base de datos."]);
    exit;
}

// Insertar los datos en la base de datos
$sql = "INSERT INTO reservas (nombre_completo, email, telefono, edad, tipo_boleta, precio_boleta, dia_preferido, cantidad, total, fecha_reserva, estado, id_usuario)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $conexion->prepare($sql);

if ($stmt === false) {
    echo json_encode(["success" => false, "message" => "Error en la preparación de la consulta: " . $conexion->error]);
    exit;
}

$stmt->bind_param(
    "sssisssiissi",
    $nombre_completo,
    $email,
    $telefono,
    $edad,
    $tipo_boleta,
    $precio_boleta,
    $dia_preferido,
    $cantidad,
    $total,
    $fecha_reserva,
    $estado,
    $id_usuario
);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Reserva guardada correctamente"]);
} else {
    echo json_encode(["success" => false, "message" => "Error al guardar la reserva: " . $stmt->error]);
}

$stmt->close();
$conexion->close();
?>
