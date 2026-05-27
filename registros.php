<?php
// Conexión a la base de datos
include("conexion.php");

// Consulta para llenar marcas y categorías
$marcas = $conexion->query("SELECT idmarcas, nommarcas FROM marcas");
$categorias = $conexion->query("SELECT idcategorias, nomcategorias FROM categorias");
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Escáner</title>
    <style>
        body {
            font-family: Arial;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: #f1f1f1;
        }
        form {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            width: 400px;
        }
        label {
            display: block;
            margin-top: 10px;
        }
        input, select {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
        }
        button {
            margin-top: 15px;
            width: 100%;
            padding: 10px;
            background: #007BFF;
            border: none;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>

<form action="buscarregistros.php" method="POST" enctype="multipart/form-data">
    <h2>Registrar Escáner</h2>

    <label for="nombre">Nombre del escáner:</label>
    <input type="text" name="nomescanner" required>

    <label for="descripcion">Descripción:</label>
    <textarea name="descescanner" rows="6" required></textarea>

    <label for="precio">Precio:</label>
    <div style="display: flex; align-items: center;">
    <span>$</span>
    <input type="number" name="precioescanner" step="0.01" required style="flex: 1; margin-left: 5px;">
    </div>


    <label for="marca">Marca:</label>
    <select name="idmarcas" required>
        <option value="">Seleccione una marca</option>
        <?php while($row = $marcas->fetch_assoc()): ?>
            <option value="<?= $row['idmarcas'] ?>"><?= $row['nommarcas'] ?></option>
        <?php endwhile; ?>
    </select>

    <label for="categorias">Categoría:</label>
    <select name="idcategorias" required>
        <option value="">Seleccione una categoría</option>
        <?php while($row = $categorias->fetch_assoc()): ?>
            <option value="<?= $row['idcategorias'] ?>"><?= $row['nomcategorias'] ?></option>
        <?php endwhile; ?>
    </select>

    <label for="imagen">Cargar imagen:</label>
    <input type="file" name="imagen" required>

    <button type="submit">Registrar Escáner</button>
</form>

</body>
</html>
