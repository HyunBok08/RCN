<?php
include("../conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sexo = $_POST['sexo'];
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $tipo_documento = $_POST['tipo_documento'];
    $numero_documento = $_POST['numero_documento'];
    $correo = $_POST['correo'];
    $contraseña = $_POST['contraseña'];
    $confirmar = $_POST['confirmar'];
    $tipo_cuenta = $_POST['tipo_cuenta'];

    if ($contraseña !== $confirmar) {
        echo "<script>alert('Las contraseñas no coinciden'); window.history.back();</script>";
        exit;
    }

    $contraseña_hash = password_hash($contraseña, PASSWORD_DEFAULT);

    if ($tipo_cuenta == "usuario") {
        $sql = "INSERT INTO usuarios (sexo, nombre, apellido, tipo_documento, numero_documento, correo, contraseña) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
    } else {
        $sql = "INSERT INTO empleados (sexo, nombre, apellido, tipo_documento, numero_documento, correo, contraseña) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
    }

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("sssssss", $sexo, $nombre, $apellido, $tipo_documento, $numero_documento, $correo, $contraseña_hash);

    if ($stmt->execute()) {
        echo "<script>alert('Registro exitoso ✅'); window.location.href='RCN_Servicio_al_Cliente.html';</script>";
    } else {
        echo "<script>alert('Error al registrar 😢'); window.history.back();</script>";
    }

    $stmt->close();
    $conexion->close();
}
?>

