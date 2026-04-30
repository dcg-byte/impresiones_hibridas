<?php
// admin/editar_producto.php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'admin') { header("Location: ../index.php"); exit(); }
include '../conexion.php';
if (isset($_POST['actualizar'])) {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];

    $sql = "UPDATE productos SET nombre='$nombre', descripcion='$descripcion', precio='$precio', stock='$stock' WHERE id=$id";
    if ($conexion->query($sql)) { header("Location: crud_productos.php"); exit(); }
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $res = $conexion->query("SELECT * FROM productos WHERE id=$id");
    $p = $res->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Producto | Impresiones Híbridas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex flex-column min-vh-100">
    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid"><a class="navbar-brand" href="crud_productos.php">← Volver</a></div>
    </nav>

    <main class="container mt-5">
        <div class="card mx-auto shadow" style="max-width: 600px;">
            <div class="card-header bg-warning text-dark fw-bold text-center">Modificar Datos del Producto</div>
            <form action="editar_producto.php" method="POST" class="card-body">
                <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
                
                <div class="mb-3">
                    <label class="form-label">Nombre</label>
                    <input type="text" class="form-control" name="nombre" value="<?php echo $p['nombre']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Descripción</label>
                    <textarea class="form-control" name="descripcion"><?php echo $p['descripcion']; ?></textarea>
                </div>
                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label">Precio ($)</label>
                        <input type="number" step="0.01" class="form-control" name="precio" value="<?php echo $p['precio']; ?>" required>
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label">Stock / Almacén</label>
                        <input type="number" class="form-control" name="stock" value="<?php echo $p['stock']; ?>" required>
                    </div>
                </div>
                <button type="submit" name="actualizar" class="btn btn-warning w-100 fw-bold shadow-sm">Actualizar Producto</button>
            </form>
        </div>
    </main>

    <footer class="bg-dark text-white text-center py-3 mt-auto">
        <p class="mb-0">Proyecto Segundo Parcial &copy; 2026 | Impresiones Híbridas | Desarrollado por: <strong>[Corrales Dylan]</strong></p>
    </footer>
</body>
</html>