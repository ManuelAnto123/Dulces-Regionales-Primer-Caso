<?php
session_start();
require_once __DIR__ . '/../controller/AuthController.php';
require_once __DIR__ . '/../controller/PedidosController.php'; // Con S
require_once __DIR__ . '/../controller/ClienteController.php';
require_once __DIR__ . '/../controller/ProductoController.php';

AuthController::verificarSesion();
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

// Instancias corregidas
$pedidoCtrl = new PedidosController(); 
$clienteCtrl = new ClienteController();
$productoCtrl = new ProductoController();

$mensaje = ''; $tipoMensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    if ($accion === 'registrar') {
        $res = $pedidoCtrl->registrar($_POST);
        $mensaje = $res['mensaje']; $tipoMensaje = $res['ok'] ? 'exito' : 'error';
    }
    if ($accion === 'eliminar') {
        $res = $pedidoCtrl->eliminar($_POST['idPedido']);
        $mensaje = $res['mensaje']; $tipoMensaje = $res['ok'] ? 'exito' : 'error';
    }
}

$pedidos = $pedidoCtrl->listar();
$clientes = $clienteCtrl->listar();
$productos = $productoCtrl->listar();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sistema de gestión para Dulces Regionales Doña Solina">
    <meta name="author" content="Manuel Garay - Doña Solina">

    <link rel="stylesheet" href="../assetes/css/style_cliente.css">
    <link rel="icon" href="../imagenes/icono.ico">
    <title>Doña Solina - Home</title>
</head>
<body>
    <header>
        <section class="lineaSuperior">
            <div class="lineaSupIzquierda">
                <img src="../imagenes/logo.png" alt="Logo Doña Solina">
                <h1>Doña Solina</h1>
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
                <li><a href="producto.php">Inventario Dulces</a></li>
                <li><a href="cliente.php">Registro Clientes</a></li>
                <li><a href="reportes.php">Reportes de Venta</a></li>
            </ul>
        </section>

        <section class="contenido">
            <div class="panel-clientes">
                <div class="encabezado-panel">
                    <h1>Gestión de Pedidos</h1>
                </div>

                <?php if ($mensaje): ?>
                    <div class="mensaje <?php echo $tipoMensaje; ?>"><?php echo $mensaje; ?></div>
                <?php endif; ?>

                <form action="" method="post" class="form-cliente">
                    <input type="hidden" name="accion" value="registrar">
                    
                    <div class="grid-formulario">
                        <div class="grupo-input">
                            <label>Seleccionar Cliente *</label>
                            <select name="txtCliente" required>
                                <option value="">--- Seleccione ---</option>
                                <?php foreach($clientes as $c): ?>
                                    <option value="<?php echo $c['id_cliente']; ?>"><?php echo $c['nombre']." ".$c['apellido']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="grupo-input">
                            <label>Producto Regional *</label>
                            <select name="txtProducto" required>
                                <option value="">--- Seleccione ---</option>
                                <?php foreach($productos as $p): ?>
                                    <option value="<?php echo $p['id_producto']; ?>"><?php echo $p['nombre_producto']." (S/.".$p['precio'].")"; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="grupo-input">
                            <label>Cantidad *</label>
                            <input type="number" name="txtCantidad" min="1" required>
                        </div>
                        <div class="grupo-input">
                            <label>Estado</label>
                            <select name="txtEstado">
                                <option value="Pendiente">Pendiente</option>
                                <option value="Pagado">Pagado</option>
                                <option value="Enviado">Enviado</option>
                            </select>
                        </div>
                    </div>

                    <div class="botones-cliente">
                        <button type="submit" class="btn-principal">Registrar Pedido</button>
                    </div>
                </form>

                <div class="separador"></div>

                <div class="tabla-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Cliente</th>
                                <th>Producto</th>
                                <th>Cant.</th>
                                <th>Total</th>
                                <th>Estado</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pedidos as $ped): ?>
                                <tr>
                                    <td><?php echo date('d/m/Y', strtotime($ped['fecha_pedido'])); ?></td>
                                    <td><?php echo e($ped['cliente_nom']." ".$ped['cliente_ape']); ?></td>
                                    <td><?php echo e($ped['nombre_producto']); ?></td>
                                    <td><?php echo $ped['cantidad']; ?></td>
                                    <td><strong>S/. <?php echo number_format($ped['total'], 2); ?></strong></td>
                                    <td><?php echo $ped['estado_pedido']; ?></td>
                                    <td>
                                        <form action="" method="post" onsubmit="return confirm('¿Eliminar pedido?');">
                                            <input type="hidden" name="accion" value="eliminar">
                                            <input type="hidden" name="idPedido" value="<?php echo $ped['id_pedido']; ?>">
                                            <button type="submit" class="btn-eliminar">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </main>
</body>
</html>