<?php
// Verificamos si los datos han sido enviados por POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // --- 1. Recolección y "limpieza" de datos ---
    
    // Datos del comprador
    $nombres = isset($_POST['nombres']) ? htmlspecialchars($_POST['nombres']) : 'No especificado';
    $cedula = isset($_POST['cedula']) ? htmlspecialchars($_POST['cedula']) : 'No especificada';
    $fecha = isset($_POST['fecha']) ? htmlspecialchars($_POST['fecha']) : 'No especificada';

    // ===== SECCIÓN ACTUALIZADA =====
    // Ahora dividimos los datos de los productos
    
    // Producto 1
    if (isset($_POST['producto1']) && !empty($_POST['producto1'])) {
        // Divide el string "precio|nombre" en un array usando explode()
        $partes1 = explode('|', $_POST['producto1']);
        $precio1 = (float)$partes1[0]; // El precio es la parte 0
        $nombre1 = htmlspecialchars($partes1[1]); // El nombre es la parte 1
    } else {
        $precio1 = 0;
        $nombre1 = "N/A";
    }

    // Producto 2
    if (isset($_POST['producto2']) && !empty($_POST['producto2'])) {
        $partes2 = explode('|', $_POST['producto2']);
        $precio2 = (float)$partes2[0];
        $nombre2 = htmlspecialchars($partes2[1]);
    } else {
        $precio2 = 0;
        $nombre2 = "N/A";
    }

    // Producto 3
    if (isset($_POST['producto3']) && !empty($_POST['producto3'])) {
        $partes3 = explode('|', $_POST['producto3']);
        $precio3 = (float)$partes3[0];
        $nombre3 = htmlspecialchars($partes3[1]);
    } else {
        $precio3 = 0;
        $nombre3 = "N/A";
    }

    // Datos de cantidades (esto queda igual)
    $cantidad1 = isset($_POST['cantidad1']) ? (int)$_POST['cantidad1'] : 0;
    $cantidad2 = isset($_POST['cantidad2']) ? (int)$_POST['cantidad2'] : 0;
    $cantidad3 = isset($_POST['cantidad3']) ? (int)$_POST['cantidad3'] : 0;
    // ===== FIN DE SECCIÓN ACTUALIZADA =====


    // --- 2. Cálculos del Total (esto queda igual) ---

    $total_producto1 = $precio1 * $cantidad1;
    $total_producto2 = $precio2 * $cantidad2;
    $total_producto3 = $precio3 * $cantidad3;

    $total_compra = $total_producto1 + $total_producto2 + $total_producto3;

    // --- 3. Presentación de Resultados (HTML) ---
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Resumen de Compra</title>
        <style>
            body {
                font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
                background-color: #F5F5F5; /* Fondo general */
                color: #3E2723; /* Texto marrón oscuro */
                line-height: 1.6;
                padding: 20px;
            }
            .resumen-container {
                max-width: 800px;
                margin: 20px auto;
                padding: 30px;
                background: #fff;
                border-radius: 8px;
                box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            }
            h1 {
                color: #4CAF50; /* Verde para éxito */
            }
            h2 {
                 color: #795548; /* Marrón medio */
            }
            .datos-cliente, .detalle-compra {
                margin-bottom: 20px;
            }
            .detalle-compra table {
                width: 100%;
                border-collapse: collapse;
            }
            .detalle-compra th, .detalle-compra td {
                padding: 12px;
                border-bottom: 1px solid #D7CCC8; /* Borde beige */
            }
            .detalle-compra th {
                background-color: #EFEBE9; /* Fondo beige nav */
            }
            .total {
                text-align: right;
                font-size: 1.5rem;
                font-weight: bold;
                color: #4CAF50;
                margin-top: 20px;
            }
            .enlace-volver {
                display: inline-block;
                margin-top: 20px;
                text-decoration: none;
                padding: 10px 15px;
                background-color: #795548; /* Marrón medio */
                color: #fff;
                border-radius: 5px;
            }
        </style>
    </head>
    <body>
        <div class="resumen-container">
            <h1>✅ ¡Compra Procesada con Éxito!</h1>
            
            <div class="datos-cliente">
                <h2>Datos del Comprador</h2>
                <p><strong>Cliente:</strong> <?php echo $nombres; ?></p>
                <p><strong>Cédula:</strong> <?php echo $cedula; ?></p>
                <p><strong>Fecha:</strong> <?php echo $fecha; ?></p>
            </div>

            <div class="detalle-compra">
                <h2>Detalle del Pedido</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Concepto</th>
                            <th>Precio Unitario</th>
                            <th>Cantidad</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?php echo $nombre1; ?></td> 
                            <td>$<?php echo number_format($precio1, 2); ?></td>
                            <td><?php echo $cantidad1; ?></td>
                            <td>$<?php echo number_format($total_producto1, 2); ?></td>
                        </tr>
                        <tr>
                            <td><?php echo $nombre2; ?></td>
                            <td>$<?php echo number_format($precio2, 2); ?></td>
                            <td><?php echo $cantidad2; ?></td>
                            <td>$<?php echo number_format($total_producto2, 2); ?></td>
                        </tr>
                        <tr>
                            <td><?php echo $nombre3; ?></td>
                            <td>$<?php echo number_format($precio3, 2); ?></td>
                            <td><?php echo $cantidad3; ?></td>
                            <td>$<?php echo number_format($total_producto3, 2); ?></td>
                        </tr>
                    </tbody>
                </table>
                
                <div class="total">
                    Valor TOTAL de la Compra: $<?php echo number_format($total_compra, 2); ?>
                </div>
            </div>

            <a href="index.html" class="enlace-volver">← Volver al formulario</a>
        </div>
    </body>
    </html>
    <?php
} else {
    // Si alguien intenta acceder a procesar.php directamente
    echo "<h1>Error</h1>";
    echo "<p>No se han recibido datos. Por favor, complete el <a href='index.html'>formulario</a>.</p>";
}
?>