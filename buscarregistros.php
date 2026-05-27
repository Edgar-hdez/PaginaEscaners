<?php
include("conexion.php");

// Obtener datos del formulario con los mismos names que en tu formulario
$nombre = $_POST['nomescanner']; // o nomescanner, pon el que usas en tu form
$descripcion = $_POST['descescanner']; // igual, el que uses
$precio = $_POST['precioescanner'];
$idcategoria = $_POST['idcategorias']; // nombre exacto del select categorías
$idmarca = $_POST['idmarcas']; // nombre exacto del select marcas

// Validar que se haya subido la imagen correctamente
if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
    $nombreArchivo = $_FILES['imagen']['name'];
    $rutaTemporal = $_FILES['imagen']['tmp_name'];
    $carpetaDestino = "uploads/";

    if (!is_dir($carpetaDestino)) {
        mkdir($carpetaDestino, 0755, true);
    }

    $nuevoNombreArchivo = uniqid() . "_" . basename($nombreArchivo);
    $rutaFinal = $carpetaDestino . $nuevoNombreArchivo;

    if (move_uploaded_file($rutaTemporal, $rutaFinal)) {
        $sql = "INSERT INTO escanners (nomescanner, descescanner, precioescanner, imagescanner, categorias_idcategorias, marcas_idmarcas) VALUES (?, ?, ?, ?, ?, ?)";
        
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("ssdsii", $nombre, $descripcion, $precio, $rutaFinal, $idcategoria, $idmarca);
        
        if ($stmt->execute()) {
            echo "Escáner registrado correctamente. <a href='inicio.php'>Volver al catálogo</a>";
        } else {
            echo "Error al registrar el escáner: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Error al mover la imagen.";
    }
} else {
    echo "La imagen es obligatoria y debe subirse correctamente.";
}

$conexion->close();
?>
