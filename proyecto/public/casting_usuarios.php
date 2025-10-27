<?php
header("Content-Type: application/json");
include("conexion.php");

// Recibir los datos del formulario en formato JSON
$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo json_encode(["success" => false, "message" => "Datos no recibidos correctamente"]);
    exit;
}

// Asignar variables
$nombre = $conexion->real_escape_string($data["nombre_completo"]);
$correo = $conexion->real_escape_string($data["correo"]);
$telefono = $conexion->real_escape_string($data["telefono"]);
$edad = intval($data["edad"]);
$genero = $conexion->real_escape_string($data["genero"]);
$ciudad = $conexion->real_escape_string($data["ciudad"]);
$rol = $conexion->real_escape_string($data["roleType"]);
$experiencia = $conexion->real_escape_string($data["experiencia"]);
$fecha_registro = date("Y-m-d H:i:s");

// Insertar en base de datos
$query = "INSERT INTO casting (nombre_completo, correo, telefono, edad, genero, ciudad, rol, experiencia, fecha_registro)
          VALUES ('$nombre', '$correo', '$telefono', '$edad', '$genero', '$ciudad', '$rol', '$experiencia', '$fecha_registro')";

if ($conexion->query($query) === TRUE) {
    echo json_encode(["success" => true, "message" => "Registro guardado correctamente"]);
} else {
    echo json_encode(["success" => false, "message" => "Error al guardar: " . $conexion->error]);
}

$conexion->close();
?>
