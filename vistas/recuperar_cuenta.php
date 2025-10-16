<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Recuperar cuenta - Papelera J&M</title>

  <?php include "../vistas/referencia.php"; ?>

  <link rel="stylesheet" href="../css/login.css">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&display=swap" rel="stylesheet">

  <style>
    /* 🔹 Reutilizamos estilos del login */
    .recuperar-cuenta-container {
      background: #fff;
      padding: 28px;
      border-radius: 10px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.08);
      max-width: 400px;
      margin: 50px auto;
      text-align: center;
    }

    .recuperar-cuenta-container h2 {
      margin-bottom: 10px;
      font-size: 22px;
      color: #333;
    }

    .recuperar-cuenta-container p {
      color: #666;
      font-size: 14px;
      margin-bottom: 20px;
    }

    .recuperar-cuenta-container input[type="email"] {
      width: 100%;
      padding: 12px;
      border-radius: 8px;
      border: 1px solid #ddd;
      margin-bottom: 15px;
      font-size: 14px;
    }

    .recuperar-cuenta-container button {
      width: 100%;
      padding: 12px;
      background-color: #007bff;
      color: #fff;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-weight: bold;
      transition: background 0.3s;
    }

    .recuperar-cuenta-container button:hover {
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

    a.volver {
      display: inline-block;
      margin-top: 12px;
      text-decoration: none;
      color: #007bff;
      font-weight: 500;
    }

    a.volver:hover {
      text-decoration: underline;
    }
  </style>
</head>

<body>
  <div class="recuperar-cuenta-container">
    <h2>Recuperar cuenta</h2>
    <p>Introduce tu correo electrónico registrado.<br>Te enviaremos un enlace para restablecer tu contraseña.</p>

    <form method="POST" action="../controladores/procesar_recuperacion.php">
      <input type="email" name="correo" placeholder="Correo electrónico" required>
      <button type="submit">Enviar enlace de recuperación</button>
    </form>

    <!-- 🔹 Mostrar mensajes de estado -->
    <?php
      if (isset($_GET['error'])) {
        echo '<p class="mensaje error">⚠️ ' . htmlspecialchars($_GET['error']) . '</p>';
      } elseif (isset($_GET['info'])) {
        echo '<p class="mensaje info">' . htmlspecialchars($_GET['info']) . '</p>';
      }
    ?>

    <a href="login.php" class="volver">⬅ Volver al inicio de sesión</a>
  </div>
</body>
</html>