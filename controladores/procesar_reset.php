<?php
// controladores/procesar_reset.php
require_once __DIR__ . '/../modelos/conexiones.php';
require_once __DIR__ . '/../modelos/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/vistas/login.php');
    exit;
}

$token = $_POST['token'] ?? '';
$pass1 = $_POST['contrasena1'] ?? '';
$pass2 = $_POST['contrasena2'] ?? '';

if (!$token || !$pass1 || !$pass2) {
    header('Location: ' . BASE_URL . '/vistas/login.php?info=' . urlencode('Datos incompletos.'));
    exit;
}
if ($pass1 !== $pass2) {
    header('Location: ' . BASE_URL . '/vistas/reset_password.php?token=' . urlencode($token) . '&info=' . urlencode('Las contraseñas no coinciden.'));
    exit;
}
if (strlen($pass1) < 6) {
    header('Location: ' . BASE_URL . '/vistas/reset_password.php?token=' . urlencode($token) . '&info=' . urlencode('La contraseña debe tener al menos 6 caracteres.'));
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT id, usuario_id, expiracion, usado FROM password_resets WHERE token = :token LIMIT 1");
    $stmt->execute([':token' => $token]);
    $row = $stmt->fetch();

    if (!$row) {
        header('Location: ' . BASE_URL . '/vistas/login.php?info=' . urlencode('Token inválido.'));
        exit;
    }
    if ($row['usado']) {
        header('Location: ' . BASE_URL . '/vistas/login.php?info=' . urlencode('El enlace ya fue usado.'));
        exit;
    }
    if (new DateTime() > new DateTime($row['expiracion'])) {
        header('Location: ' . BASE_URL . '/vistas/login.php?info=' . urlencode('El enlace expiró.'));
        exit;
    }

    // Actualizar contraseña del usuario
    $hash = password_hash($pass1, PASSWORD_DEFAULT);
    $updateUser = $pdo->prepare("UPDATE usuarios SET contrasena = :pass WHERE id = :uid");
    $updateUser->execute([':pass' => $hash, ':uid' => $row['usuario_id']]);

    // Marcar token usado
    $mark = $pdo->prepare("UPDATE password_resets SET usado = 1 WHERE id = :id");
    $mark->execute([':id' => $row['id']]);

    header('Location: ' . BASE_URL . '/vistas/login.php?info=' . urlencode('Contraseña actualizada correctamente. Ya puedes iniciar sesión.'));
    exit;

} catch (Exception $e) {
    header('Location: ' . BASE_URL . '/vistas/login.php?info=' . urlencode('Ocurrió un error. Intenta más tarde.'));
    exit;
}
