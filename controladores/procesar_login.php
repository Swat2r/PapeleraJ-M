<?php
session_start();
include '../modelos/conexiones.php'; // conexión MySQLi

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../vistas/login.php");
    exit;
}

$usuario = trim($_POST['usuario'] ?? '');
$contrasena = $_POST['contrasena'] ?? '';

if ($usuario === '' || $contrasena === '') {
    header("Location: ../vistas/login.php?error=1");
    exit;
}

$sql = "SELECT id, usuario, contrasena FROM usuarios WHERE usuario = ? LIMIT 1";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("s", $usuario);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 1) {
    $user = $resultado->fetch_assoc();
    $hash_guardado = $user['contrasena'];
    $autenticado = false;

    // 🔹 Verificar si la contraseña está en formato password_hash (nuevo sistema)
    if (password_verify($contrasena, $hash_guardado)) {
        $autenticado = true;
    } 
    // 🔹 Si no, verificar formato SHA2(256) (usuarios antiguos)
    elseif (hash('sha256', $contrasena) === $hash_guardado) {
        $autenticado = true;

        // ✅ Actualizar automáticamente a password_hash() para mayor seguridad
        $nuevo_hash = password_hash($contrasena, PASSWORD_DEFAULT);
        $update = $conexion->prepare("UPDATE usuarios SET contrasena = ? WHERE id = ?");
        $update->bind_param("si", $nuevo_hash, $user['id']);
        $update->execute();
        $update->close();
    }

    if ($autenticado) {
        $_SESSION['usuario'] = $usuario;
        header("Location: ../vistas/menu.php");
        exit;
    } else {
        header("Location: ../vistas/login.php?error=1");
        exit;
    }

} else {
    header("Location: ../vistas/login.php?error=1");
    exit;
}
?>
