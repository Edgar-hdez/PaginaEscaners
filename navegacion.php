<?php
session_start();
?>

<div class="navbar">
    <div class="nav-links">
        <a href="inicio.php">Inicio</a>
        <a href="categorias.php">Categorías</a>
        <a href="marcas.php">Marcas</a>
        <a href="registros.php">Agregar un nuevo scanner</a>
        <a href="logout.php" class="logout">Cerrar sesión</a>
    </div>
    
</div>

<style>
.navbar {
  background-color: #004080;
  color: white;
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 10px 25px;
  font-family: Arial, sans-serif;
}

.nav-links a {
  color: white;
  text-decoration: none;
  margin-right: 20px;
  font-weight: bold;
  transition: background-color 0.3s ease;
  padding: 8px 15px;
  border-radius: 5px;
}

.nav-links a:hover {
  background-color: #0066cc;
}

.saludo {
  font-weight: bold;
}

.logout {
  color: #ff6666;
  text-decoration: none;
  margin-left: 8px;
  font-weight: normal;
}

.logout:hover {
  text-decoration: underline;
}
</style>
