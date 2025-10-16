<?php
include "../modelos/conexiones.php";
include "../modelos/conductor_modelo.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    if (ConductorModelo::eliminarConductor($conexion, $id)) {
        header("Location: ../vistas/gestionar_conductores.php?mensaje=eliminado");
    } else {
        header("Location: ../vistas/gestionar_conductores.php?mensaje=error");
    }
}
?>