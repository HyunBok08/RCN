<?php
session_start();
session_unset();
session_destroy();

// Mostrar alerta antes de redirigir
echo "<script>
    alert('Has cerrado sesión correctamente.');
    window.location.href = 'index.html';
</script>";
exit;
?>
