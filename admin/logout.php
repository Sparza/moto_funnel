<?php
// Iniciar la sesión
session_start();

// Verificar si la variable de sesión 'login' está configurada
if (isset($_SESSION['login'])) {
    // Eliminar la variable de sesión 'login'
    unset($_SESSION['login']);
}

// Destruir la sesión si es necesario
// session_destroy();

// Redirigir a login.php
header("Location: login.php");
exit();
