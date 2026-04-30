<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'admin') { header("Location: ../index.php"); exit(); }
include '../conexion.php';

if (isset($_POST['agregar'])) {
    $folio = $_POST['folio']; $fecha = $_POST['fecha']; $monto = $_POST['monto'];
    $conexion->query("INSERT INTO facturas (folio, fecha, monto) VALUES ('$folio', '$fecha', '$monto')");
    header("Location: crud_facturas.php");
}
if (isset($_GET['borrar'])) {
    $id = $_GET['borrar']; $conexion->query("DELETE FROM facturas WHERE id = $id"); header("Location: crud_facturas.php");
}
?>
<!DOCTYPE html>
<html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Facturas</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light d-flex flex-column min-vh-100">
    <nav class="navbar navbar-dark bg-dark"><div class="container-fluid"><a class="navbar-brand text-info" href="dashboard.php">← Regresar</a></div></nav>
    <main class="container mt-4">
        <h2 class="text-center mb-4">Control de Facturas</h2>
        <div class="card p-4 shadow-sm mb-4">
            <form action="crud_facturas.php" method="POST" class="row g-3">
                <div class="col-md-3"><input type="text" class="form-control" name="folio" placeholder="Folio (Ej. F-001)" required></div>
                <div class="col-md-4"><input type="date" class="form-control" name="fecha" required></div>
                <div class="col-md-4">
                    <div class="input-group"><span class="input-group-text">$</span><input type="number" step="0.01" class="form-control" name="monto" placeholder="Monto Total" required></div>
                </div>
                <div class="col-md-1"><button type="submit" name="agregar" class="btn btn-success w-100">+</button></div>
            </form>
        </div>
        <table class="table table-bordered bg-white text-center shadow-sm"><thead class="table-dark"><tr><th>ID</th><th>Folio</th><th>Fecha</th><th>Monto Total</th><th>Acciones</th></tr></thead>
            <tbody>
                <?php
                $res = $conexion->query("SELECT * FROM facturas");
                while($fila = $res->fetch_assoc()) {
                    echo "<tr><td>{$fila['id']}</td><td class='fw-bold text-primary'>{$fila['folio']}</td><td>{$fila['fecha']}</td><td class='text-success fw-bold'>$" . number_format($fila['monto'], 2) . "</td>
                          <td><a href='crud_facturas.php?borrar={$fila['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"¿Borrar factura?\");'>Borrar</a></td></tr>";
                }
                ?>
            </tbody>
        </table>
    </main>
    <footer class="bg-dark text-white text-center py-3 mt-auto"><p class="mb-0">Proyecto Segundo Parcial &copy; 2026 | Desarrollado por: <strong>[Corrales Dylan]</strong></p></footer>
</body></html>