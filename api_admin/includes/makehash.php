<?php
$clave_plana = "jbbk4";
// Hashear la contraseña
$clave_encriptada = password_hash($clave_plana, PASSWORD_DEFAULT);

echo "clave ".$clave_encriptada; // Guarda esto en tu base de datos
