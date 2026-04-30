<?php
// admin/editar_empleado.php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'admin') {
    header("Location: ../index.php");
    exit();
}
include '../conexion.php';
// 1. ACTUALIZAR DATOS (Si el usuario presionó el botón de "Guardar Cambios")
if (isset($_POST['actualizar'])) {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $puesto = $_POST['puesto'];
    $telefono = $_POST['telefono'];

    $sql_update = "UPDATE empleados SET nombre='$nombre', puesto='$puesto', telefono='$telefono' WHERE id=$id";
    if ($conexion->query($sql_update)) {
        header("Location: crud_empleados.php"); // Si todo sale bien, regresamos a la tabla
        exit();
    } else {
        echo "<script>alert('Error al modificar, bro: " . $conexion->error . "');</script>";
    }
}

// 2. TRAER LOS DATOS (Para ponerlos en el formulario)
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql_select = "SELECT * FROM empleados WHERE id=$id";
    $resultado = $conexion->query($sql_select);
    if ($resultado->num_rows > 0) {
        $empleado = $resultado->fetch_assoc();
    } else {
        header("Location: crud_empleados.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Empleado | Impresiones Híbridas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style> body { display: flex; flex-direction: column; min-height: 100vh; } main { flex: 1; } </style>
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand text-info" href="crud_empleados.php">← Cancelar y Regresar</a>
        </div>
    </nav>

    <main class="container mt-5 d-flex justify-content-center">
        <div class="card shadow p-4" style="width: 100%; max-width: 500px;">
            <h3 class="text-center mb-4">Editar Empleado</h3>
            
            <form action="editar_empleado.php" method="POST">
                <input type="hidden" name="id" value="<?php echo $empleado['id']; ?>">
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Nombre completo:</label>
                    <input type="text" class="form-control" name="nombre" value="<?php echo $empleado['nombre']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Puesto:</label>
                    <input type="text" class="form-control" name="puesto" value="<?php echo $empleado['puesto']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Teléfono:</label>
                    <input type="text" class="form-control" name="telefono" value="<?php echo $empleado['telefono']; ?>" required>
                </div>
                <button type="submit" name="actualizar" class="btn btn-warning w-100 fw-bold">Guardar Cambios</button>
            </form>
        </div>
    </main>

    <footer class="bg-dark text-white text-center py-3 mt-auto">
        <p class="mb-0">Proyecto Segundo Parcial &copy; 2026 | Impresiones Híbridas | Desarrollado por: <strong>[Corrales Dylan]</strong></p>
    </footer>

</body>
</html>