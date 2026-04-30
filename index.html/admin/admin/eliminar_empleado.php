<?php
// admin/eliminar_empleado.php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'admin') { header("Location: ../index.php"); exit(); }

include '../conexion.php';
// Si recibimos un ID por la URL, lo borramos
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql_delete = "DELETE FROM empleados WHERE id = $id";
    
    if ($conexion->query($sql_delete)) {
        header("Location: crud_empleados.php"); // Regresamos al instante
    } else {
        echo "Error al eliminar: " . $conexion->error;
    }
}
?>