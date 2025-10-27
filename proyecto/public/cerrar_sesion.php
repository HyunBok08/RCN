<?php
session_start();
session_unset();  // Limpia todas las variables de sesión
session_destroy(); // Destruye la sesión actual

// Redirige al inicio (puedes cambiarlo a tu archivo principal)
header("Location: index.html");
exit();
?>

