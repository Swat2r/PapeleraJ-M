<?php
session_start();
if (!isset($_SESSION['usuario'])) {
  header("Location: login.php");
  exit();
}

include "../modelos/conexiones.php";
include "../modelos/conductor_modelo.php";

// Obtener lista de conductores actuales
$conductores = ConductorModelo::obtenerConductores($conexion);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Gestión de Conductores</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      font-family: 'Montserrat', sans-serif;
      background-color: #f8f9fa;
      overflow-x: hidden;
    }

    #toggleBtn {
      position: fixed;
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
      transition: all 0.3s ease-in-out;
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
      transition: background 0.2s;
    }

    .sidebar a:hover {
      background: #495057;
    }

    .content {
      margin-left: 20px;
      padding: 20px;
      transition: margin-left 0.3s;
    }

    .sidebar.active ~ .content {
      margin-left: 270px;
    }

    .form-section, .table-section {
      background: #fff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      margin-bottom: 20px;
    }

    .container {
      max-width: 1100px;
    }

    @media (max-width: 768px) {
      .sidebar.active ~ .content {
        margin-left: 0;
      }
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
  <div class="container mt-4">
    <h4 class="mb-4">Gestión de Conductores</h4>

    <div class="row">
      
      <!-- Formulario para registrar -->
      <div class="col-md-4">
        <div class="form-section">
          <h5>Registrar Conductor</h5>
          <form action="../controladores/procesar_conductor.php" method="POST">
            <div class="mb-2">
              <label>Nombre:</label>
              <input type="text" name="nombre" class="form-control" required>
            </div>

            <div class="mb-2">
              <label>Apellido:</label>
              <input type="text" name="apellido" class="form-control" required>
            </div>

            <div class="mb-2">
              <label>Licencia:</label>
              <input type="text" name="licencia" class="form-control" required>
            </div>

            <div class="mb-2">
              <label>Teléfono:</label>
              <input type="text" name="telefono" class="form-control">
            </div>

            <div class="mb-2">
              <label>Dirección:</label>
              <input type="text" name="direccion" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary w-100">Guardar</button>
          </form>
        </div>
      </div>

      <!-- Tabla para listar conductores -->
      <div class="col-md-8">
        <div class="table-section">
          <h5>Lista de Conductores</h5>
          <table class="table table-striped table-hover mt-3">
            <thead class="table-dark">
              <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Licencia</th>
                <th>Teléfono</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($conductores)): ?>
                <?php foreach ($conductores as $conductor): ?>
                  <tr>
                    <td><?= $conductor['id_conductor'] ?></td>
                    <td><?= $conductor['nombre'] ?></td>
                    <td><?= $conductor['apellido'] ?></td>
                    <td><?= $conductor['licencia'] ?></td>
                    <td><?= $conductor['telefono'] ?></td>
                    <td>
                      <a href="../controladores/eliminar_conductor.php?id=<?= $conductor['id_conductor'] ?>" 
                         class="btn btn-sm btn-danger"
                         onclick="return confirm('¿Estás seguro de eliminar este conductor?')">
                        Eliminar
                      </a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="6" class="text-center">No hay conductores registrados</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

    </div>

    <div class="mt-3">
      <a href="menu.php" class="btn btn-secondary">⬅ Volver al Menú</a>
    </div>

  </div>
</div>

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
