<?php
// admin/crud_productos.php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'admin') {
    header("Location: ../index.php");
    exit();
}
include '../conexion.php';
// ALTA DE PRODUCTO
if (isset($_POST['agregar'])) {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock']; // Control de Almacén
    
    $sql_insert = "INSERT INTO productos (nombre, descripcion, precio, stock) VALUES ('$nombre', '$descripcion', '$precio', '$stock')";
    if ($conexion->query($sql_insert)) {
        header("Location: crud_productos.php"); 
    } else {
        echo "<script>alert('Error: " . $conexion->error . "');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Almacén e Inventario | Impresiones Híbridas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style> body { display: flex; flex-direction: column; min-height: 100vh; } main { flex: 1; } </style>
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark shadow">
        <div class="container-fluid">
            <a class="navbar-brand text-info" href="dashboard.php">← Panel Principal</a>
            <span class="navbar-text text-white">Control de Almacén y Productos</span>
        </div>
    </nav>

    <main class="container mt-4">
        <h2 class="text-center mb-4">Inventario de "Impresiones Híbridas"</h2>

        <div class="card p-4 shadow-sm mb-4">
            <h5 class="card-title border-bottom pb-2">Registrar Nuevo Producto / Material</h5>
            <form action="crud_productos.php" method="POST" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Nombre del Producto</label>
                    <input type="text" class="form-control" name="nombre" placeholder="Ej. Lona Front" required>
                </div>
                <div class="col-md-5">
                    <label class="form-label">Descripción / Medida</label>
                    <input type="text" class="form-control" name="descripcion" placeholder="Ej. Mate 13oz 1.5m x 50m">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Precio Venta</label>
                    <div class="input-group">
                        <span class="input-group-text">$</span>
                        <input type="number" step="0.01" class="form-control" name="precio" required>
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label text-primary fw-bold">Stock Inicial (Almacén)</label>
                    <input type="number" class="form-control border-primary" name="stock" value="0" required>
                </div>
                <div class="col-md-9 d-flex align-items-end">
                    <button type="submit" name="agregar" class="btn btn-primary w-100 fw-bold">Agregar al Inventario</button>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle bg-white shadow-sm">
                <thead class="table-dark text-center">
                    <tr>
                        <th>ID</th>
                        <th>Producto</th>
                        <th>Descripción</th>
                        <th>Precio</th>
                        <th class="bg-primary text-white">Stock / Existencia</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    <?php
                    $sql_select = "SELECT * FROM productos";
                    $resultado = $conexion->query($sql_select);

                    if ($resultado->num_rows > 0) {
                        while($p = $resultado->fetch_assoc()) {
                            // Alerta visual de stock bajo
                            $claseStock = ($p['stock'] < 5) ? 'text-danger fw-bold' : 'text-dark';
                            
                            echo "<tr>";
                            echo "<td>" . $p['id'] . "</td>";
                            echo "<td class='fw-bold'>" . $p['nombre'] . "</td>";
                            echo "<td>" . $p['descripcion'] . "</td>";
                            echo "<td>$" . number_format($p['precio'], 2) . "</td>";
                            echo "<td class='$claseStock'>" . $p['stock'] . "</td>";
                            echo "<td>
                                    <a href='editar_producto.php?id=" . $p['id'] . "' class='btn btn-warning btn-sm'>Editar</a>
                                    <a href='eliminar_producto.php?id=" . $p['id'] . "' class='btn btn-outline-danger btn-sm' onclick='return confirm(\"¿Eliminar este producto?\");'>×</a>
                                  </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6' class='py-4'>No hay productos en el almacén.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>

    <footer class="bg-dark text-white text-center py-3 mt-auto">
        <p class="mb-0">Proyecto Segundo Parcial &copy; 2026 | Impresiones Híbridas | Desarrollado por: <strong>[TU NOMBRE]</strong></p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>