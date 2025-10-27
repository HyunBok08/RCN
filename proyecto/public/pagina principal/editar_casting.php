<?php
header('Content-Type: application/json');

$conn = new mysqli('localhost', 'root', '', 'proyecto');

if ($conn->connect_error) {
    echo json_encode(['success' => false, 'error' => 'Error de conexión']);
    exit;
}

$id = $_POST['id'];
$nombre = $_POST['nombre_completo'];
$correo = $_POST['correo'];
$telefono = $_POST['telefono'];
$edad = $_POST['edad'];
$genero = $_POST['genero'];
$ciudad = $_POST['ciudad'];
$rol = $_POST['rol'];
$experiencia = $_POST['experiencia'];

$sql = "UPDATE casting SET 
        nombre_completo = ?, 
        correo = ?, 
        telefono = ?, 
        edad = ?, 
        genero = ?, 
        ciudad = ?, 
        rol = ?, 
        experiencia = ? 
        WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssssssi", $nombre, $correo, $telefono, $edad, $genero, $ciudad, $rol, $experiencia, $id);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Registro actualizado correctamente']);
} else {
    echo json_encode(['success' => false, 'error' => $stmt->error]);
}

$stmt->close();
$conn->close();
?>