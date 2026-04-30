<?php
// validar.php
session_start(); // Iniciamos sesión para recordar quién entró
include 'conexion.php';
// Recibimos los datos del formulario
$usuario = $_POST['usuario'];
$password = $_POST['password'];
$rol = $_POST['rol'];

// Buscamos en la base de datos (Ojo: en la vida real usaríamos consultas preparadas por seguridad)
$sql = "SELECT * FROM usuarios WHERE usuario = '$usuario' AND password = '$password' AND rol = '$rol'";
$resultado = $conexion->query($sql);

if ($resultado->num_rows > 0) {
    // Si los datos son correctos, guardamos la sesión
    $_SESSION['usuario'] = $usuario;
    $_SESSION['rol'] = $rol;

    // Redirigimos según el rol
    if ($rol == 'admin') {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: cliente/inicio.php");
    }
} else {
    // Si se equivocó, le avisamos y lo regresamos
    echo "<script>
            alert('Usuario, contraseña o rol incorrectos, bro.');
            window.location = 'index.php';
          </script>";
}
?>