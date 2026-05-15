<?php
session_start();
require_once __DIR__ . '/../controller/VentaController.php';
require_once __DIR__ . '/../controller/ClienteController.php';

// Verificación de sesión
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

$ventaCtrl = new VentaController();
$clienteCtrl = new ClienteController();

// Procesar registro si viene por POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['registrar_venta'])) {
    $ventaCtrl->registrar($_POST);
}

$ventas = $ventaCtrl->listar();
$clientes = $clienteCtrl->listar();

function e($str) { return htmlspecialchars($str, ENT_QUOTES, 'UTF-8'); }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assetes/css/style_cliente.css">
    <link rel="icon" href="../imagenes/iconos.ico">
    <title>Ventas Armas - Tienda</title>
</head>
<body>
    <header>
        <section class="lineaSuperior">
            <div class="lineaSupIzquierda">
                <img src="../imagenes/arma.png" alt="Logo">
                <h1>Ventas Armas</h1>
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
                    <li><a href="pedidos.php">Pedidos</a></li>
                    <li><a href="producto.php">Productos</a></li>
                    <li><a href="cliente.php">Clientes</a></li>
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
                    <div>
                        <h1>Venta Presencial (Tienda)</h1>
                        <p>Registro de transacciones directas en caja</p>
                    </div>
                    <span class="usuario-activo"><?php echo e($_SESSION['usuario']); ?></span>
                </div>

                <form method="POST" class="form-cliente">
                    <div class="grid-formulario">
                        <div class="grupo-input">
                            <label>Seleccionar Cliente *</label>
                            <select name="id_cliente" required style="height: 40px; border: 1px solid #ddd; border-radius: 6px; padding: 0 10px;">
                                <option value="">-- Seleccione --</option>
                                <?php foreach($clientes as $c): ?>
                                    <option value="<?= $c['id_cliente'] ?>"><?= e($c['nombre']) ?> (<?= e($c['dni']) ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="grupo-input">
                            <label>Total Pagado (S/.) *</label>
                            <input type="number" name="total_pagado" step="0.01" placeholder="0.00" required>
                        </div>
                    </div>

                    <div class="botones-cliente">
                        <button type="submit" name="registrar_venta" class="btn-principal">Finalizar Venta</button>
                        <button type="reset" class="btn-secundario">Limpiar</button>
                    </div>
                </form>

                <div class="separador"></div>

                <div class="encabezado-tabla">
                    <h2>Historial de Ventas en Tienda</h2>
                </div>

                <div class="tabla-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Fecha y Hora</th>
                                <th>Cliente</th>
                                <th>Vendedor</th>
                                <th>Total Pagado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($ventas)): ?>
                                <?php foreach ($ventas as $v): ?>
                                    <tr>
                                        <td><?php echo e($v['id_venta']); ?></td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($v['fecha'])); ?></td>
                                        <td><?php echo e($v['cliente_nombre']); ?></td>
                                        <td><span class="usuario-activo" style="background: var(--color-primario); font-size: 11px;">
                                            <?php echo e($v['vendedor']); ?>
                                        </span></td>
                                        <td><strong>S/. <?php echo number_format($v['total_pagado'], 2); ?></strong></td>
                                        <td class="acciones-tabla">
                                            <button class="btn-editar">Ver Ticket</button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="6" style="text-align:center;">No hay ventas registradas.</td></tr>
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
            <p style="font-size: 10px; color: #999;">Pucallpa, Perú | Soporte Técnico</p>
        </section>
    </footer>
</body>
</html>