<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../controller/AuthController.php';
require_once __DIR__ . '/../controller/VentaController.php';
require_once __DIR__ . '/../controller/PedidosController.php';
require_once __DIR__ . '/../controller/ClienteController.php';
require_once __DIR__ . '/../controller/ProductoController.php';
require_once __DIR__ . '/../controller/ReportesController.php';

// Esto verifica que el usuario realmente pasó por el login
AuthController::verificarSesion();

$ventaCtrl = new VentaController();
$pedidoCtrl = new PedidosController();
$clienteCtrl = new ClienteController();
$productoCtrl = new ProductoController();
$reporteCtrl = new ReportesController();

$resumen = $reporteCtrl->generarResumen();
$totalVentas = count($ventaCtrl->listar());
$totalPedidos = count($pedidoCtrl->listar());
$totalClientes = count($clienteCtrl->listar());
$totalProductos = count($productoCtrl->listar());
$ultimosPedidos = array_slice($pedidoCtrl->listar(), 0, 5);

function e($str) { return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="Sistema de gestión para Ventas Armas y Supervivencia">
<meta name="author" content="Manuel Garay - Ventas Armas">

    <link rel="stylesheet" href="../assetes/css/style_home.css">
    <link rel="icon" href="../imagenes/iconos.ico">
    <style>
        .dashboard-container {
            width: 100%;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            display: flex;
            align-items: center;
            gap: 15px;
            transition: transform 0.3s ease;
            border-left: 5px solid #6c5ce7;
        }
        .stat-card:hover { transform: translateY(-5px); }
        .stat-icon {
            font-size: 2.2rem;
            background: #f0f2f5;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
        }
        .stat-info h3 {
            font-size: 0.85rem;
            color: #7f8c8d;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .stat-info p {
            font-size: 1.6rem;
            font-weight: 800;
            margin: 5px 0 0 0;
            color: #2d3436;
        }
        .stat-card.money { border-left-color: #2ecc71; }
        .stat-card.orders { border-left-color: #f1c40f; }
        .stat-card.clients { border-left-color: #3498db; }
        .stat-card.inventory { border-left-color: #e67e22; }

        .recent-activity {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }
        .recent-activity h2 {
            font-size: 1.2rem;
            color: #2d3436;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .recent-table {
            width: 100%;
            border-collapse: collapse;
        }
        .recent-table th {
            text-align: left;
            padding: 12px;
            border-bottom: 2px solid #f0f2f5;
            color: #7f8c8d;
            font-size: 0.85rem;
        }
        .recent-table td {
            padding: 12px;
            border-bottom: 1px solid #f0f2f5;
            font-size: 0.9rem;
            color: #2d3436;
        }
        .badge-status {
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: bold;
            background: #dfe6e9;
        }
    </style>
<title>Ventas Armas - Home</title>
</head>
<body>
    <header>
        <section class="lineaSuperior">
            <div class="lineaSupIzquierda">
<img src="../imagenes/arma.png" alt="Logo Ventas Armas">
<h1>Ventas Armas</h1>
            </div>
            <div class="lineaSupDerecha">
                <span>Bienvenido, <strong><?php echo $_SESSION['usuario']; ?></strong></span>
                <a href="logout.php">Cerrar Sesión</a>
            </div>
        </section>
        <section class="lineaInferior">
            <nav>
                <ul>
                    <li><a href="home.php">Inicio</a></li>
                    <li><a href="pedidos.php">Pedidos</a></li>
                    <li><a href="producto.php">Productos</a></li>
                    <li><a href="cliente.php">Clientes</a></li>
                </ul>
            </nav>
            <div class="buscar">
                <div class="cajaBuscar">
                    <button>Buscar</button>
                    <img src="../imagenes/lupa.png" alt="icono de buscar">
                    <input type="text" name="txtBuscar" id="txtBuscar" placeholder="Buscar producto o pedido...">
                </div>
            </div>
        </section>
    </header>

    <main>
        <section class="menu_vertical">
            <ul>
                <li><a href="home.php">Dashboard</a></li>
                <li><a href="pedidos.php">Gestión de Pedidos</a></li>
                <li><a href="producto.php">Inventario Productos</a></li>
                <li><a href="cliente.php">Registro Clientes</a></li>
                <li><a href="reportes.php">Reportes de Venta</a></li>
                <li><a href="categorias.php">Gestión de Categorías</a></li>
                <li><a href="ventas.php">Gestión de Ventas</a></li>

            </ul>
        </section>

        <section class="contenido">
            <div class="dashboard-container">
                <div class="stats-grid">
                    <div class="stat-card money">
                        <div class="stat-icon">💰</div>
                        <div class="stat-info">
                            <h3>Total Recaudado</h3>
                            <p>S/. <?php echo number_format($resumen['total_dinero'], 2); ?></p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">🛒</div>
                        <div class="stat-info">
                            <h3>Ventas en Tienda</h3>
                            <p><?php echo $totalVentas; ?></p>
                        </div>
                    </div>
                    <div class="stat-card orders">
                        <div class="stat-icon">📦</div>
                        <div class="stat-info">
                            <h3>Pedidos Web</h3>
                            <p><?php echo $totalPedidos; ?></p>
                        </div>
                    </div>
                    <div class="stat-card clients">
                        <div class="stat-icon">👥</div>
                        <div class="stat-info">
                            <h3>Clientes</h3>
                            <p><?php echo $totalClientes; ?></p>
                        </div>
                    </div>
                    <div class="stat-card inventory">
                        <div class="stat-icon">🔫</div>
                        <div class="stat-info">
                            <h3>Productos</h3>
                            <p><?php echo $totalProductos; ?></p>
                        </div>
                    </div>
                </div>

                <div class="recent-activity">
                    <h2><span>📦</span> Últimos Pedidos Recibidos</h2>
                    <div style="overflow-x: auto;">
                        <table class="recent-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Cliente</th>
                                    <th>Producto</th>
                                    <th>Total</th>
                                    <th>Estado</th>
                                    <th>Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($ultimosPedidos as $up): ?>
                                <tr>
                                    <td>#<?php echo $up['id_pedido']; ?></td>
                                    <td><?php echo e($up['cliente_nombre']); ?></td>
                                    <td><?php echo e($up['nombre_producto'] ?? 'Varios'); ?></td>
                                    <td><strong>S/. <?php echo number_format($up['total_estimado'], 2); ?></strong></td>
                                    <td><span class="badge-status"><?php echo e($up['estado']); ?></span></td>
                                    <td><a href="pedidos.php" style="color: var(--color-primario); font-weight: bold; text-decoration: none; font-size: 0.8rem;">Gestionar</a></td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if(empty($ultimosPedidos)): ?>
                                <tr><td colspan="6" style="text-align: center; padding: 20px; color: #999;">No hay pedidos recientes.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <section class="redes_sociales">
            <div class="redes">
                <img src="../imagenes/facebook.png" alt="FB"><a href="#">Facebook</a>
            </div>
            <div class="redes">
                <img src="../imagenes/whatsapp.png" alt="WA"><a href="#">Whatsapp</a>
            </div>
            <div class="redes">
                <img src="../imagenes/instagram.png" alt="IG"><a href="#">Instagram</a>
            </div>
        </section>
        <section class="contacto">
<p>© 2026 Ventas Armas - Supervivencia</p>
            <a href="quienes.php">Nuestra Historia</a>
            <a href="contacto.php">Soporte Técnico</a>
        </section>
    </footer>
</body>
</html>