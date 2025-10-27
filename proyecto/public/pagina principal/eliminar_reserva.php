<?php
include("../conexion.php");

if (isset($_POST['id'])) {
    $id = intval($_POST['id']);
    $query = "DELETE FROM reservas WHERE id = $id";
    if ($conexion->query($query)) {
        echo "Reserva eliminada correctamente";
    } else {
        echo "Error al eliminar la reserva: " . $conexion->error;
    }
    $conexion->close();
}
?>

