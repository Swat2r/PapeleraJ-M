<?php
// vistas/reset_password.php
require_once __DIR__ . '/../modelos/conexiones.php';
require_once __DIR__ . '/../modelos/config.php';

$token = $_GET['token'] ?? '';
$mensaje = '';

if (!$token) {
    $mensaje = "Token inválido.";
} else {
    $stmt = $pdo->prepare("SELECT pr.id, pr.usuario_id, pr.expiracion, pr.usado, u.usuario, u.correo
                           FROM password_resets pr
                           JOIN usuarios u ON u.id = pr.usuario_id
                           WHERE pr.token = :token LIMIT 1");
    $stmt->execute([':token' => $token]);
    $row = $stmt->fetch();

    if (!$row) {
        $mensaje = "Token inválido o inexistente.";
    } elseif ($row['usado']) {
        $mensaje = "Este enlace ya fue usado.";
    } elseif (new DateTime() > new DateTime($row['expiracion'])) {
        $mensaje = "El enlace ha expirado.";
    } else {
        // mostrar formulario
        ?>
        <!DOCTYPE html>
        <html lang="es">
        <head>
          <meta charset="UTF-8">
          <meta name="viewport" content="width=device-width, initial-scale=1.0">
          <title>Restablecer contraseña - Papelera J&M</title>
          <link rel="stylesheet" href="<?php echo '../css/login.css'; ?>">
        </head>
        <body>
          <div class="container">
            <div class="login-container">
              <h2>Restablecer contraseña</h2>
              <form method="POST" action="<?php echo '../controladores/procesar_reset.php'; ?>">
                <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
                <input type="password" name="contrasena1" placeholder="Nueva contraseña" required>
                <input type="password" name="contrasena2" placeholder="Repetir nueva contraseña" required>
                <button type="submit">Actualizar contraseña</button>
              </form>
            </div>
          </div>
        </body>
        </html>
        <?php
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Restablecer contraseña - Papelera J&M</title>
  <link rel="stylesheet" href="<?php echo '../css/login.css'; ?>">
</head>
<body>
  <div class="container">
    <div class="login-container">
      <h2>Restablecer contraseña</h2>
      <p><?php echo htmlspecialchars($mensaje); ?></p>
      <p><a href="login.php">Volver al inicio</a></p>
    </div>
  </div>
</body>
</html>
