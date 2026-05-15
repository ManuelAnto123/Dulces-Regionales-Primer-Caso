<?php
session_start();
require_once __DIR__ . '/../controller/AuthController.php';
require_once __DIR__ . '/../controller/ProductoController.php';

AuthController::verificarSesion();

function e($valor): string {
    return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
}

$productoController = new ProductoController();
$mensaje = '';
$tipoMensaje = '';

// Campos del CRUD para productos (ventas_armas_supervivencia.productos)
$idProducto = '';
$nombre = '';
$idCategoria = '';
$marca = '';
$precio = '';
$stock = '';
$modoEditar = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'registrar') {
        $resultado = $productoController->registrar($_POST);
        $mensaje = $resultado['mensaje'];
        $tipoMensaje = $resultado['ok'] ? 'exito' : 'error';
        if (!$resultado['ok']) {
            $nombre = trim($_POST['txtNombre'] ?? '');
            $idCategoria = trim($_POST['idCategoria'] ?? '');
            $marca = trim($_POST['txtMarca'] ?? '');
            $precio = trim($_POST['txtPrecio'] ?? '');
            $stock = trim($_POST['txtStock'] ?? '');
        }
    }

    if ($accion === 'actualizar') {
        $resultado = $productoController->actualizar($_POST);
        $mensaje = $resultado['mensaje'];
        $tipoMensaje = $resultado['ok'] ? 'exito' : 'error';
        if (!$resultado['ok']) {
            $modoEditar = true;
            $idProducto = trim($_POST['idProducto'] ?? '');
            $nombre = trim($_POST['txtNombre'] ?? '');
            $idCategoria = trim($_POST['idCategoria'] ?? '');
            $marca = trim($_POST['txtMarca'] ?? '');
            $precio = trim($_POST['txtPrecio'] ?? '');
            $stock = trim($_POST['txtStock'] ?? '');
        }
    }

    if ($accion === 'eliminar') {
        $idEliminar = (int)($_POST['idProducto'] ?? 0);
        $resultado = $productoController->eliminar($idEliminar);
        $mensaje = $resultado['mensaje'];
        $tipoMensaje = $resultado['ok'] ? 'exito' : 'error';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['editar'])) {
    $idEditar = (int)$_GET['editar'];
    $p = $productoController->obtenerPorId($idEditar);
    if ($p) {
        $modoEditar = true;
        $idProducto = (int)$p['id_producto'];
        $nombre = $p['nombre_producto'];
        $idCategoria = (string)$p['id_categoria'];
        $marca = $p['marca'] ?? '';
        $precio = $p['precio_venta'];
        $stock = $p['stock_actual'];
    }
}

// Cargar categorías para mostrar en el formulario (SELECT)
require_once __DIR__ . '/../controller/CategoriaController.php';
$categoriaController = new CategoriaController();
$categorias = $categoriaController->listar();

$productos = $productoController->listar();

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="Sistema de gestión para armas y equipos de supervivencia">
    <meta name="author" content="Ventas Armas">

    <link rel="stylesheet" href="../assetes/css/style_producto.css">
    <link rel="icon" href="../imagenes/iconos.ico">
    <title>Inventario - Productos</title>
</head>
<body>
<header>
    <section class="lineaSuperior">
        <div class="lineaSupIzquierda">
            <img src="../imagenes/arma.png" alt="Logo">
            <h1>Ventas Armas</h1>
        </div>
        <div class="lineaSupDerecha">
            <span>Bienvenido, <strong><?php echo e($_SESSION['usuario'] ?? 'Admin'); ?></strong></span>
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
                <div>
                    <h1><?php echo $modoEditar ? 'Editar Producto' : 'Registro de Producto'; ?></h1>
                    <p><?php echo $modoEditar ? 'Actualiza los datos del producto' : 'Completa el formulario para registrar'; ?></p>
                </div>
                <span class="usuario-activo"><?php echo e($_SESSION['usuario'] ?? 'Admin'); ?></span>
            </div>

            <?php if ($mensaje !== ''): ?>
                <div class="mensaje <?php echo e($tipoMensaje); ?>"><?php echo e($mensaje); ?></div>
            <?php endif; ?>

            <form action="" method="post" class="form-cliente">
                <input type="hidden" name="accion" value="<?php echo $modoEditar ? 'actualizar' : 'registrar'; ?>">
                <input type="hidden" name="idProducto" value="<?php echo e($idProducto); ?>">

                <div class="grid-formulario">
                    <div class="grupo-input">
                        <label>Nombre Producto *</label>
                        <input type="text" name="txtNombre" value="<?php echo e($nombre); ?>" required>
                    </div>

                    <div class="grupo-input">
                        <label>Categoría *</label>
                        <select name="idCategoria" required>
                            <option value="">-- Seleccionar --</option>
                            <?php foreach ($categorias as $cat): ?>
                                <option value="<?php echo e($cat['id_categoria']); ?>" <?php echo ((string)$idCategoria === (string)$cat['id_categoria']) ? 'selected' : ''; ?> >
                                    <?php echo e($cat['nombre_categoria']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>


                    <div class="grupo-input">
                        <label>Marca</label>
                        <input type="text" name="txtMarca" value="<?php echo e($marca); ?>">
                    </div>

                    <div class="grupo-input">
                        <label>Precio *</label>
                        <input type="number" step="0.01" name="txtPrecio" value="<?php echo e($precio); ?>" required>
                    </div>

                    <div class="grupo-input">
                        <label>Stock *</label>
                        <input type="number" name="txtStock" value="<?php echo e($stock); ?>" required>
                    </div>
                </div>

                <div class="botones-cliente">
                    <button type="submit" class="btn-principal"><?php echo $modoEditar ? 'Guardar Cambios' : 'Registrar'; ?></button>
                    <a href="producto.php" class="btn-secundario">Cancelar</a>
                </div>
            </form>

            <div class="separador"></div>

            <div class="encabezado-tabla">
                <h2>Listado de Productos (<?php echo count($productos); ?>)</h2>
            </div>

            <div class="tabla-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Producto</th>
                            <th>Categoría</th>
                            <th>Marca</th>
                            <th>Precio</th>
                            <th>Stock</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($productos) > 0): ?>
                            <?php foreach ($productos as $p): ?>
                                <tr>
                                    <td><?php echo e($p['id_producto']); ?></td>
                                    <td><?php echo e($p['nombre_producto']); ?></td>
                                    <td><?php echo e($p['nombre_categoria'] ?? $p['id_categoria']); ?></td>
                                    <td><?php echo e($p['marca'] ?? ''); ?></td>
                                    <td>S/. <?php echo e(number_format((float)($p['precio_venta'] ?? 0), 2)); ?></td>
                                    <td><?php echo e($p['stock_actual'] ?? 0); ?></td>
                                    <td class="acciones-tabla">
                                        <a href="producto.php?editar=<?php echo e($p['id_producto']); ?>" class="btn-editar">Editar</a>
                                        <form action="" method="post" style="display:inline;" onsubmit="return confirm('¿Eliminar producto?');">
                                            <input type="hidden" name="accion" value="eliminar">
                                            <input type="hidden" name="idProducto" value="<?php echo e($p['id_producto']); ?>">
                                            <button type="submit" class="btn-eliminar">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" style="text-align:center;">No hay registros de productos.</td>
                            </tr>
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
            <img src="../imagenes/Instagram.png" alt="IG"><a href="#">Instagram</a>
        </div>
    </section>
    <section class="contacto">
        <p>© <?php echo date('Y'); ?> Ventas Armas - Supervivencia</p>
        <a href="quienes.php">Nuestra Historia</a>
        <a href="contacto.php">Soporte Técnico</a>
    </section>
</footer>
</body>
</html>

