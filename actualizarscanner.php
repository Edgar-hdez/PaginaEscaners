<?php
include("conexion.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['escannerid']);
    $nombre = $_POST['nomescanner'];
    $descripcion = $_POST['descescanner'];
    $precio = floatval($_POST['precioescanner']);

    // Verificar si se subió nueva imagen
    if ($_FILES['imagescanner']['name']) {
        $imagen = $_FILES['imagescanner']['name'];
        $ruta_temp = $_FILES['imagescanner']['tmp_name'];
        $ruta_final = "uploads/" . basename($imagen);
        move_uploaded_file($ruta_temp, $ruta_final);

        $query = "UPDATE escanners SET nomescanner = ?, descescanner = ?, precioescanner = ?, imagescanner = ? WHERE escannerid = ?";
        $stmt = $conexion->prepare($query);
        $stmt->bind_param("ssdsi", $nombre, $descripcion, $precio, $imagen, $id);
    } else {
        $query = "UPDATE escanners SET nomescanner = ?, descescanner = ?, precioescanner = ? WHERE escannerid = ?";
        $stmt = $conexion->prepare($query);
        $stmt->bind_param("ssdi", $nombre, $descripcion, $precio, $id);
    }

    if ($stmt->execute()) {
        header("Location: inicio.php");
    } else {
        echo "Error al actualizar.";
    }

    $stmt->close();
    $conexion->close();
}
?>
