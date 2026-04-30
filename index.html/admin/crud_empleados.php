<?php
// admin/crud_empleados.php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'admin') {
    header("Location: ../index.php");
    exit();
}
include '../conexion.php';
// ALTA DE EMPLEADO (Si se envió el formulario)
if (isset($_POST['agregar'])) {
    $nombre = $_POST['nombre'];
    $puesto = $_POST['puesto'];
    $telefono = $_POST['telefono'];
    
    $sql_insert = "INSERT INTO empleados (nombre, puesto, telefono) VALUES ('$nombre', '$puesto', '$telefono')";
    if ($conexion->query($sql_insert)) {
        // Refrescamos la página para que aparezca el nuevo
        header("Location: crud_empleados.php"); 
    } else {
        echo "<script>alert('Error al agregar bro: " . $conexion->error . "');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Empleados | Impresiones Híbridas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style> body { display: flex; flex-direction: column; min-height: 100vh; } main { flex: 1; } </style>
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand text-info" href="dashboard.php">← Regresar al Menú</a>
            <span class="navbar-text text-white">Gestión de Empleados</span>
        </div>
    </nav>

    <main class="container mt-4">
        <h2 class="text-center mb-4">Empleados de Impresiones Híbridas</h2>

        <div class="card p-4 shadow-sm mb-4">
            <h4>Registrar Nuevo Empleado</h4>
            <form action="crud_empleados.php" method="POST" class="row g-3">
                <div class="col-md-4">
                    <input type="text" class="form-control" name="nombre" placeholder="Nombre completo" required>
                </div>
                <div class="col-md-4">
                    <input type="text" class="form-control" name="puesto" placeholder="Puesto (Ej. Diseñador)" required>
                </div>
                <div class="col-md-3">
                    <input type="text" class="form-control" name="telefono" placeholder="Teléfono" required>
                </div>
                <div class="col-md-1">
                    <button type="submit" name="agregar" class="btn btn-success w-100">+</button>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover bg-white text-center shadow-sm">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Puesto</th>
                        <th>Teléfono</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Consultamos los datos de la tabla
                    $sql_select = "SELECT * FROM empleados";
                    $resultado = $conexion->query($sql_select);

                    if ($resultado->num_rows > 0) {
                        while($fila = $resultado->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $fila['id'] . "</td>";
                            echo "<td>" . $fila['nombre'] . "</td>";
                            echo "<td>" . $fila['puesto'] . "</td>";
                            echo "<td>" . $fila['telefono'] . "</td>";
                            echo "<td>
                                    <a href='editar_empleado.php?id=" . $fila['id'] . "' class='btn btn-warning btn-sm'>Editar</a>
                                    <a href='eliminar_empleado.php?id=" . $fila['id'] . "' class='btn btn-danger btn-sm' onclick='return confirm(\"¿Seguro que quieres borrar a este empleado, bro?\");'>Borrar</a>
                                  </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5'>Aún no hay empleados registrados.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>

    <footer class="bg-dark text-white text-center py-3 mt-auto">
        <p class="mb-0">Proyecto Segundo Parcial &copy; 2026 | Impresiones Híbridas | Desarrollado por: <strong>[Corrales Dylan]</strong></p>
    </footer>

</body>
</html>