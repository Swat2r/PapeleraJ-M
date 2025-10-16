<?php
// controladores/procesar_recuperacion.php

require_once __DIR__ . '/../modelos/conexiones.php';
require_once __DIR__ . '/../modelos/config.php';

// Importar PHPMailer si está disponible
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Intentar usar PHPMailer si está disponible
$usePHPMailer = false;
if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require_once __DIR__ . '/../vendor/autoload.php';
    $usePHPMailer = true;
}

// Verificar que la solicitud sea POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../vistas/login.php');
    exit;
}


// Validar correo
$correo = filter_var(trim($_POST['correo'] ?? ''), FILTER_VALIDATE_EMAIL);
if (!$correo) {
    header('Location: ../vistas/recuperar_cuenta.php?info=' . urlencode('Introduce un correo válido.'));
    exit;
}

try {
    // Buscar usuario por correo
    $sql = "SELECT id, usuario FROM usuarios WHERE correo = ? LIMIT 1";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $resultado = $stmt->get_result();
    $user = $resultado->fetch_assoc();

    // Mensaje genérico si no existe usuario
    if (!$user) {
        header('Location: ../vistas/login.php?info=' . urlencode('Si el correo existe, recibirás un email con instrucciones.'));
        exit;
    }

    // Generar token seguro
    $token = bin2hex(random_bytes(32));
    $expiracion = date('Y-m-d H:i:s', strtotime('+1 hour'));

    // Guardar token
    $sqlInsert = "INSERT INTO password_resets (usuario_id, token, expiracion) VALUES (?, ?, ?)";
    $stmtInsert = $conexion->prepare($sqlInsert);
    $stmtInsert->bind_param("iss", $user['id'], $token, $expiracion);
    $stmtInsert->execute();

    // Crear enlace de restablecimiento
    $resetUrl = BASE_URL . '/vistas/reset_password.php?token=' . $token;

    // Enviar correo con PHPMailer si está disponible
    if ($usePHPMailer) {
        try {
            $mail = new PHPMailer(true);
            $mail->isSMTP();
            $mail->Host = MAIL_HOST;
            $mail->SMTPAuth = MAIL_SMTP_AUTH;
            $mail->Username = MAIL_USERNAME;
            $mail->Password = MAIL_PASSWORD;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = MAIL_PORT;

            $mail->setFrom(MAIL_FROM_EMAIL, MAIL_FROM_NAME);
            $mail->addAddress($correo, $user['usuario']);
            $mail->isHTML(true);
            $mail->Subject = 'Recuperacion de contrasena - Papelera J&M';
            $mail->Body = "
                <h3>Hola {$user['usuario']}</h3>
                <p>Hemos recibido una solicitud para restablecer tu contraseña. Haz clic en el siguiente enlace (válido 10 minutos):</p>
                <p><a href='{$resetUrl}' target='_blank'>Restablecer contraseña</a></p>
                <p>Si no solicitaste esto, ignora este correo.</p>
            ";
            $mail->send();

            header('Location: ../vistas/login.php?info=' . urlencode('Se envió un correo con instrucciones para restablecer tu contraseña.'));
            exit;

        } catch (Exception $e) {
            // Si falla el envío, mostrar el enlace (útil en local)
            header('Location: ../vistas/login.ph
               p?info=' . urlencode('No se pudo enviar el correo. Enlace de recuperación: ' . $resetUrl));
            exit;
        }
    } else {
        // Fallback: entorno local (sin PHPMailer)
        header('Location: ../vistas/login.php?info=' . urlencode('Enlace de recuperación (modo local): ' . $resetUrl));
        exit;
    }

} catch (Exception $e) {
    header('Location: ../vistas/login.php?info=' . urlencode('Ocurrió un error. Intenta más tarde.'));
    exit;
}