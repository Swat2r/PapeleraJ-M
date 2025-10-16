<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PAPELERA J&M</title>

  <?php include "../vistas/referencia.php"; ?>

  <link rel="stylesheet" href="../css/login.css">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&display=swap" rel="stylesheet">
  <script src="../js/login.js"></script>

  <style>
    /* 🔹 Estilos adicionales para la cajita de recuperar cuenta */
    .recuperar-cuenta {
      margin-top: 20px;
      text-align: center;
      background-color: #f7f7f7;
      padding: 15px;
      border-radius: 10px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .recuperar-cuenta p {
      margin: 0;
      font-weight: 500;
      color: #555;
    }

    .btn-recuperar {
      display: inline-block;
      margin-top: 8px;
      padding: 8px 14px;
      background-color: #007bff;
      color: white;
      border-radius: 6px;
      text-decoration: none;
      font-weight: 600;
      transition: background 0.3s;
    }

    .btn-recuperar:hover {
      background-color: #0056b3;
    }

    .mensaje {
      margin-top: 10px;
      text-align: center;
      font-weight: 500;
    }

    .mensaje.error {
      color: red;
    }

    .mensaje.info {
      color: green;
    }
  </style>
</head>

<body>
  <div class="container">
    <div class="logo-titulo">
      <h1 class="empresa-titulo">Papelera J&M srl.</h1>
    </div>
    
    <div class="login-container">
      <h2>INICIAR SESIÓN</h2>
      <form method="POST" action="../controladores/procesar_login.php">
        <input type="text" name="usuario" placeholder="Usuario" required>
        <input type="password" name="contrasena" placeholder="Contraseña" required>
        <button type="submit">Ingresar</button>
      </form>

      <!-- 🔹 Mensajes dinámicos -->
      <?php
        if (isset($_GET['error'])) {
          echo '<p class="mensaje error">⚠️ Credenciales inválidas</p>';
        } elseif (isset($_GET['info'])) {
          echo '<p class="mensaje info">' . htmlspecialchars($_GET['info']) . '</p>';
        }
      ?>

      <!-- 🔹 Cajita para recuperar cuenta -->
      <div class="recuperar-cuenta">
        <p>¿Olvidaste tu contraseña?</p>
        <a href="../vistas/recuperar_cuenta.php" class="btn-recuperar">Recuperar cuenta</a>
      </div>
    </div>
  </div>
</body>
</html>
