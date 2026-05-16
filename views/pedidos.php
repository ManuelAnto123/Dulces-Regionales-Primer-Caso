<?php
session_start();
require_once __DIR__ . '/../controller/PedidosController.php';
require_once __DIR__ . '/../controller/ClienteController.php';

$pedidoCtrl = new PedidosController();
$clienteCtrl = new ClienteController();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['registrar_pedido'])) {
    $pedidoCtrl->guardarPedido($_POST);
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
                    <h1>Nuevo Pedido (Web)</h1>
                </div>

                <form method="POST" class="form-cliente">
                    <div class="grid-formulario">
                        <div class="grupo-input">
                            <label>Cliente *</label>
                            <select name="id_cliente" required>
                                <?php foreach($clientes as $c): ?>
                                    <option value="<?= $c['id_cliente'] ?>"><?= e($c['nombre']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="grupo-input">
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
                            <label>Estado</label>
                            <select name="estado">
                                <option value="Pendiente">Pendiente</option>
                                <option value="En Proceso">En Proceso</option>
                            </select>
                        </div>
                    </div>
                    <div class="botones-cliente">
                        <button type="submit" name="registrar_pedido" class="btn-principal">Registrar Pedido</button>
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
                                <td>S/. <?= number_format($p['total_estimado'], 2) ?></td>
                                <td><?= e($p['metodo_pago']) ?></td>
                                <td><span class="usuario-activo"><?= e($p['estado']) ?></span></td>
                                <td class="acciones-tabla">
                                    <button class="btn-editar">Atender</button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </main>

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