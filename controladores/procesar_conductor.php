<?php
include "../modelos/conexiones.php";
include "../modelos/conductor_modelo.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $datos = [
        'nombre' => $_POST['nombre'],
        'apellido' => $_POST['apellido'],
        'licencia' => $_POST['licencia'],
        'telefono' => $_POST['telefono'],
        'direccion' => $_POST['direccion']
    ];

    if (ConductorModelo::registrarConductor($conexion, $datos)) {
        header("Location: ../vistas/gestionar_conductores.php?mensaje=registrado");
    } else {
        header("Location: ../vistas/gestionar_conductores.php?mensaje=error");
    }
}
?>