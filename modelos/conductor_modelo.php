<?php
require_once "conexiones.php";

class ConductorModelo {

    // Obtener todos los conductores
    public static function obtenerConductores($conexion) {
        $sql = "SELECT * FROM conductores ORDER BY nombre ASC";
        $result = $conexion->query($sql);

        $conductores = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $conductores[] = $row;
            }
        }
        return $conductores;
    }

    // Registrar un nuevo conductor
    public static function registrarConductor($conexion, $datos) {
        $sql = "INSERT INTO conductores (nombre, apellido, licencia, telefono, direccion) 
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("sssss", $datos['nombre'], $datos['apellido'], $datos['licencia'], $datos['telefono'], $datos['direccion']);
        return $stmt->execute();
    }

    // Eliminar un conductor por su ID
    public static function eliminarConductor($conexion, $id) {
        $sql = "DELETE FROM conductores WHERE id_conductor = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>