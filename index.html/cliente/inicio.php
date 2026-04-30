<?php
// cliente/inicio.php
session_start();

// Verificamos que sea un cliente
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'cliente') {
    header("Location: ../index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Impresiones Híbridas | Inicio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { display: flex; flex-direction: column; min-height: 100vh; }
        main { flex: 1; }
        .galeria-img {
            height: 250px;
            object-fit: cover;
            border-radius: 8px;
            transition: transform 0.3s ease;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .galeria-img:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        .seccion-nosotros {
            background-color: #e9ecef;
            padding: 40px 0;
            border-radius: 10px;
        }
    </style>
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand text-info fw-bold" href="inicio.php">Impresiones Híbridas</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuCliente">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menuCliente">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link active" href="inicio.php">Inicio</a></li>
                    
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Categorías</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="tienda.php">Gran Formato</a></li>
                            <li><a class="dropdown-item" href="tienda.php">Offset</a></li>
                            <li><a class="dropdown-item" href="tienda.php">Sublimación</a></li>
                        </ul>
                    </li>
                    
                    <li class="nav-item"><a class="nav-link text-warning fw-bold" href="tienda.php">Ofertas</a></li>
                    <li class="nav-item"><a class="nav-link" href="tienda.php">Ventas / Tienda</a></li>
                    <li class="nav-item"><a class="nav-link" href="encuesta.php">Encuesta (Otros)</a></li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Nosotros</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#quienes-somos">Quiénes Somos</a></li>
                            <li><a class="dropdown-item" href="#mision-vision">Misión y Visión</a></li>
                            <li><a class="dropdown-item" href="#historia">Historia</a></li>
                            <li><a class="dropdown-item" href="#ubicacion">Ubicación</a></li>
                        </ul>
                    </li>
                </ul>
                <div class="d-flex align-items-center">
                    <a href="carrito.php" class="btn btn-sm btn-warning me-3 fw-bold">🛒 Carrito</a>
                    <span class="text-light me-3">Hola, <strong><?php echo $_SESSION['usuario']; ?></strong></span>
                    <a href="../admin/logout.php" class="btn btn-sm btn-outline-danger">Salir</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="container mt-4">
        <div class="text-center mb-5">
            <h1 class="display-5 fw-bold text-dark">Lleva tus ideas al siguiente nivel</h1>
            <p class="lead text-muted">La mejor calidad en impresión digital, offset y gran formato.</p>
        </div>

        <h3 class="mb-4 text-info border-bottom pb-2">Nuestros Trabajos (Galería)</h3>
        <div class="row g-4 mb-5">
            <div class="col-md-4 col-sm-6">
                <img src="https://images.unsplash.com/photo-1600861194942-f883de0dfe96?auto=format&fit=crop&w=600&q=80" class="img-fluid w-100 galeria-img" alt="Impresión Gran Formato">
            </div>
            <div class="col-md-4 col-sm-6">
                <img src="https://images.unsplash.com/photo-1514742878736-411db18f486d?auto=format&fit=crop&w=600&q=80" class="img-fluid w-100 galeria-img" alt="Sublimación de Tazas">
            </div>
            <div class="col-md-4 col-sm-6">
                <img src="https://images.unsplash.com/photo-1562654501-a0cee0f0d0d5?auto=format&fit=crop&w=600&q=80" class="img-fluid w-100 galeria-img" alt="Tarjetas de Presentación">
            </div>
            <div class="col-md-4 col-sm-6">
                <img src="https://images.unsplash.com/photo-1586769852044-692d6e3703f0?auto=format&fit=crop&w=600&q=80" class="img-fluid w-100 galeria-img" alt="Muestrario de Colores y Diseño">
            </div>
            <div class="col-md-4 col-sm-6">
                <img src="https://images.unsplash.com/photo-1589131652159-450f61f71a06?auto=format&fit=crop&w=600&q=80" class="img-fluid w-100 galeria-img" alt="Corte Vinil y Stickers">
            </div>
            <div class="col-md-4 col-sm-6">
                <img src="https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=600&q=80" class="img-fluid w-100 galeria-img" alt="Impresión 3D">
            </div>
        </div>

        <div class="seccion-nosotros mb-5 px-4 shadow-sm">
            <h3 class="text-center mb-4" id="quienes-somos">Conoce a Impresiones Híbridas</h3>
            
            <div class="row g-4">
                <div class="col-md-6" id="mision-vision">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title text-primary">Nuestra Misión</h5>
                            <p class="card-text">Ofrecer soluciones de impresión innovadoras que fusionan métodos tradicionales con tecnología de punta para dar vida a las ideas de nuestros clientes.</p>
                            <h5 class="card-title text-primary mt-3">Nuestra Visión</h5>
                            <p class="card-text">Ser la imprenta líder a nivel regional, reconocida por nuestra calidad, rapidez y compromiso ecológico en cada trabajo.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6" id="historia">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title text-info">Nuestra Historia</h5>
                            <p class="card-text">Fundada en 2026, Impresiones Híbridas nació de la necesidad de ofrecer tanto tirajes masivos como impresiones personalizadas bajo un mismo techo, adaptándonos al mercado digital.</p>
                        </div>
                    </div>
                </div>
                <div class="col-12" id="ubicacion">
                    <div class="card border-0 shadow-sm text-center">
                        <div class="card-body">
                            <h5 class="card-title text-danger">Ubicación</h5>
                            <p class="card-text">Av. de los Diseñadores #101, Col. Centro. ¡Visítanos de Lunes a Sábado de 9:00 AM a 6:00 PM!</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-dark text-white text-center py-3 mt-auto">
        <p class="mb-0">Proyecto Segundo Parcial &copy; 2026 | Impresiones Híbridas | Desarrollado por: <strong>[Corrales Dylan]</strong></p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>