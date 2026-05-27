<?php
$conexion = new mysqli("localhost", "USUARIO", "CONTRASEÑA", "escanners_db");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>