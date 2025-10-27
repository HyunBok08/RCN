<?php
include("../conexion.php");

$nombre = $_POST['nombre'];
$edad = $_POST['edad'];
$ciudad = $_POST['ciudad'];
$rol = $_POST['rol'];

$query = "INSERT INTO casting (nombre, edad, ciudad, rol) VALUES ('$nombre', '$edad', '$ciudad', '$rol')";
if ($conexion->query($query)) {
    echo json_encode(["success" => true, "message" => "✅ Registro guardado con éxito"]);
} else {
    echo json_encode(["success" => false, "message" => "❌ Error al guardar"]);
}
?>
