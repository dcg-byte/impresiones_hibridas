<?php
// admin/logout.php
session_start();
session_unset();    // Limpia las variables de sesión
session_destroy();  // Destruye la sesión por completo
header("Location: ../index.php"); // Te regresa al login
exit();
?>