<?php
include("conexion.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = intval($_POST['id']);

    // Eliminar escáner
    $stmt = $conexion->prepare("DELETE FROM escanners WHERE escannerid = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "OK";
    } else {
        echo "Error al eliminar";
    }

    $stmt->close();
    $conexion->close();
} else {
    echo "Solicitud no válida";
}
?>
