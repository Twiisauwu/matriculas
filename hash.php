<?php
// Coloca tu contraseña real dentro de las comillas
$hash = password_hash("1234", PASSWORD_DEFAULT);
echo $hash;
?>
