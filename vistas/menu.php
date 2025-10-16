<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

include "../modelos/conexiones.php";

// 📊 Consultas para el dashboard
$totalVehiculos = $conexion->query("SELECT COUNT(*) AS total FROM vehiculos")->fetch_assoc()['total'];
$vehiculosDisponibles = $conexion->query("SELECT COUNT(*) AS total FROM vehiculos WHERE estado = 'Disponible'")->fetch_assoc()['total'];
$vehiculosEnRuta = $conexion->query("SELECT COUNT(*) AS total FROM vehiculos WHERE estado = 'En ruta'")->fetch_assoc()['total'];
$totalSalidas = $conexion->query("SELECT COUNT(*) AS total FROM salidas")->fetch_assoc()['total'];

// Destinos más frecuentes (Top 5)
$destinosQuery = $conexion->query("
    SELECT destino, COUNT(*) AS cantidad 
    FROM salidas 
    GROUP BY destino 
    ORDER BY cantidad DESC 
    LIMIT 5
");

$destinos = [];
$cantidades = [];

while ($fila = $destinosQuery->fetch_assoc()) {
    $destinos[] = $fila['destino'];
    $cantidades[] = $fila['cantidad'];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Menú Principal - Papelera J&M</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Iconos -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <!-- Fuente -->
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600&display=swap" rel="stylesheet">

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
    .bienvenida {
      text-align: center;
      margin-top: 70px;
      font-size: 1.5rem;
    }
    .card {
      border: none;
      border-radius: 10px;
    }
  </style>
</head>
<body>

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

  <!-- 🔹 Nuevo enlace para gestionar conductores -->
  <a href="gestionar_conductores.php"><i class="bi bi-person-badge"></i> Conductores</a>

  <a href="productos.php"><i class="bi bi-box-seam"></i> Productos</a>
  <a href="#"><i class="bi bi-geo-alt"></i> Rastreo GPS</a>
  <a href="#"><i class="bi bi-bar-chart"></i> Reportes</a>
  <a href="../controladores/cerrar_sesion.php"><i class="bi bi-box-arrow-right"></i> Cerrar Sesión</a>
</div>

<!-- Contenido principal -->
<div class="content">
  <div class="bienvenida">
    <h2>Bienvenido, <?php echo $_SESSION['usuario']; ?> 🎉</h2>
    <p>Selecciona una opción desde el menú lateral.</p>
  </div>

  <!-- Resumen General -->
  <div class="container mt-4">
    <h3 class="mb-3">📊 Resumen General</h3>
    <div class="row g-4">
      <div class="col-md-3">
        <div class="card bg-primary text-white shadow text-center">
          <div class="card-body">
            <h5 class="card-title">Total Vehículos</h5>
            <h2><?php echo $totalVehiculos; ?></h2>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card bg-success text-white shadow text-center">
          <div class="card-body">
            <h5 class="card-title">Disponibles</h5>
            <h2><?php echo $vehiculosDisponibles; ?></h2>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card bg-warning text-dark shadow text-center">
          <div class="card-body">
            <h5 class="card-title">En Ruta</h5>
            <h2><?php echo $vehiculosEnRuta; ?></h2>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card bg-danger text-white shadow text-center">
          <div class="card-body">
            <h5 class="card-title">Total Salidas</h5>
            <h2><?php echo $totalSalidas; ?></h2>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Sección de camiones recientes -->
  <div class="container mt-5">
    <h3 class="mb-3">🚚 Últimos Camiones que Salieron</h3>
    <div class="row" id="contenedorCamiones"></div>
  </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  const toggleBtn = document.getElementById("toggleBtn");
  const sidebar = document.getElementById("sidebar");

  // Alternar menú lateral
  toggleBtn.onclick = function() {
    sidebar.classList.toggle("active");
  }

  // Cargar datos de últimos camiones
  function cargarCamiones() {
    fetch("../controladores/ultimos_camiones.php")
      .then(response => response.text())
      .then(data => {
        document.getElementById("contenedorCamiones").innerHTML = data;
      })
      .catch(error => console.error("Error cargando camiones:", error));
  }

  cargarCamiones();
  setInterval(cargarCamiones, 10000); // cada 10 segundos

  // Gráfico de destinos
  const ctx = document.getElementById('graficoDestinos')?.getContext('2d');
  if (ctx) {
    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: <?php echo json_encode($destinos); ?>,
        datasets: [{
          label: 'Cantidad de salidas',
          data: <?php echo json_encode($cantidades); ?>,
          backgroundColor: ['#0d6efd','#198754','#ffc107','#dc3545','#6f42c1'],
          borderWidth: 1
        }]
      },
      options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true } }
      }
    });
  }
</script>
</body>
</html>