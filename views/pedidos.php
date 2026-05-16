<?php
session_start();
require_once __DIR__ . '/../controller/PedidosController.php';
require_once __DIR__ . '/../controller/ClienteController.php';

$pedidoCtrl = new PedidosController();
$clienteCtrl = new ClienteController();
$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['registrar_pedido'])) {
    try {
        $pedidoCtrl->guardarPedido($_POST);
    } catch (Exception $e) {
        $mensaje = $e->getMessage();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['actualizar_estado_btn'])) {
    $pedidoCtrl->actualizarEstado((int)$_POST['id_pedido'], $_POST['estado']);
}

$pedidos = $pedidoCtrl->listar();
$clientes = $clienteCtrl->listar();

function e($str) { return htmlspecialchars($str, ENT_QUOTES, 'UTF-8'); }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../assetes/css/style_cliente.css">
     <link rel="icon" href="../imagenes/iconos.ico">
    <title>Pedidos Web - Ventas Armas</title>
</head>
<body>
    <header>
        <section class="lineaSuperior">
            <div class="lineaSupIzquierda">
                <img src="../imagenes/arma.png" alt="Logo">
                <h1>Ventas Armas - Pedidos</h1>
            </div>
            <div class="lineaSupDerecha">
                <span>Bienvenido, <strong><?php echo e($_SESSION['usuario']); ?></strong></span>
                <a href="logout.php">Cerrar Sesión</a>
            </div>
        </section>
        <section class="lineaInferior">
            <nav>
                <ul>
                    <li><a href="home.php">Inicio</a></li>
                    <li><a href="pedidos.php" class="active">Pedidos Web</a></li>
                    <li><a href="ventas.php">Ventas Tienda</a></li>
                </ul>
            </nav>
        </section>
    </header>

    <main>
        <section class="menu_vertical">
            <ul>
                <li><a href="home.php">Dashboard</a></li>
                <li><a href="pedidos.php">Gestión de Pedidos</a></li>
                <li><a href="producto.php">Inventario</a></li>
                <li><a href="cliente.php">Registro Clientes</a></li>
                <li><a href="reportes.php">Reportes de Venta</a></li>
                <li><a href="categorias.php">Gestión de Categorías</a></li>
                <li><a href="ventas.php">Gestión de Ventas</a></li>
            </ul>
        </section>

        <section class="contenido">
            <div class="panel-clientes">
                <div class="encabezado-panel">
                    <h1 id="titulo-form">Nuevo Pedido (Web)</h1>
                </div>

                <?php if ($mensaje): ?>
                    <div style="background: #ff7675; color: white; padding: 10px; border-radius: 6px; margin-bottom: 15px;"><?php echo $mensaje; ?></div>
                <?php endif; ?>

                <form method="POST" class="form-cliente">
                    <input type="hidden" name="id_pedido" id="id_pedido_input">
                    <div class="grid-formulario">
                        <div class="grupo-input" id="grupo-cliente">
                            <label>Cliente *</label>
                            <select name="id_cliente" required>
                                <?php foreach($clientes as $c): ?>
                                    <option value="<?= $c['id_cliente'] ?>"><?= e($c['nombre']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="grupo-input" id="grupo-total">
                            <label>Total Estimado *</label>
                            <input type="number" step="0.01" name="total_estimado" required>
                        </div>
                        <div class="grupo-input">
                            <label>Método de Pago</label>
                            <select name="metodo_pago">
                                <option value="Yape">Yape / Plin</option>
                                <option value="Transferencia">Transferencia</option>
                                <option value="Contra-entrega">Contra-entrega</option>
                            </select>
                        </div>
                        <div class="grupo-input">
                            <label>Estado *</label>
                            <select name="estado" id="estado_input" required>
                                <option value="Pendiente">Pendiente</option>
                                <option value="En Proceso">En Proceso</option>
                                <option value="Enviado">Enviado</option>
                                <option value="Entregado">Entregado</option>
                                <option value="Cancelado">Cancelado</option>
                            </select>
                        </div>
                    </div>
                    <div class="botones-cliente">
                        <button type="submit" name="registrar_pedido" id="btn-submit" class="btn-principal">Registrar Pedido</button>
                        <button type="submit" name="actualizar_estado_btn" id="btn-actualizar" class="btn-principal" style="display:none;">Actualizar Estado</button>
                        <a href="pedidos.php" id="btn-cancelar" class="btn-secundario" style="display:none;">Cancelar</a>
                    </div>
                </form>

                <div class="separador"></div>

                <div class="tabla-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Fecha</th>
                                <th>Cliente</th>
                                <th>Producto</th>
                                <th>Cant.</th>
                                <th>Total</th>
                                <th>Pago</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pedidos as $p): ?>
                            <tr>
                                <td><?= $p['id_pedido'] ?></td>
                                <td><?= date('d/m/Y', strtotime($p['fecha_pedido'])) ?></td>
                                <td><?= e($p['cliente_nombre']) ?></td>
                                <td><?= e($p['nombre_producto'] ?? 'No especificado') ?></td>
                                <td><?= $p['cantidad'] ?? 0 ?></td>
                                <td>S/. <?= number_format($p['total_estimado'], 2) ?></td>
                                <td><?= e($p['metodo_pago']) ?></td>
                                <td><span class="usuario-activo"><?= e($p['estado']) ?></span></td>
                                <td class="acciones-tabla">
                                    <button class="btn-editar" onclick="prepararAtencion(<?= $p['id_pedido'] ?>, '<?= e($p['estado']) ?>')">Atender</button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </main>

    <script>
        function prepararAtencion(id, estado) {
            document.getElementById('titulo-form').innerText = 'Atender Pedido #' + id;
            document.getElementById('id_pedido_input').value = id;
            document.getElementById('estado_input').value = estado;
            
            // Ocultar campos de registro nuevo y quitar obligatoriedad
            document.getElementById('grupo-cliente').style.display = 'none';
            document.getElementById('grupo-total').style.display = 'none';
            document.querySelector('select[name="id_cliente"]').required = false;
            document.querySelector('input[name="total_estimado"]').required = false;
            
            // Alternar botones
            document.getElementById('btn-submit').style.display = 'none';
            document.getElementById('btn-actualizar').style.display = 'inline-block';
            document.getElementById('btn-cancelar').style.display = 'inline-block';
            
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    </script>

    <footer>
        <section class="redes_sociales">
            <div class="redes"><img src="../imagenes/facebook.png" alt="FB"><a href="#">Facebook</a></div>
            <div class="redes"><img src="../imagenes/whatsapp.png" alt="WA"><a href="#">Whatsapp</a></div>
             <div class="redes">
                <img src="../imagenes/instagram.png" alt="IG"><a href="#">Instagram</a>
            </div>
        </section>
        <section class="contacto">
            <p>© 2026 Ventas Armas - Supervivencia</p>
        </section>
    </footer>
</body>
</html>