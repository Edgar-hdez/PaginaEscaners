<?php
include("conexion.php");

// Verificamos si se recibió el ID
if (!isset($_GET['id'])) {
    echo "ID de escáner no proporcionado.";
    exit;
}

$id = intval($_GET['id']);

// Obtener datos del escáner
$query = "SELECT * FROM escanners WHERE escannerid = ?";
$stmt = $conexion->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$scanner = $result->fetch_assoc();

if (!$scanner) {
    echo "Escáner no encontrado.";
    exit;
}
?>

<title>Editar Escáner</title>
    <style>
        body {
            background: #f0f4f8;
            font-family: Arial, sans-serif;
            padding: 40px;
        }

        h2 {
            color: #023e8a;
            text-align: center;
            margin-bottom: 30px;
        }

        form {
            background: white;
            max-width: 500px;
            margin: auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
            color: #333;
        }

        input[type="text"],
        input[type="number"],
        input[type="file"],
        textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
        }

        textarea {
            resize: vertical;
            min-height: 80px;
        }

        input[type="submit"] {
            background-color: #0096c7;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
        }

        input[type="submit"]:hover {
            background-color: #0077b6;
        }
    </style>
</head>
<body>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Escáner</title>
</head>
<body>
    <h2>Editar Escáner</h2>
    <form action="actualizarscanner.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="escannerid" value="<?php echo $scanner['escannerid']; ?>">

        <label>Nombre:</label>
        <input type="text" name="nomescanner" value="<?php echo $scanner['nomescanner']; ?>" required><br><br>

        <label>Descripción:</label>
        <textarea name="descescanner" required><?php echo $scanner['descescanner']; ?></textarea><br><br>

        <label>Precio:</label>
        <input type="number" step="0.01" name="precioescanner" value="<?php echo $scanner['precioescanner']; ?>" required><br><br>

        <label>Imagen nueva (opcional):</label>
        <input type="file" name="imagescanner"><br><br>

        <input type="submit" value="Actualizar">
    </form>
</body>
</html>
