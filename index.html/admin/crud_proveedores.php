<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'admin') { header("Location: ../index.php"); exit(); }
include '../conexion.php';

// ALTA
if (isset($_POST['agregar'])) {
    $empresa = $_POST['empresa']; $contacto = $_POST['contacto']; $telefono = $_POST['telefono'];
    $conexion->query("INSERT INTO proveedores (empresa, contacto, telefono) VALUES ('$empresa', '$contacto', '$telefono')");
    header("Location: crud_proveedores.php");
}
// BAJA
if (isset($_GET['borrar'])) {
    $id = $_GET['borrar'];
    $conexion->query("DELETE FROM proveedores WHERE id = $id");
    header("Location: crud_proveedores.php");
}
?>
<!DOCTYPE html>
<html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Proveedores</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light d-flex flex-column min-vh-100">
    <nav class="navbar navbar-dark bg-dark"><div class="container-fluid"><a class="navbar-brand text-info" href="dashboard.php">← Regresar</a></div></nav>
    <main class="container mt-4">
        <h2 class="text-center mb-4">Directorio de Proveedores</h2>
        <div class="card p-4 shadow-sm mb-4">
            <form action="crud_proveedores.php" method="POST" class="row g-3">
                <div class="col-md-4"><input type="text" class="form-control" name="empresa" placeholder="Empresa (Ej. HP, Epson)" required></div>
                <div class="col-md-4"><input type="text" class="form-control" name="contacto" placeholder="Nombre del Contacto" required></div>
                <div class="col-md-3"><input type="text" class="form-control" name="telefono" placeholder="Teléfono" required></div>
                <div class="col-md-1"><button type="submit" name="agregar" class="btn btn-success w-100">+</button></div>
            </form>
        </div>
        <table class="table table-bordered bg-white text-center shadow-sm"><thead class="table-dark"><tr><th>ID</th><th>Empresa</th><th>Contacto</th><th>Teléfono</th><th>Acciones</th></tr></thead>
            <tbody>
                <?php
                $res = $conexion->query("SELECT * FROM proveedores");
                while($fila = $res->fetch_assoc()) {
                    echo "<tr><td>{$fila['id']}</td><td>{$fila['empresa']}</td><td>{$fila['contacto']}</td><td>{$fila['telefono']}</td>
                          <td><a href='crud_proveedores.php?borrar={$fila['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"¿Borrar proveedor?\");'>Borrar</a></td></tr>";
                }
                ?>
            </tbody>
        </table>
    </main>
    <footer class="bg-dark text-white text-center py-3 mt-auto"><p class="mb-0">Proyecto Segundo Parcial &copy; 2026 | Desarrollado por: <strong>[Corrales Dylan]</strong></p></footer>
</body></html>