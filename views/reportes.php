<?php
session_start();
require_once __DIR__ . '/../controller/AuthController.php';
require_once __DIR__ . '/../controller/ReportesController.php';

AuthController::verificarSesion();

$reporteCtrl = new ReportesController();
$resumen = $reporteCtrl->generarResumen();

// Fechas para el filtro
$desde = $_POST['desde'] ?? date('Y-m-d');
$hasta = $_POST['hasta'] ?? date('Y-m-d');
$ventasFiltradas = $reporteCtrl->filtrarVentas($desde, $hasta);

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="Sistema de gestión para Ventas Armas y Supervivencia">
<meta name="author" content="Manuel Garay - Ventas Armas">

    <link rel="stylesheet" href="../assetes/css/style_reportes.css">
    <link rel="icon" href="../imagenes/icono.ico">
<title>Ventas Armas - Reportes</title>
</head>
<body>
    <header>
        <section class="lineaSuperior">
            <div class="lineaSupIzquierda">
                <img src="../imagenes/arma.png" alt="Logo Doña Solina">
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
                    <h1>Análisis de Ventas</h1>
                </div>

                <div class="grid-formulario" style="margin-bottom: 20px;">
                    <div class="grupo-input" style="background: #f8f9ff; padding: 20px; border-radius: 8px; border-left: 5px solid #6f42c1;">
                        <h3 style="color: #6f42c1; margin-bottom: 10px;">Ingresos Totales</h3>
                        <p style="font-size: 28px; font-weight: bold; color: #333;">S/. <?php echo number_format($resumen['total_dinero'], 2); ?></p>
                    </div>
                </div>

                <div class="separador"></div>

                <h2>Top 5 Productos más Vendidos</h2>
                <div class="tabla-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Cantidad</th>
                                <th>Total Generado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($resumen['mas_vendidos'] as $prod): ?>
                            <tr>
                                <td><?php echo e($prod['nombre_producto']); ?></td>
                                <td><?php echo $prod['cantidad_total']; ?> und.</td>
                                <td><strong>S/. <?php echo number_format($prod['dinero_generado'], 2); ?></strong></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="separador" style="margin-top: 40px;"></div>

                <h2>Filtrar Ventas por Fecha</h2>
                <form action="" method="post" class="form-cliente">
                    <div class="grid-formulario">
                        <div class="grupo-input">
                            <label>Desde:</label>
                            <input type="date" name="desde" value="<?php echo $desde; ?>">
                        </div>
                        <div class="grupo-input">
                            <label>Hasta:</label>
                            <input type="date" name="hasta" value="<?php echo $hasta; ?>">
                        </div>
                        <div class="botones-cliente" style="align-self: flex-end;">
                            <button type="submit" class="btn-principal">Filtrar</button>
                        </div>
                    </div>
                </form>

                <div class="tabla-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Fecha y Hora</th>
                                <th>Cliente</th>
                                <th>Monto</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($ventasFiltradas)): ?>
                                <?php foreach ($ventasFiltradas as $v): ?>
                                <tr>
                                    <td><?php echo date('d/m/Y H:i', strtotime($v['fecha_pedido'] ?? 'now')); ?></td>
                                    <td><?php echo e($v['nombre']); ?></td>
                                    <td>S/. <?php echo number_format($v['total_estimado'] ?? 0, 2); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="3" style="text-align: center;">No se encontraron ventas en este rango.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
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