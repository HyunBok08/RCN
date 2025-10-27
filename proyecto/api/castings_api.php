<?php
header("Content-Type: application/json");
include_once("../public/conexion.php");

// Verificar método HTTP
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {

    // 🟢 Obtener todos los castings
    case 'GET':
        $sql = "SELECT * FROM casting ORDER BY id DESC";
        $result = $conexion->query($sql);
        $castings = [];
        while ($row = $result->fetch_assoc()) {
            $castings[] = $row;
        }
        echo json_encode($castings);
        break;

    // 🟡 Crear un nuevo casting
    case 'POST':
        $data = json_decode(file_get_contents("php://input"), true);
        $nombre = $data['nombre_completo'];
        $correo = $data['correo'];
        $telefono = $data['telefono'];
        $edad = $data['edad'];
        $genero = $data['genero'];
        $ciudad = $data['ciudad'];
        $rol = $data['rol'];
        $experiencia = $data['experiencia'];

        $sql = "INSERT INTO casting (nombre_completo, correo, telefono, edad, genero, ciudad, rol, experiencia, fecha_registro)
                VALUES ('$nombre', '$correo', '$telefono', '$edad', '$genero', '$ciudad', '$rol', '$experiencia', NOW())";
        if ($conexion->query($sql)) {
            echo json_encode(["mensaje" => "Casting creado correctamente"]);
        } else {
            echo json_encode(["error" => $conexion->error]);
        }
        break;

    // 🔵 Editar un casting
    case 'PUT':
        $data = json_decode(file_get_contents("php://input"), true);
        $id = $data['id'];

        $sql = "UPDATE casting SET 
                    nombre_completo='{$data['nombre_completo']}',
                    correo='{$data['correo']}',
                    telefono='{$data['telefono']}',
                    edad='{$data['edad']}',
                    genero='{$data['genero']}',
                    ciudad='{$data['ciudad']}',
                    rol='{$data['rol']}',
                    experiencia='{$data['experiencia']}'
                WHERE id=$id";

        if ($conexion->query($sql)) {
            echo json_encode(["mensaje" => "Casting actualizado correctamente"]);
        } else {
            echo json_encode(["error" => $conexion->error]);
        }
        break;

    // 🔴 Eliminar un casting
    case 'DELETE':
        $data = json_decode(file_get_contents("php://input"), true);
        $id = $data['id'];
        $sql = "DELETE FROM casting WHERE id = $id";
        if ($conexion->query($sql)) {
            echo json_encode(["mensaje" => "Casting eliminado correctamente"]);
        } else {
            echo json_encode(["error" => $conexion->error]);
        }
        break;

    default:
        echo json_encode(["error" => "Método no permitido"]);
        break;
}
?>
