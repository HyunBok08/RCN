<?php
session_start();
include("../conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = $_POST['correo'];
    $contraseña = $_POST['contraseña'];
    $tipo_cuenta = $_POST['tipo_cuenta'];

    // Validar tipo de cuenta
    if ($tipo_cuenta == "usuario") {
        $tabla = "usuarios";
        $rol = "usuario";
    } elseif ($tipo_cuenta == "empleado") {
        $tabla = "empleados";
        $rol = "empleado";
    } else {
        echo "<script>alert('Tipo de cuenta no válido'); window.history.back();</script>";
        exit;
    }

    // Buscar usuario o empleado
    $sql = "SELECT * FROM $tabla WHERE correo = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $usuario = $resultado->fetch_assoc();

        // Verificar contraseña
        if (password_verify($contraseña, $usuario['contraseña'])) {

            // Guardar sesión
            $_SESSION['id_usuario'] = $usuario['id']; // Usamos el mismo nombre para ambos
            $_SESSION['rol'] = $rol;
            $_SESSION['correo'] = $usuario['correo'];
            $_SESSION['nombre'] = $usuario['nombre'];

            // Redirecciones según tipo de cuenta
            if ($rol == "usuario") {
                echo "<script>
                    alert('Bienvenido/a, " . $usuario['nombre'] . "');
                    window.location.href='INDEX2.html';
                </script>";
            } else {
                echo "<script>
                    alert('Bienvenido/a empleado/a, " . $usuario['nombre'] . "');
                    window.location.href='index_empleados.html';
                </script>";
            }

        } else {
            echo "<script>alert('Contraseña incorrecta'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('No se encontró ninguna cuenta con ese correo'); window.history.back();</script>";
    }

    $stmt->close();
    $conexion->close();
}
?>

