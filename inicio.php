<?php
session_start();
include("conexion.php");

// Validar si el usuario está logueado
if (!isset($_SESSION['usuemail'])) {
    header("Location: login.php");
    exit;
}

// Obtener nombre del usuario para el saludo
$email = $_SESSION['usuemail'];
$query_usuario = "SELECT usunombre FROM usuarios WHERE usuemail = ?";
$stmt_usuario = $conexion->prepare($query_usuario);
$stmt_usuario->bind_param("s", $email);
$stmt_usuario->execute();
$result_usuario = $stmt_usuario->get_result();
$nombre_usuario = ($result_usuario->num_rows > 0) ? $result_usuario->fetch_assoc()['usunombre'] : $email;
$stmt_usuario->close();

// Parámetros de búsqueda y paginación
$busqueda = isset($_GET['busqueda']) ? trim($_GET['busqueda']) : '';
$pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$por_pagina = 4;
$inicio = ($pagina > 1) ? ($pagina * $por_pagina - $por_pagina) : 0;

// Contar total de resultados que coinciden con la búsqueda
$query_total = "SELECT COUNT(*) AS total FROM escanners 
    INNER JOIN marcas ON escanners.marcas_idmarcas = marcas.idmarcas 
    INNER JOIN categorias ON escanners.categorias_idcategorias = categorias.idcategorias
    WHERE nomescanner LIKE ? OR descescanner LIKE ? OR nommarcas LIKE ? OR nomcategorias LIKE ?";
$stmt_total = $conexion->prepare($query_total);
$param = "%$busqueda%";
$stmt_total->bind_param("ssss", $param, $param, $param, $param);
$stmt_total->execute();
$result_total = $stmt_total->get_result();
$total_resultados = $result_total->fetch_assoc()['total'];
$total_paginas = ceil($total_resultados / $por_pagina);
$stmt_total->close();

// Obtener los resultados paginados según búsqueda
$query_scanners = "SELECT escanners.*, marcas.nommarcas AS marca, categorias.nomcategorias AS categoria 
    FROM escanners 
    INNER JOIN marcas ON escanners.marcas_idmarcas = marcas.idmarcas 
    INNER JOIN categorias ON escanners.categorias_idcategorias = categorias.idcategorias
    WHERE nomescanner LIKE ? OR descescanner LIKE ? OR nommarcas LIKE ? OR nomcategorias LIKE ?
    LIMIT ?, ?";
$stmt = $conexion->prepare($query_scanners);
$stmt->bind_param("ssssii", $param, $param, $param, $param, $inicio, $por_pagina);
$stmt->execute();
$result_scanners = $stmt->get_result();
?>

<?php include("navegacion.php"); ?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Inicio - Catálogo de Escáneres</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: #f4f4f4;
    }
    header {
      background-color: #0096c7;
      color: white;
      padding: 15px 25px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    header h1 {
      font-size: 24px;
      margin: 0;
    }
    a.logout {
      color: white;
      font-weight: bold;
      text-decoration: none;
      background-color: #023e8a;
      padding: 10px 15px;
      border-radius: 8px;
      transition: background-color 0.3s ease;
    }
    a.logout:hover {
      background-color: #001d3d;
    }
    main {
      padding: 30px;
    }
    .welcome {
      font-size: 20px;
      margin-bottom: 20px;
    }
    .scanners {
      background-color: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    .scanner-card {
      border: 1px solid #ddd;
      padding: 15px;
      margin-bottom: 15px;
      border-radius: 8px;
      display: flex;
      align-items: center;
    }
    .scanner-card img {
      width: 120px;
      height: auto;
      margin-right: 20px;
      border-radius: 5px;
      object-fit: cover;
    }
    .scanner-info {
      flex: 1;
    }
    .scanner-info h3 {
      margin: 0;
      color: #023e8a;
    }
    .scanner-info p {
      margin: 5px 0;
    }
    form.search-form input[type="text"] {
      padding: 8px;
      width: 250px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    form.search-form button {
      padding: 8px 12px;
      background-color: #0096c7;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }
    form.search-form button:hover {
      background-color: #0073a1;
    }
    .pagination a {
      margin: 0 5px;
      padding: 8px 12px;
      background-color: #eee;
      color: #000;
      text-decoration: none;
      border-radius: 5px;
    }
    .pagination a.active {
      background-color: #0096c7;
      color: white;
    }
  </style>
</head>
<body>

<header>
  <h1>EscánerNet</h1>
</header>

<main>
  <div class="welcome">
    ¡Hola, <strong><?php echo htmlspecialchars($nombre_usuario); ?></strong>! Bienvenido al catálogo.
  </div>

  <form method="GET" class="search-form" style="margin-bottom: 20px;">
    <input type="text" name="busqueda" placeholder="Buscar..." value="<?php echo htmlspecialchars($busqueda); ?>">
    <button type="submit">Buscar</button>
  </form>

  <div class="scanners">
    <?php if ($result_scanners && $result_scanners->num_rows > 0): ?>
      <?php while($scanner = $result_scanners->fetch_assoc()): ?>
        <div class="scanner-card">
          <img src="uploads/<?php echo htmlspecialchars(basename($scanner['imagescanner'])); ?>" alt="Imagen del escáner">
          <div class="scanner-info">
            <h3><?php echo htmlspecialchars($scanner['nomescanner']); ?></h3>
            <p><strong>Descripción:</strong> <?php echo htmlspecialchars($scanner['descescanner']); ?></p>
            <p><strong>Precio:</strong> $<?php echo number_format($scanner['precioescanner'], 2); ?></p>
            <p><strong>Marca:</strong> <?php echo htmlspecialchars($scanner['marca']); ?></p>
            <p><strong>Categoría:</strong> <?php echo htmlspecialchars($scanner['categoria']); ?></p>
            <p><a href="editarscanner.php?id=<?php echo $scanner['escannerid']; ?>" style="background-color:rgb(4, 152, 211); color: white; padding: 8px 12px; border-radius: 5px; text-decoration: none; margin-right: 10px; display: inline-block;">Editar</a>
            <button class="btn-eliminar" data-id="<?php echo $scanner['escannerid']; ?>" style="color: white; background-color: #d90429; padding: 10px 15px; border-radius: 8px; border: none; cursor: pointer; margin-top: 10px;">Eliminar</button>


          </div>
        </div>
      <?php endwhile; ?>

      <div class="pagination" style="text-align: center; margin-top: 20px;">
        <?php for ($i = 1; $i <= $total_paginas; $i++): ?>
          <a 
            href="?busqueda=<?php echo urlencode($busqueda); ?>&pagina=<?php echo $i; ?>" 
            class="<?php echo ($i == $pagina) ? 'active' : ''; ?>">
            <?php echo $i; ?>
          </a>
        <?php endfor; ?>
      </div>
    <?php else: ?>
      <p>No hay escáneres registrados que coincidan con la búsqueda.</p>
    <?php endif; ?>
  </div>
</main>
<script>
document.addEventListener('DOMContentLoaded', function () {
  const botonesEliminar = document.querySelectorAll('.btn-eliminar');

  botonesEliminar.forEach(boton => {
    boton.addEventListener('click', function () {
      const id = this.getAttribute('data-id');
      if (confirm('¿Estás seguro de que quieres eliminar este escáner?')) {
        fetch('eliminarscanner_ajax.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
          },
          body: 'id=' + encodeURIComponent(id)
        })
        .then(response => response.text())
        .then(data => {
          if (data.trim() === 'OK') {
            alert('Escáner eliminado correctamente.');
            location.reload(); // Recarga para actualizar la lista
          } else {
            alert('Error al eliminar: ' + data);
          }
        })
        .catch(error => {
          alert('Error en la petición: ' + error);
        });
      }
    });
  });
});
</script>


</body>
</html>

<?php
$stmt->close();
$conexion->close();
?>



