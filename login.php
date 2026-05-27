<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Login - Catálogo de Scanners</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
    }

    body, html {
      height: 100%;
      background: #f8f9fa; /* gris muy claro */
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .login-container {
      background: white;
      padding: 40px 50px;
      border-radius: 15px;
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
      width: 360px;
      text-align: center;
      border-top: 6px solid #007bff; /* azul eléctrico */
    }

    h2 {
      margin-bottom: 25px;
      color: #212529;
      font-weight: 700;
      font-size: 28px;
      letter-spacing: 1px;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    form {
      display: flex;
      flex-direction: column;
      align-items: stretch;
    }

    label {
      text-align: left;
      margin-bottom: 7px;
      font-weight: 600;
      font-size: 15px;
      color: #495057;
    }

    input[type="text"],
    input[type="password"] {
      padding: 14px;
      margin-bottom: 20px;
      border: 1.8px solid #ced4da;
      border-radius: 8px;
      font-size: 16px;
      transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    input[type="text"]:focus,
    input[type="password"]:focus {
      border-color: #007bff;
      box-shadow: 0 0 8px rgba(0, 123, 255, 0.4);
      outline: none;
      background-color: #e9f5ff;
    }

    input[type="submit"] {
      background-color: #007bff;
      color: white;
      padding: 14px;
      font-size: 18px;
      font-weight: 700;
      border: none;
      border-radius: 10px;
      cursor: pointer;
      letter-spacing: 1px;
      transition: background-color 0.3s ease;
    }

    input[type="submit"]:hover {
      background-color: #0056b3;
    }

  </style>
</head>
<body>
  <div class="login-container">
    <h2>Iniciar sesión</h2>

    <form method="POST" action="buscarusuario.php">
      <label for="usuario">Correo Electronico:</label>
      <input type="text" id="usuid" name="usuemail" required autocomplete="off" />

      <label for="contrasena">Contraseña:</label>
      <input type="password" id="contrasena" name="usupassword" required autocomplete="off" />

      <input type="submit" value="Entrar" />
    </form>
  </div>
</body>
</html>
