<?php
// conexion.php

$host = "localhost";
$user = "root";       // El usuario por defecto en XAMPP es 'root'
$password = "";       // La contraseña por defecto en XAMPP está vacía
$dbname = "impresiones_hibridas";

// Creamos la conexión
$conexion = new mysqli($host, $user, $password, $dbname);

// Revisamos si hay algún error
if ($conexion->connect_error) {
    die("Ups, falló la conexión bro: " . $conexion->connect_error);
}

// Configurar el conjunto de caracteres para que no haya problemas con acentos y ñ
$conexion->set_charset("utf8");

/* Puedes descomentar (quitar las dos diagonales) la siguiente línea 
solo una vez para probar que conectó bien, luego la vuelves a comentar.
*/
// echo "¡Conectado a la base de datos con éxito!";
?>