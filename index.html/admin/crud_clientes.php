<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'admin') { header("Location: ../index.php"); exit(); }
include '../conexion.php';

if (isset($_POST['agregar'])) {
    $nombre = $_POST['nombre']; $email = $_POST['email']; $telefono = $_POST['telefono'];
    $conexion->query("INSERT INTO clientes_directorio (nombre, email, telefono) VALUES ('$nombre', '$email', '$telefono')");
    header("Location: crud_clientes.php");
}
if (isset($_GET['borrar'])) {
    $id = $_GET['borrar']; $conexion->query("DELETE FROM clientes_directorio WHERE id = $id"); header("Location: crud_clientes.php");
}
?>
<!DOCTYPE html>
<html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Clientes</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light d-flex flex-column min-vh-100">
    <nav class="navbar navbar-dark bg-dark"><div class="container-fluid"><a class="navbar-brand text-info" href="dashboard.php">← Regresar</a></div></nav>
    <main class="container mt-4">
        <h2 class="text-center mb-4">Cartera de Clientes</h2>
        <div class="card p-4 shadow-sm mb-4">
            <form action="crud_clientes.php" method="POST" class="row g-3">
                <div class="col-md-4"><input type="text" class="form-control" name="nombre" placeholder="Nombre del Cliente" required></div>
                <div class="col-md-4"><input type="email" class="form-control" name="email" placeholder="Correo Electrónico" required></div>
                <div class="col-md-3"><input type="text" class="form-control" name="telefono" placeholder="Teléfono" required></div>
                <div class="col-md-1"><button type="submit" name="agregar" class="btn btn-primary w-100">+</button></div>
            </form>
        </div>
        <table class="table table-bordered bg-white text-center shadow-sm"><thead class="table-dark"><tr><th>ID</th><th>Nombre</th><th>Email</th><th>Teléfono</th><th>Acciones</th></tr></thead>
            <tbody>
                <?php
                $res = $conexion->query("SELECT * FROM clientes_directorio");
                while($fila = $res->fetch_assoc()) {
                    echo "<tr><td>{$fila['id']}</td><td>{$fila['nombre']}</td><td>{$fila['email']}</td><td>{$fila['telefono']}</td>
                          <td><a href='crud_clientes.php?borrar={$fila['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"¿Borrar cliente?\");'>Borrar</a></td></tr>";
                }
                ?>
            </tbody>
        </table>
    </main>
    <footer class="bg-dark text-white text-center py-3 mt-auto"><p class="mb-0">Proyecto Segundo Parcial &copy; 2026 | Desarrollado por: <strong>[TU NOMBRE]</strong></p></footer>
</body></html>