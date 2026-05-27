<?php
include("conexion.php");

// Verificamos si se recibió el ID
if (!isset($_GET['id'])) {
    echo "ID no proporcionado.";
    exit;
}

$id = intval($_GET['id']);

// Obtener el nombre del archivo de imagen para eliminarla después
$query_img = "SELECT imagescanner FROM escanners WHERE escannerid = ?";
$stmt_img = $conexion->prepare($query_img);
$stmt_img->bind_param("i", $id);
$stmt_img->execute();
$result_img = $stmt_img->get_result();
$img = $result_img->fetch_assoc();
$stmt_img->close();

if (!$img) {
    echo "Escáner no encontrado.";
    exit;
}

// Eliminar escáner de la base de datos
$query = "DELETE FROM escanners WHERE escannerid = ?";
$stmt = $conexion->prepare($query);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    // Eliminar imagen del servidor si existe
    if (!empty($img['imagescanner']) && file_exists("uploads/" . $img['imagescanner'])) {
        unlink("uploads/" . $img['imagescanner']);
    }

    header("Location: inicio.php?mensaje=eliminado");
    exit;
} else {
    echo "Error al eliminar.";
}
$stmt->close();
$conexion->close();
?>
