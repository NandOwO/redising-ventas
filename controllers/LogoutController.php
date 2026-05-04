<?php
//inicia la sesión para poder manejar los mensajes flash
session_start();

// quita todos los datos de la sesión actual
session_unset();
session_destroy();

//enviar un mensaje flash
session_start();
if (isset($_GET['timeout']) && $_GET['timeout'] == '1') {
    $_SESSION['flash_error'] = 'Su sesión ha expirado por inactividad de 10 minutos.';
} else {
    $_SESSION['flash_success'] = 'Sesión cerrada con éxito.';
}

//dirige al login
header("Location: /views/login.php");
exit();
?>