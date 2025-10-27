<?php
include("../conexion.php");
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre_completo'];
    $correo = $_POST['correo'];
    $telefono = $_POST['telefono'];
    $edad = $_POST['edad'];
    $genero = $_POST['genero'];
    $ciudad = $_POST['ciudad'];
    $rol = $_POST['rol'];
    $experiencia = $_POST['experiencia'];

    $query = "INSERT INTO casting (nombre_completo, correo, telefono, edad, genero, ciudad, rol, experiencia, fecha_registro)
              VALUES ('$nombre', '$correo', '$telefono', '$edad', '$genero', '$ciudad', '$rol', '$experiencia', NOW())";

    if ($conexion->query($query)) {
        echo json_encode(["success" => true, "message" => "Casting creado correctamente"]);
    } else {
        echo json_encode(["success" => false, "error" => $conexion->error]);
    }
}
?>
