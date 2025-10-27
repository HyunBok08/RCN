<?php
include("conexion.php");

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// ✅ Permitir solicitudes preflight (CORS)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Función auxiliar para obtener datos JSON del cuerpo de la solicitud
function getRequestData() {
    $input = file_get_contents("php://input");
    return json_decode($input, true);
}

// =========================
//      MÉTODO GET
// =========================
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (isset($_GET['id'])) {
        $id = intval($_GET['id']);
        $sql = "SELECT * FROM casting WHERE id = $id";
        $resultado = $conexion->query($sql);
        $datos = $resultado->fetch_assoc();
    } else {
        $sql = "SELECT * FROM casting";
        $resultado = $conexion->query($sql);
        $datos = [];
        while ($fila = $resultado->fetch_assoc()) {
            $datos[] = $fila;
        }
    }

    echo json_encode($datos);
}

// =========================
//      MÉTODO POST
// =========================
elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = getRequestData();
    $nombre = $conexion->real_escape_string($data['nombre_completo']);
    $email = $conexion->real_escape_string($data['email']);
    $telefono = $conexion->real_escape_string($data['telefono']);
    $edad = intval($data['edad']);
    $genero = $conexion->real_escape_string($data['genero']);
    $ciudad = $conexion->real_escape_string($data['ciudad']);
    $rol = $conexion->real_escape_string($data['rol']);
    $estado = $conexion->real_escape_string($data['estado']);

    $sql = "INSERT INTO casting (nombre_completo, email, telefono, edad, genero, ciudad, rol, estado, fecha_registro)
            VALUES ('$nombre', '$email', '$telefono', $edad, '$genero', '$ciudad', '$rol', '$estado', NOW())";

    if ($conexion->query($sql)) {
        echo json_encode(["mensaje" => "Registro agregado correctamente"]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => "Error al insertar: " . $conexion->error]);
    }
}

// =========================
//      MÉTODO PUT
// =========================
elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    $data = getRequestData();
    $id = intval($data['id']);

    $sql = "UPDATE casting SET
        nombre_completo = '{$data['nombre_completo']}',
        email = '{$data['email']}',
        telefono = '{$data['telefono']}',
        edad = {$data['edad']},
        genero = '{$data['genero']}',
        ciudad = '{$data['ciudad']}',
        rol = '{$data['rol']}',
        estado = '{$data['estado']}'
        WHERE id = $id";

    if ($conexion->query($sql)) {
        echo json_encode(["mensaje" => "Registro actualizado correctamente"]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => "Error al actualizar: " . $conexion->error]);
    }
}

// =========================
//      MÉTODO DELETE
// =========================
elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $data = getRequestData();
    $id = intval($data['id']);

    $sql = "DELETE FROM casting WHERE id = $id";
    if ($conexion->query($sql)) {
        echo json_encode(["mensaje" => "Registro eliminado correctamente"]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => "Error al eliminar: " . $conexion->error]);
    }
}

else {
    http_response_code(405);
    echo json_encode(["error" => "Método no permitido"]);
}
?>
