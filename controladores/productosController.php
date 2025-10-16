<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

require_once "../modelos/conexiones.php";
require_once "../modelos/productos.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'agregar') {
        $nombre = $_POST['nombre'];
        $descripcion = $_POST['descripcion'];
        $precio = $_POST['precio'];
        $stock = $_POST['stock'];
        $imagen = '';

        // Subir imagen si se envía
        if (!empty($_FILES['imagen']['name'])) {
            $nombreArchivo = time() . "_" . basename($_FILES['imagen']['name']);
            $rutaDestino = "../uploads/" . $nombreArchivo;

            if (move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaDestino)) {
                $imagen = $nombreArchivo;
            }
        }

        Producto::agregar($nombre, $descripcion, $precio, $stock, $imagen);
        header("Location: ../vistas/productos.php");
        exit();
    }

    if ($accion === 'editar') {
        $id = $_POST['id'];
        $nombre = $_POST['nombre'];
        $descripcion = $_POST['descripcion'];
        $precio = $_POST['precio'];
        $stock = $_POST['stock'];
        $imagen = $_POST['imagen_actual'];

        if (!empty($_FILES['imagen']['name'])) {
            $nombreArchivo = time() . "_" . basename($_FILES['imagen']['name']);
            $rutaDestino = "../uploads/" . $nombreArchivo;
            if (move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaDestino)) {
                $imagen = $nombreArchivo;
            }
        }

        Producto::actualizar($id, $nombre, $descripcion, $precio, $stock, $imagen);
        header("Location: ../vistas/productos.php");
        exit();
    }
}

if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    Producto::eliminar($id);
    header("Location: ../vistas/productos.php");
    exit();
}
if (isset($_GET['editar'])) {
    $id = $_GET['editar'];
    $producto = Producto::obtenerPorId($id);
}

// Redirigir por defecto a la vista de productos si se accede directamente
if ($_SERVER['REQUEST_METHOD'] !== 'POST' && !isset($_GET['eliminar']) && !isset($_GET['editar'])) {
    header('Location: ../vistas/productos.php');
    exit();
}
?>
