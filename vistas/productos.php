<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

require_once "../modelos/productos.php";
$productos = Producto::obtenerTodos();

// Agregar: obtener producto si se solicita editar
$productoEditar = null;
if (isset($_GET['editar'])) {
    $idEditar = (int)$_GET['editar'];
    $productoEditar = Producto::obtenerPorId($idEditar);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Catálogo de Productos - Papelera J&M</title>

  <!-- Bootstrap -->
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
    .card {
      border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }
    .product-card {
      position: relative; /* necesario para la badge */
    }
    .product-card img {
      height: 180px;
      object-fit: cover;
      border-radius: 8px;
      transition: filter 0.2s, opacity 0.2s;
    }
    /* estado sin stock: imagen gris y badge superior */
    .out-of-stock img {
      filter: grayscale(100%);
      opacity: 0.6;
    }
    .out-of-stock .badge-stock {
      position: absolute;
      top: 8px;
      left: 50%;
      transform: translateX(-50%);
      background: rgba(0,0,0,0.75);
      color: #fff;
      padding: 4px 8px;
      border-radius: 12px;
      font-size: 12px;
      z-index: 10;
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
  <a href="gestionar_conductores.php"><i class="bi bi-person-badge"></i> Conductores</a>
  <a href="productos.php" class="bg-secondary"><i class="bi bi-box-seam"></i> Productos</a>
  <a href="#"><i class="bi bi-geo-alt"></i> Rastreo GPS</a>
  <a href="#"><i class="bi bi-bar-chart"></i> Reportes</a>
  <a href="../controladores/cerrar_sesion.php"><i class="bi bi-box-arrow-right"></i> Cerrar Sesión</a>
</div>

<!-- Contenido principal -->
<div class="content">
  <div class="container-fluid">
    <h2 class="fw-bold mb-4"><i class="bi bi-box-seam"></i> Catálogo de Productos</h2>

    <!-- Formulario para agregar/editar producto -->
    <div class="card p-4 mb-5">
      <?php if ($productoEditar): ?>
        <h5 class="mb-3"><i class="bi bi-pencil-square"></i> Editar producto</h5>
        <form action="../controladores/productosController.php" method="POST" enctype="multipart/form-data" class="row g-3">
          <input type="hidden" name="accion" value="editar">
          <input type="hidden" name="id" value="<?= htmlspecialchars($productoEditar['id']) ?>">
          <input type="hidden" name="imagen_actual" value="<?= htmlspecialchars($productoEditar['imagen'] ?? '') ?>">
          <div class="col-md-6">
            <label class="form-label">Nombre:</label>
            <input type="text" name="nombre" class="form-control" required value="<?= htmlspecialchars($productoEditar['nombre']) ?>">
          </div>
          <div class="col-md-6">
            <label class="form-label">Precio (Bs):</label>
            <input type="number" name="precio" class="form-control" step="0.01" required value="<?= htmlspecialchars($productoEditar['precio']) ?>">
          </div>
          <div class="col-12">
            <label class="form-label">Descripción:</label>
            <textarea name="descripcion" class="form-control" rows="2"><?= htmlspecialchars($productoEditar['descripcion']) ?></textarea>
          </div>
          <div class="col-md-6">
            <label class="form-label">Stock:</label>
            <input type="number" name="stock" class="form-control" required value="<?= htmlspecialchars($productoEditar['stock']) ?>">
          </div>
          <div class="col-md-6">
            <label class="form-label">Imagen (si desea cambiar):</label>
            <input type="file" name="imagen" class="form-control">
          </div>
          <div class="col-12 text-end">
            <a href="productos.php" class="btn btn-secondary">Cancelar</a>
            <button type="submit" class="btn btn-primary">
              <i class="bi bi-save"></i> Actualizar producto
            </button>
          </div>
        </form>
      <?php else: ?>
        <h5 class="mb-3"><i class="bi bi-plus-circle"></i> Agregar nuevo producto</h5>
        <form action="../controladores/productosController.php" method="POST" enctype="multipart/form-data" class="row g-3">
          <input type="hidden" name="accion" value="agregar">
          <div class="col-md-6">
            <label class="form-label">Nombre:</label>
            <input type="text" name="nombre" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Precio (Bs):</label>
            <input type="number" name="precio" class="form-control" step="0.01" required>
          </div>
          <div class="col-12">
            <label class="form-label">Descripción:</label>
            <textarea name="descripcion" class="form-control" rows="2"></textarea>
          </div>
          <div class="col-md-6">
            <label class="form-label">Stock:</label>
            <input type="number" name="stock" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Imagen:</label>
            <input type="file" name="imagen" class="form-control">
          </div>
          <div class="col-12 text-end">
            <button type="submit" class="btn btn-primary">
              <i class="bi bi-save"></i> Guardar producto
            </button>
          </div>
        </form>
      <?php endif; ?>
    </div>

    <!-- Catálogo de productos -->
    <div class="row">
      <?php if (empty($productos)): ?>
        <div class="alert alert-info text-center">No hay productos registrados.</div>
      <?php else: ?>
        <?php foreach ($productos as $p): ?>
          <div class="col-md-3 col-sm-6 mb-4">
            <!-- añadir clase out-of-stock si stock <= 0 -->
            <div class="card product-card text-center p-2 <?= ($p['stock'] <= 0) ? 'out-of-stock' : '' ?>">
              <?php if ($p['stock'] <= 0): ?>
                <div class="badge-stock">Not stock</div>
              <?php endif; ?>

              <?php if (!empty($p['imagen'])): ?>
                <img src="../uploads/<?= htmlspecialchars($p['imagen']) ?>" class="card-img-top" alt="Producto">
              <?php else: ?>
                <div class="bg-light d-flex align-items-center justify-content-center" style="height:180px;">
                  <i class="bi bi-image text-muted fs-1"></i>
                </div>
              <?php endif; ?>
              <div class="card-body">
                <h5 class="card-title"><?= htmlspecialchars($p['nombre']) ?></h5>
                <p class="card-text text-muted"><?= htmlspecialchars($p['descripcion']) ?></p>
                <h6 class="text-success fw-bold">Bs <?= number_format($p['precio'], 2) ?></h6>
                <small class="text-secondary d-block mb-2">Stock: <?= $p['stock'] ?></small>
                <div class="d-flex justify-content-center gap-2">
                  <a href="productos.php?editar=<?= $p['id'] ?>" class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil-square"></i>
                  </a>
                  <a href="../controladores/productosController.php?eliminar=<?= $p['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que deseas eliminar este producto?')">
                    <i class="bi bi-trash"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  const toggleBtn = document.getElementById("toggleBtn");
  const sidebar = document.getElementById("sidebar");
  toggleBtn.onclick = function() {
    sidebar.classList.toggle("active");
  }
</script>
</body>
</html>
