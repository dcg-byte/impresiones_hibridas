<?php
// cliente/carrito.php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'cliente') { header("Location: ../index.php"); exit(); }

// Si no existe la variable de sesión del carrito, la creamos vacía
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = array();
}

// 1. LÓGICA PARA AGREGAR AL CARRITO
if (isset($_POST['agregar_carrito'])) {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];
    $cantidad = $_POST['cantidad'];

    // Verificamos si el producto ya está en el carrito para sumar la cantidad
    $encontrado = false;
    foreach ($_SESSION['carrito'] as &$item) {
        if ($item['id'] == $id) {
            $item['cantidad'] += $cantidad;
            $encontrado = true;
            break;
        }
    }

    // Si no estaba, lo agregamos como un nuevo elemento
    if (!$encontrado) {
        $nuevo_producto = array(
            'id' => $id,
            'nombre' => $nombre,
            'precio' => $precio,
            'cantidad' => $cantidad
        );
        array_push($_SESSION['carrito'], $nuevo_producto);
    }
    
    // Regresamos a la tienda para que siga comprando
    header("Location: tienda.php");
    exit();
}

// 2. LÓGICA PARA VACIAR EL CARRITO O COMPRAR
if (isset($_GET['accion'])) {
    if ($_GET['accion'] == 'vaciar') {
        $_SESSION['carrito'] = array(); // Vaciamos el arreglo
    } elseif ($_GET['accion'] == 'comprar') {
        $_SESSION['carrito'] = array();
        $mensaje_compra = "¡Compra realizada con éxito, bro! Tu pedido está siendo procesado.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tu Carrito | Impresiones Híbridas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style> body { display: flex; flex-direction: column; min-height: 100vh; } main { flex: 1; } </style>
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand text-info" href="tienda.php">← Seguir Comprando</a>
        </div>
    </nav>

    <main class="container mt-5">
        <h2 class="text-center mb-4">🛒 Carrito de Compras</h2>

        <?php if(isset($mensaje_compra)): ?>
            <div class="alert alert-success text-center fw-bold fs-5 shadow-sm">
                <?php echo $mensaje_compra; ?>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>Producto</th>
                            <th>Precio Unitario</th>
                            <th>Cantidad</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $total = 0;
                        if (!empty($_SESSION['carrito'])) {
                            foreach ($_SESSION['carrito'] as $item) {
                                $subtotal = $item['precio'] * $item['cantidad'];
                                $total += $subtotal;
                                echo "<tr>";
                                echo "<td class='fw-bold'>" . $item['nombre'] . "</td>";
                                echo "<td>$" . number_format($item['precio'], 2) . "</td>";
                                echo "<td>" . $item['cantidad'] . "</td>";
                                echo "<td class='text-primary fw-bold'>$" . number_format($subtotal, 2) . "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4' class='py-4 text-muted'>Tu carrito está vacío. ¡Anímate a imprimir algo!</td></tr>";
                        }
                        ?>
                    </tbody>
                    <?php if (!empty($_SESSION['carrito'])): ?>
                    <tfoot class="table-light">
                        <tr>
                            <td colspan="3" class="text-end fw-bold fs-5">TOTAL A PAGAR:</td>
                            <td class="text-success fw-bold fs-5">$<?php echo number_format($total, 2); ?></td>
                        </tr>
                    </tfoot>
                    <?php endif; ?>
                </table>
            </div>

            <?php if (!empty($_SESSION['carrito'])): ?>
            <div class="d-flex justify-content-between mt-3">
                <a href="carrito.php?accion=vaciar" class="btn btn-outline-danger" onclick="return confirm('¿Seguro que quieres borrar todo, bro?');">Vaciar Carrito</a>
                <a href="carrito.php?accion=comprar" class="btn btn-success fw-bold px-5 shadow">Pagar Ahora</a>
            </div>
            <?php endif; ?>
        </div>
    </main>

    <footer class="bg-dark text-white text-center py-3 mt-auto">
        <p class="mb-0">Proyecto Segundo Parcial &copy; 2026 | Impresiones Híbridas | Desarrollado por: <strong>[Corrales Dylan]</strong></p>
    </footer>
</body>
</html>