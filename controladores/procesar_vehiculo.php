<?php
include '../modelos/conexiones.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Recibir y limpiar datos
    $placa = trim($_POST['placa']);
    $marca = trim($_POST['marca']);
    $modelo = trim($_POST['modelo']);
    $id_conductor = intval($_POST['id_conductor']); // ID del conductor desde el select
    $capacidad = intval($_POST['capacidad']);
    $estado = trim($_POST['estado']);

    // Validación básica
    if (empty($placa) || empty($marca) || empty($modelo) || $id_conductor <= 0 || $capacidad <= 0 || empty($estado)) {
        echo "<script>
            alert('❌ Error: Todos los campos son obligatorios.');
            window.location.href = '../vistas/registro_vehiculo.php';
        </script>";
        exit();
    }

    // Verificar si la placa ya existe
    $verificar = $conexion->prepare("SELECT id FROM vehiculos WHERE placa = ?");
    $verificar->bind_param("s", $placa);
    $verificar->execute();
    $verificar->store_result();

    if ($verificar->num_rows > 0) {
        $verificar->close();
        echo "<script>
            alert('❌ Error: La placa ya está registrada.');
            window.location.href = '../vistas/registro_vehiculo.php';
        </script>";
        exit();
    }
    $verificar->close();

    // Obtener el nombre completo del conductor según su id
    $stmtCon = $conexion->prepare("SELECT nombre, apellido FROM conductores WHERE id_conductor = ? LIMIT 1");
    $stmtCon->bind_param("i", $id_conductor);
    $stmtCon->execute();
    $resCon = $stmtCon->get_result();

    if ($resCon && $resCon->num_rows > 0) {
        $fila = $resCon->fetch_assoc();
        $chofer = trim($fila['nombre'] . " " . $fila['apellido']);
    } else {
        $stmtCon->close();
        echo "<script>
            alert('❌ Error: Conductor no encontrado.');
            window.location.href = '../vistas/registro_vehiculo.php';
        </script>";
        exit();
    }
    $stmtCon->close();

    // Insertar el vehículo (con el nombre del conductor en 'chofer')
    $sql = "INSERT INTO vehiculos (placa, marca, modelo, chofer, capacidad, estado) 
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("ssssis", $placa, $marca, $modelo, $chofer, $capacidad, $estado);

    if ($stmt->execute()) {
        // ✅ Redirige al archivo correcto en singular
        header("Location: ../vistas/lista_vehiculo.php?mensaje=vehiculo_registrado");
        exit();
    } else {
        echo "❌ Error al registrar vehículo: " . $stmt->error;
    }

    $stmt->close();
    $conexion->close();
}
?>
