<?php
require_once __DIR__ . '/../controller/ProductoController.php';
require_once __DIR__ . '/../controller/PedidosController.php';
require_once __DIR__ . '/../controller/ClienteController.php';

$prodCtrl = new ProductoController();
$pedidoCtrl = new PedidosController();
$cliCtrl = new ClienteController();

$id_producto = $_GET['id'] ?? $_POST['id_producto'] ?? null;
if (!$id_producto) { header('Location: Pagina.php'); exit; }

$producto = $prodCtrl->obtenerPorId($id_producto);
if (!$producto) { header('Location: Pagina.php'); exit; }

$paso = $_POST['paso'] ?? 1;
$mensaje_final = "";
$error_stock = "";

// Procesar Finalización
if (isset($_POST['finalizar_pedido'])) {
    // 1. Registrar o buscar cliente por DNI
    $resCli = $cliCtrl->registrar([
        'txtNombre' => $_POST['nombre'],
        'txtDni' => $_POST['dni'],
        'txtTelefono' => $_POST['telefono'],
        'txtDireccion' => $_POST['direccion']
    ]);
    
    // Obtenemos el ID (si ya existía, lo buscamos)
    $clientes = $cliCtrl->listar();
    $id_cliente = 0;
    foreach($clientes as $c) { if($c['dni'] == $_POST['dni']) { $id_cliente = $c['id_cliente']; break; } }

    if ($id_cliente > 0) {
        $cantidad = (int)$_POST['cantidad'];
        $total = $cantidad * $producto['precio_venta'];
        
        try {
            $pedidoCtrl->guardarPedido([
                'id_cliente' => $id_cliente,
                'id_producto' => $id_producto,
                'cantidad' => $cantidad,
                'precio_unitario' => $producto['precio_venta'],
                'total_estimado' => $total,
                'metodo_pago' => $_POST['metodo_pago'],
                'estado' => 'Pendiente'
            ], false); // false para que no redireccione
            
            $paso = 3;
            $mensaje_final = "¡Se finalizó correctamente tu pedido! Nuestro equipo se contactará contigo pronto.";
        } catch (Exception $e) {
            $error_stock = $e->getMessage();
            $paso = 2; // Volver al paso 2 para mostrar el error
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Finalizar Pedido - <?php echo $producto['nombre_producto']; ?></title>
    <link rel="stylesheet" href="../assetes/css/style_cliente.css">
    <style>
        .wizard-container { max-width: 600px; margin: 50px auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .step-indicator { display: flex; justify-content: space-between; margin-bottom: 30px; }
        .step { flex: 1; text-align: center; padding: 10px; border-bottom: 3px solid #ddd; color: #999; }
        .step.active { border-color: #d4af37; color: #0b1115; font-weight: bold; }
        .prod-resumen { background: #f9f9f9; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #d4af37; }
    </style>
</head>
<body style="background: #101920;">
    <div class="wizard-container">
        <div class="step-indicator">
            <div class="step <?php echo $paso==1?'active':''; ?>">1. Mis Datos</div>
            <div class="step <?php echo $paso==2?'active':''; ?>">2. Cantidad y Pago</div>
            <div class="step <?php echo $paso==3?'active':''; ?>">3. Confirmación</div>
        </div>

        <?php if ($paso == 1): ?>
            <h2>Datos de Contacto</h2>
            <form method="POST">
                <input type="hidden" name="id_producto" value="<?php echo $id_producto; ?>">
                <input type="hidden" name="paso" value="2">
                <div class="grupo-input"><label>Nombre Completo</label><input type="text" name="nombre" required></div>
                <div class="grupo-input"><label>DNI</label><input type="text" name="dni" required></div>
                <div class="grupo-input"><label>Teléfono</label><input type="text" name="telefono" required></div>
                <div class="grupo-input"><label>Dirección de Entrega</label><input type="text" name="direccion"></div>
                <button type="submit" class="btn-principal" style="width:100%; margin-top:20px;">Siguiente &rarr;</button>
            </form>

        <?php elseif ($paso == 2): ?>
            <div class="prod-resumen">
                <strong>Producto:</strong> <?php echo $producto['nombre_producto']; ?><br>
                <strong>Precio Unitario:</strong> S/. <?php echo number_format($producto['precio_venta'], 2); ?>
            </div>

            <?php if ($error_stock): ?>
                <div style="background: #ff7675; color: white; padding: 10px; border-radius: 6px; margin-bottom: 15px;"><?php echo $error_stock; ?></div>
            <?php endif; ?>

            <form method="POST">
                <input type="hidden" name="id_producto" value="<?php echo $id_producto; ?>">
                <input type="hidden" name="nombre" value="<?php echo $_POST['nombre']; ?>">
                <input type="hidden" name="dni" value="<?php echo $_POST['dni']; ?>">
                <input type="hidden" name="telefono" value="<?php echo $_POST['telefono']; ?>">
                <input type="hidden" name="direccion" value="<?php echo $_POST['direccion']; ?>">
                
                <div class="grupo-input">
                    <label>¿Cuántas unidades desea?</label>
                    <input type="number" name="cantidad" min="1" value="1" required>
                </div>
                <div class="grupo-input">
                    <label>Método de Pago</label>
                    <select name="metodo_pago">
                        <option value="Yape">Yape / Plin</option>
                        <option value="Transferencia">Transferencia Bancaria</option>
                        <option value="Contra-entrega">Pago al recibir</option>
                    </select>
                </div>
                <button type="submit" name="finalizar_pedido" class="btn-principal" style="width:100%; margin-top:20px;">Finalizar Compra</button>
            </form>

        <?php elseif ($paso == 3): ?>
            <div style="text-align: center; padding: 20px;">
                <div style="font-size: 50px;">✅</div>
                <h2 style="color: #2ecc71;"><?php echo $mensaje_final; ?></h2>
                <p>Tu orden ha sido registrada en nuestro sistema administrativo.</p>
                <a href="Pagina.php" class="btn-secundario">Volver al Catálogo</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>