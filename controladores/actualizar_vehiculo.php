<?php
include '../modelos/conexiones.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = $_POST['id'];
    $placa = $_POST['placa'];
    $marca = $_POST['marca'];
    $modelo = $_POST['modelo'];
    $id_conductor = $_POST['id_conductor']; // Usamos id_conductor
    $capacidad = $_POST['capacidad'];
    $estado = $_POST['estado'];
    $destino = isset($_POST['destino']) ? $_POST['destino'] : null;

    // Iniciar transacción
    $conexion->begin_transaction();

    try {
        // 1. Actualizar datos del vehículo
        $sql = "UPDATE vehiculos 
                SET placa = ?, 
                    marca = ?, 
                    modelo = ?, 
                    id_conductor = ?, 
                    capacidad = ?, 
                    estado = ?
                WHERE id = ?";

        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("sssissi", $placa, $marca, $modelo, $id_conductor, $capacidad, $estado, $id);

        if (!$stmt->execute()) {
            throw new Exception("Error al actualizar vehículo: " . $stmt->error);
        }

        // 2. Registrar cambios según estado
        $mensaje = "";

        if ($estado === "En ruta" && !empty($destino)) {
            $sqlSalida = "INSERT INTO salidas (id_vehiculo, destino, hora_salida) VALUES (?, ?, NOW())";
            $stmtSalida = $conexion->prepare($sqlSalida);
            $stmtSalida->bind_param("is", $id, $destino);

            if (!$stmtSalida->execute()) {
                throw new Exception("Error al registrar salida: " . $stmtSalida->error);
            }
            $mensaje = "vehiculo_en_ruta";

        } elseif ($estado === "Disponible") {
            $sqlDisponible = "INSERT INTO disponibilidades (id_vehiculo, hora_disponible) VALUES (?, NOW())";
            $stmtDisponible = $conexion->prepare($sqlDisponible);
            $stmtDisponible->bind_param("i", $id);

            if (!$stmtDisponible->execute()) {
                throw new Exception("Error al registrar disponibilidad: " . $stmtDisponible->error);
            }
            $mensaje = "vehiculo_disponible";

        } elseif ($estado === "Mantenimiento") {
            $sqlMantenimiento = "INSERT INTO mantenimientos (id_vehiculo, hora_inicio) VALUES (?, NOW())";
            $stmtMantenimiento = $conexion->prepare($sqlMantenimiento);
            $stmtMantenimiento->bind_param("i", $id);

            if (!$stmtMantenimiento->execute()) {
                throw new Exception("Error al registrar mantenimiento: " . $stmtMantenimiento->error);
            }
            $mensaje = "vehiculo_mantenimiento";
        }

        // 3. Confirmar cambios
        $conexion->commit();

        // ✅ Redirigir correctamente al archivo en singular
        header("Location: ../vistas/lista_vehiculo.php?mensaje=" . $mensaje);
        exit();

    } catch (Exception $e) {
        $conexion->rollback();
        echo "Ocurrió un error: " . $e->getMessage();
    } finally {
        if (isset($stmt)) $stmt->close();
        if (isset($stmtSalida)) $stmtSalida->close();
        if (isset($stmtDisponible)) $stmtDisponible->close();
        if (isset($stmtMantenimiento)) $stmtMantenimiento->close();
        $conexion->close();
    }
}
?>
