<?php
require_once __DIR__ . '/conexiones.php';

class Producto {

    public static function obtenerTodos() {
        global $conexion;
        $sql = "SELECT * FROM productos";
        $resultado = $conexion->query($sql);

        $productos = [];
        if ($resultado && $resultado->num_rows > 0) {
            while ($fila = $resultado->fetch_assoc()) {
                $productos[] = $fila;
            }
        }
        return $productos;
    }

    // Agregar nuevo producto (añadido $imagen)
    public static function agregar($nombre, $descripcion, $precio, $stock, $imagen = null) {
        global $conexion;
        $stmt = $conexion->prepare("INSERT INTO productos (nombre, descripcion, precio, stock, imagen) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdis", $nombre, $descripcion, $precio, $stock, $imagen);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    public static function eliminar($id) {
        global $conexion;
        $stmt = $conexion->prepare("DELETE FROM productos WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public static function obtenerPorId($id) {
        global $conexion;
        $stmt = $conexion->prepare("SELECT * FROM productos WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        return $resultado->fetch_assoc();
    }

    // Actualizar producto (añadido $imagen)
    public static function actualizar($id, $nombre, $descripcion, $precio, $stock, $imagen = null) {
        global $conexion;
        $stmt = $conexion->prepare("UPDATE productos SET nombre=?, descripcion=?, precio=?, stock=?, imagen=? WHERE id=?");
        $stmt->bind_param("ssdisi", $nombre, $descripcion, $precio, $stock, $imagen, $id);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }
}
?>
