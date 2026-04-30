<?php
// cliente/tienda.php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'cliente') { header("Location: ../index.php"); exit(); }
include '../conexion.php';?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda | Impresiones Híbridas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style> body { display: flex; flex-direction: column; min-height: 100vh; } main { flex: 1; } </style>
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand text-info fw-bold" href="inicio.php">← Regresar al Inicio</a>
            <a href="carrito.php" class="btn btn-warning fw-bold">
                🛒 Ver Carrito 
                <span class="badge bg-danger">
                    <?php echo isset($_SESSION['carrito']) ? count($_SESSION['carrito']) : '0'; ?>
                </span>
            </a>
        </div>
    </nav>

    <main class="container mt-4">
        <h2 class="text-center mb-4">Catálogo de Productos</h2>
        <div class="row g-4">
            <?php
            // Traemos los productos que tengan al menos 1 en stock
            $sql = "SELECT * FROM productos WHERE stock > 0";
            $resultado = $conexion->query($sql);

            if ($resultado->num_rows > 0) {
                while($p = $resultado->fetch_assoc()) {
            ?>
                    <div class="col-md-4 col-sm-6">
                        <div class="card h-100 shadow-sm border-0">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title text-primary fw-bold"><?php echo $p['nombre']; ?></h5>
                                <p class="card-text text-muted small"><?php echo $p['descripcion']; ?></p>
                                <h4 class="text-dark mt-auto">$<?php echo number_format($p['precio'], 2); ?></h4>
                                <p class="text-success small">Disponibles: <?php echo $p['stock']; ?></p>
                                
                                <form action="carrito.php" method="POST" class="mt-2">
                                    <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
                                    <input type="hidden" name="nombre" value="<?php echo $p['nombre']; ?>">
                                    <input type="hidden" name="precio" value="<?php echo $p['precio']; ?>">
                                    <div class="input-group">
                                        <input type="number" name="cantidad" class="form-control" value="1" min="1" max="<?php echo $p['stock']; ?>" required>
                                        <button type="submit" name="agregar_carrito" class="btn btn-outline-primary">Añadir</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
            <?php
                }
            } else {
echo '<div class="col-12"><div class="alert alert-warning text-center">Por el momento no hay productos en inventario, bro.</div></div>';            }
            ?>
        </div>
    </main>

    <footer class="bg-dark text-white text-center py-3 mt-auto">
        <p class="mb-0">Proyecto Segundo Parcial &copy; 2026 | Impresiones Híbridas | Desarrollado por: <strong>[Corrales Dylan]</strong></p>
    </footer>
</body>
</html>