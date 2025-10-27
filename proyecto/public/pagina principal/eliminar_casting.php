<?php
include("../conexion.php");
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];

    $query = "DELETE FROM casting WHERE id = '$id'";

    if ($conexion->query($query)) {
        echo json_encode(["success" => true, "message" => "Casting eliminado correctamente"]);
    } else {
        echo json_encode(["success" => false, "error" => $conexion->error]);
    }
}
?>
