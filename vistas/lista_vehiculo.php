<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
include "../modelos/conexiones.php";
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Lista de Vehículos</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <!-- Estilos propios -->
  <link rel="stylesheet" href="../css/lista_vehiculo.css">

  <style>
    body {
      font-family: 'Montserrat', sans-serif;
      overflow-x: hidden;
      background-color: #f8f9fa;
    }
    #toggleBtn {
      position: absolute;
      top: 15px;
      left: 15px;
      font-size: 28px;
      cursor: pointer;
      color: #343a40;
      z-index: 1001;
    }
    .sidebar {
      position: fixed;
      top: 0;
      left: -260px;
      width: 250px;
      height: 100%;
      background: #212529;
      color: white;
      transition: all 0.3s;
      padding-top: 20px;
      z-index: 1000;
    }
    .sidebar.active {
      left: 0;
    }
    .sidebar .admin {
      text-align: center;
      margin-bottom: 20px;
    }
    .sidebar .admin img {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      border: 2px solid white;
    }
    .sidebar a {
      display: block;
      color: white;
      padding: 12px 20px;
      text-decoration: none;
      transition: 0.2s;
    }
    .sidebar a:hover {
      background: #495057;
    }
    .content {
      margin-left: 20px;
      padding: 20px;
    }
  </style>
</head>
<body>

<!-- Botón para abrir/cerrar sidebar -->
<i id="toggleBtn" class="bi bi-list"></i>

<!-- Sidebar -->
<div id="sidebar" class="sidebar">
  <div class="admin">
    <img src="../img/icono.jpeg" alt="Administrador">
    <h5><?php echo $_SESSION['usuario']; ?></h5>
  </div>

  <a href="menu.php"><i class="bi bi-house"></i> Inicio</a>
  <a href="registro_vehiculo.php"><i class="bi bi-truck"></i> Registrar Vehículo</a>
  <a href="lista_vehiculo.php"><i class="bi bi-card-list"></i> Ver Vehículos</a>
  <a href="gestionar_conductores.php"><i class="bi bi-person-badge"></i> Conductores</a>
  <a href="#"><i class="bi bi-box-seam"></i> Productos</a>
  <a href="#"><i class="bi bi-geo-alt"></i> Rastreo GPS</a>
  <a href="#"><i class="bi bi-bar-chart"></i> Reportes</a>
  <a href="../controladores/cerrar_sesion.php"><i class="bi bi-box-arrow-right"></i> Cerrar Sesión</a>
</div>

<!-- Contenido principal -->
<div class="content">
  <div class="container mt-5">
    <h2>Vehículos Registrados 🚛</h2>

    <table class="table table-bordered table-striped">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>Placa</th>
          <th>Marca</th>
          <th>Modelo</th>
          <th>Chofer</th>
          <th>Capacidad (Kg)</th>
          <th>Estado</th>
          <th>Destino</th>
          <th>Registrado</th>
          <th>Opciones</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $sql = "SELECT `id`, `placa`, `marca`, `modelo`, `chofer`, `capacidad`, `estado`, `registrado_en` FROM `vehiculos`";
        $resultado = $conexion->query($sql);

        if ($resultado && $resultado->num_rows > 0) {
          while ($fila = $resultado->fetch_assoc()) {
            echo "<tr>
                    <td>{$fila['id']}</td>
                    <td>{$fila['placa']}</td>
                    <td>{$fila['marca']}</td>
                    <td>{$fila['modelo']}</td>
                    <td>{$fila['chofer']}</td>
                    <td>{$fila['capacidad']}</td>
                    <td>";

            if ($fila['estado'] === "Disponible") {
                echo "<span class='badge bg-success'>Disponible</span>";
            } elseif ($fila['estado'] === "En ruta") {
                echo "<span class='badge bg-primary'>En ruta</span>";
            } elseif ($fila['estado'] === "Mantenimiento") {
                echo "<span class='badge bg-warning text-dark'>Mantenimiento</span>";
            }

            echo "</td>
                    <td>";

            if ($fila['estado'] === "Disponible") {
                echo "
                    <form action='../controladores/actualizar_vehiculo.php' method='POST' class='d-flex'>
                        <input type='hidden' name='id' value='{$fila['id']}'>
                        <input type='hidden' name='placa' value='{$fila['placa']}'>
                        <input type='hidden' name='marca' value='{$fila['marca']}'>
                        <input type='hidden' name='modelo' value='{$fila['modelo']}'>
                        <input type='hidden' name='chofer' value='{$fila['chofer']}'>
                        <input type='hidden' name='capacidad' value='{$fila['capacidad']}'>
                        <input type='hidden' name='estado' value='En ruta'>

                        <input type='text' name='destino' placeholder='Destino' class='form-control form-control-sm' required>
                        <button type='submit' class='btn btn-sm btn-success ms-2'>Marcar En Ruta</button>
                    </form>";
            } else {
                echo "<button class='btn btn-sm btn-secondary' disabled>No disponible</button>";
            }

            echo "</td>
                    <td>{$fila['registrado_en']}</td>
                    <td>
                        <a href='editar_vehiculo.php?id={$fila['id']}' class='btn btn-sm btn-primary'>Editar</a>
                        <a href='../controladores/eliminar_vehiculo.php?id={$fila['id']}'
                           class='btn btn-sm btn-danger'
                           onclick=\"return confirm('⚠️ ¿Seguro que deseas eliminar este vehículo?');\">
                           Eliminar
                        </a>
                    </td>
                  </tr>";
          }
        } else {
          echo "<tr><td colspan='10'>No hay vehículos registrados.</td></tr>";
        }
        ?>
      </tbody>
    </table>

    <div class="mt-3">
        <a href="menu.php" class="btn btn-secondary">⬅ Volver al Menú</a>
    </div>
  </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  const toggleBtn = document.getElementById("toggleBtn");
  const sidebar = document.getElementById("sidebar");

  toggleBtn.onclick = function () {
    sidebar.classList.toggle("active");
  };
</script>

</body>
</html>
