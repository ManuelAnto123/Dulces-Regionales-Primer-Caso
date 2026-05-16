<?php
session_start();
require_once __DIR__ . '/../controller/VentaController.php';
require_once __DIR__ . '/../controller/ClienteController.php';
require_once __DIR__ . '/../controller/ProductoController.php';

// Verificación de sesión
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

$ventaCtrl = new VentaController();
$clienteCtrl = new ClienteController();
$productoCtrl = new ProductoController();

// Procesar registro si viene por POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['registrar_venta'])) {
    $ventaCtrl->registrar($_POST);
}

$ventas = $ventaCtrl->listar();
$clientes = $clienteCtrl->listar();
$productos = $productoCtrl->listar(); // Asegúrate de que exista un controlador para productos y un método listar() que devuelva los productos con sus precios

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
                            <select name="id_cliente" id="id_cliente" required style="height: 40px; border: 1px solid #ddd; border-radius: 6px; padding: 0 10px;">
                                <option value="">-- Seleccione --</option>
                                <?php foreach($clientes as $c): ?>
                                    <option value="<?= $c['id_cliente'] ?>">
                                        <?= e($c['nombre']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="grupo-input">
                            <label>Seleccionar Producto *</label>
                            <select name="id_producto" id="id_producto" style="height: 40px; border: 1px solid #ddd; border-radius: 6px; padding: 0 10px;">
                                <option value="">-- Seleccione --</option>
                                <?php foreach($productos as $p): ?>
                                    <option value="<?= $p['id_producto'] ?>" data-precio="<?= $p['precio_venta'] ?>" data-nombre="<?= e($p['nombre_producto']) ?>">
                                        <?= e($p['nombre_producto']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="grupo-input">
                            <label>Cantidad *</label>
                            <input type="number" name="cantidad" id="cantidad" min="1" step="1" value="1" style="height: 40px;">
                        </div>

                        <div class="grupo-input">
                            <label>Agregar al detalle</label>
                            <button type="button" id="btnAgregarDetalle" class="btn-secundario" style="height: 40px; padding: 0 18px;">Agregar</button>
                        </div>

                        <div class="grupo-input" style="grid-column: 1 / -1;">
                            <label>Detalle de la venta</label>
                            <div style="border:1px solid #ddd; border-radius:8px; padding:10px;">
                                <table style="width:100%; border-collapse: collapse;">
                                    <thead>
                                        <tr>
                                            <th style="text-align:left; padding:6px;">Producto</th>
                                            <th style="padding:6px;">Cantidad</th>
                                            <th style="padding:6px;">Precio</th>
                                            <th style="padding:6px;">Subtotal</th>
                                            <th style="padding:6px;">Acción</th>
                                        </tr>
                                    </thead>
                                    <tbody id="detalleBody">
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <input type="hidden" name="productos" id="productos_hidden">

                        <div class="grupo-input">
                            <label>Total Pagado (S/.) *</label>
                            <input type="number" name="total_pagado" id="total_pagado" step="0.01" placeholder="0.00" readonly required>
                        </div>

<script>
    const idProductoSel = document.getElementById('id_producto');
    const cantidadInput = document.getElementById('cantidad');
    const totalPagadoInput = document.getElementById('total_pagado');
    const detalleBody = document.getElementById('detalleBody');
    const productosHidden = document.getElementById('productos_hidden');
    const btnAgregar = document.getElementById('btnAgregarDetalle');
    const formVenta = document.querySelector('.form-cliente');

    let detalle = []; // {id_producto, nombre, cantidad, precio}

    function calcularTotales() {
        const total = detalle.reduce((acc, it) => acc + (Number(it.cantidad) * Number(it.precio)), 0);
        totalPagadoInput.value = total.toFixed(2);
        productosHidden.value = JSON.stringify(detalle);
    }

    function renderDetalle() {
        detalleBody.innerHTML = '';
        detalle.forEach((it, idx) => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td style="padding:6px; text-align:left;">${it.nombre}</td>
                <td style="padding:6px;">${it.cantidad}</td>
                <td style="padding:6px;">S/. ${Number(it.precio).toFixed(2)}</td>
                <td style="padding:6px;"><strong>S/. ${(Number(it.cantidad) * Number(it.precio)).toFixed(2)}</strong></td>
                <td style="padding:6px;">
                    <button type="button" class="btn-eliminar" data-idx="${idx}">Quitar</button>
                </td>
            `;
            detalleBody.appendChild(tr);
        });

        detalleBody.querySelectorAll('button[data-idx]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const idx = Number(e.currentTarget.getAttribute('data-idx'));
                detalle.splice(idx, 1);
                renderDetalle();
                calcularTotales();
            });
        });
    }

    function agregarDetalle() {
        const opt = idProductoSel.options[idProductoSel.selectedIndex];
        const idProducto = Number(idProductoSel.value);
        const nombre = opt?.getAttribute('data-nombre') || opt?.text || '';
        const precio = Number(opt?.getAttribute('data-precio'));
        const cantidad = Number(cantidadInput.value || 0);

        if (!idProducto || !precio || !cantidad || cantidad <= 0) {
            alert('Selecciona un producto y cantidad válida');
            return;
        }

        detalle.push({ id_producto: idProducto, nombre, cantidad, precio });
        renderDetalle();
        calcularTotales();

        // reset cantidad
        cantidadInput.value = 1;
        idProductoSel.value = '';
    }

    formVenta.addEventListener('submit', (e) => {
        if (detalle.length === 0) {
            e.preventDefault();
            alert('Debe agregar al menos un producto a la tabla de detalles antes de finalizar la venta.');
        }
    });

    btnAgregar.addEventListener('click', agregarDetalle);
    renderDetalle();
    calcularTotales();
</script>
                    </div>

                    <div class="botones-cliente">
                        <button type="submit" name="registrar_venta" class="btn-principal">Finalizar Venta</button>
                        <button type="reset" class="btn-secundario" onclick="detalle=[]; renderDetalle(); calcularTotales();">Limpiar</button>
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
                                <th>Producto</th>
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
                                        <td><?php echo e($v['productos_resumen'] ?? 'Sin detalle'); ?></td>
                                        <td><strong>S/. <?php echo number_format($v['total_pagado'], 2); ?></strong></td>
                                        <td class="acciones-tabla">
                                            <a href="generar_ticket.php?id=<?php echo $v['id_venta']; ?>" target="_blank" class="btn-editar" style="text-decoration: none;">Ver Ticket</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="7" style="text-align:center;">No hay ventas registradas.</td></tr>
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