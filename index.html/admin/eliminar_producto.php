<?php
// admin/eliminar_producto.php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'admin') { header("Location: ../index.php"); exit(); }
include '../conexion.php';
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $conexion->query("DELETE FROM productos WHERE id = $id");
    header("Location: crud_productos.php");
}
?>