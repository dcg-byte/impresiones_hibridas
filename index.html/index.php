<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Impresiones Híbridas | Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Estilos del Splash Screen */
        #splash-screen {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background-color: #212529; /* Color oscuro */
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            transition: opacity 1s ease-out;
        }
        .logo-texto {
            font-size: 3rem;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #0dcaf0; /* Cyan, muy de imprenta */
        }
        /* Para que el footer (créditos) siempre se quede hasta abajo */
        body { display: flex; flex-direction: column; min-height: 100vh; }
        main { flex: 1; }
    </style>
</head>
<body class="bg-light">

    <div id="splash-screen">
        <div class="logo-texto">Impresiones Híbridas</div>
        <p class="mt-3 lead">"Tus ideas impresas en el mundo físico y digital"</p>
        <div class="spinner-border text-info mt-4" role="status">
            <span class="visually-hidden">Cargando...</span>
        </div>
    </div>

    <main class="container d-flex justify-content-center align-items-center" style="display: none !important;" id="main-content">
        <div class="card shadow-lg p-4 mt-5" style="width: 100%; max-width: 400px;">
            <div class="text-center mb-4">
                <h2 class="text-dark">Bienvenido</h2>
                <p class="text-muted">Ingresa a tu cuenta</p>
            </div>
            
            <form action="validar.php" method="POST">
                <div class="mb-3">
                    <label for="usuario" class="form-label">Usuario</label>
                    <input type="text" class="form-control" id="usuario" name="usuario" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Contraseña</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <div class="mb-3">
                    <label for="rol" class="form-label">Entrar como:</label>
                    <select class="form-select" id="rol" name="rol">
                        <option value="admin">Administrador</option>
                        <option value="cliente">Cliente</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-info text-white w-100 fw-bold">Ingresar</button>
            </form>
        </div>
    </main>

    <footer class="bg-dark text-white text-center py-3 mt-auto" id="footer-content" style="display: none;">
        <p class="mb-0"> &copy; 2026 | Impresiones Híbridas | Desarrollado por: <strong>[Corrales Dylan]</strong></p>
    </footer>

    <script>
        // Espera 2.5 segundos y luego empieza a desvanecer el splash
        setTimeout(() => {
            const splash = document.getElementById('splash-screen');
            splash.style.opacity = '0';
            
            // Cuando termina de desvanecerse (1 seg extra), lo quita y muestra el login
            setTimeout(() => {
                splash.style.display = 'none';
                document.getElementById('main-content').style.setProperty('display', 'flex', 'important');
                document.getElementById('footer-content').style.display = 'block';
            }, 1000); 
        }, 2500); 
    </script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>