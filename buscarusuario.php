<?php
session_start();
include("conexion.php");


$email = $_POST['usuemail'];
$contrasena = $_POST['usupassword'];

$sql = "SELECT * FROM usuarios WHERE usuemail='$email' AND usupassword='$contrasena'";
$resultado = $conexion->query($sql);

if ($resultado->num_rows > 0) {
    $_SESSION['usunombre'] = $usuario;
    $_SESSION['usuemail'] = $email;
    header("Location: inicio.php"); // Redirige al catálogo
    
    
} 
else {
    echo "Correo o contraseña incorrectos.";
}
?>