<?php
// cliente/encuesta.php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'cliente') { header("Location: ../index.php"); exit(); }

$mensaje = "";

// Si el cliente envía la encuesta, procesamos los datos
if (isset($_POST['enviar_encuesta'])) {
    $calificacion = isset($_POST['calificacion']) ? $_POST['calificacion'] : 'No respondió';
    
    // Como los checkboxes son un arreglo, los unimos con comas
    if (isset($_POST['servicios'])) {
        $servicios_interes = implode(", ", $_POST['servicios']);
    } else {
        $servicios_interes = 'Ninguno seleccionado';
    }
    
    $comentarios = $_POST['comentarios'];

    // Aquí en un proyecto real harías un INSERT a una tabla de "encuestas".
    // Por ahora, mostraremos un mensaje de éxito para comprobar que funciona.
    $mensaje = "¡Gracias por tu opinión, bro! Calificaste con: <strong>$calificacion</strong> y te interesan: <strong>$servicios_interes</strong>.";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Encuesta de Satisfacción | Impresiones Híbridas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style> body { display: flex; flex-direction: column; min-height: 100vh; } main { flex: 1; } </style>
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand text-info" href="inicio.php">← Regresar al Inicio</a>
        </div>
    </nav>

    <main class="container mt-5">
        <div class="card shadow p-4 mx-auto" style="max-width: 600px;">
            <h2 class="text-center text-primary mb-4">📝 Encuesta de Satisfacción</h2>
            <p class="text-muted text-center mb-4">Ayúdanos a mejorar nuestros servicios de impresión dejando tu opinión.</p>

            <?php if($mensaje != ""): ?>
                <div class="alert alert-success text-center">
                    <?php echo $mensaje; ?>
                </div>
            <?php endif; ?>

            <form action="encuesta.php" method="POST">
                
                <div class="mb-4">
                    <label class="form-label fw-bold">1. ¿Cómo calificas nuestro servicio de impresión?</label>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="calificacion" value="Excelente" id="rad1" required>
                        <label class="form-check-label" for="rad1">Excelente (Rapidez y calidad)</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="calificacion" value="Bueno" id="rad2">
                        <label class="form-check-label" for="rad2">Bueno (Cumple lo esperado)</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="calificacion" value="Regular" id="rad3">
                        <label class="form-check-label" for="rad3">Regular (Podría mejorar)</label>
                    </div>
                </div>

                <div class="mb-4 border-top pt-3">
                    <label class="form-label fw-bold">2. ¿Qué otros servicios te gustaría que ofreciéramos? (Selecciona varios)</label>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="servicios[]" value="Impresión 3D" id="chk1">
                        <label class="form-check-label" for="chk1">Impresión 3D en resina</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="servicios[]" value="Corte Láser" id="chk2">
                        <label class="form-check-label" for="chk2">Corte Láser en MDF / Acrílico</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="servicios[]" value="Serigrafía" id="chk3">
                        <label class="form-check-label" for="chk3">Serigrafía Textil</label>
                    </div>
                </div>

                <div class="mb-4 border-top pt