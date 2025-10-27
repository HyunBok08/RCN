<?php
include("c../conexion.php"); // Asegúrate de que el archivo conexion.php esté en la misma carpeta

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo json_encode(["success" => false, "message" => "No se recibieron datos."]);
    exit;
}

$nombre_completo = $data['nombre_completo'] ?? '';
$correo = $data['correo'] ?? '';
$telefono = $data['telefono'] ?? '';
$edad = $data['edad'] ?? '';
$genero = $data['genero'] ?? '';
$ciudad = $data['ciudad'] ?? '';
$roleType = $data['roleType'] ?? '';
$experiencia = $data['experiencia'] ?? '';

if (empty($nombre_completo) || empty($correo)) {
    echo json_encode(["success" => false, "message" => "Faltan campos obligatorios."]);
    exit;
}

$stmt = $conexion->prepare("INSERT INTO casting (nombre_completo, correo, telefono, edad, genero, ciudad, rol, experiencia, fecha_registro) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");
$stmt->bind_param("sssissss", $nombre_completo, $correo, $telefono, $edad, $genero, $ciudad, $roleType, $experiencia);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Registro exitoso"]);
} else {
    echo json_encode(["success" => false, "message" => "Error al guardar: " . $stmt->error]);
}

$stmt->close();
$conexion->close();
?>
