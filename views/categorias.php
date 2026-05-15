<?php
session_start();
require_once __DIR__ . '/../controller/AuthController.php';
require_once __DIR__ . '/../controller/CategoriaController.php';

// Verificamos sesión (Asumiendo que tienes este método como en cliente.php)
AuthController::verificarSesion();

$controller = new CategoriaController();
$mensaje = '';
$tipoMensaje = '';

// Procesamiento de acciones
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    $id = (int)($_POST['id'] ?? 0);
    $nombre = trim($_POST['nombre'] ?? '');

    if ($accion === 'crear') {
        $res = $controller->crear($nombre);
        // Ajusta esto según lo que retorne tu controlador (si retorna array u objeto)
        header('Location: categorias.php');
        exit;
    } elseif ($accion === 'actualizar') {
        $controller->actualizar($id, $nombre);
        header('Location: categorias.php');
        exit;
    } elseif ($accion === 'eliminar') {
        $controller->eliminar($id);
        header('Location: categorias.php');
        exit;
    }
}

$categorias = $controller->listar();

function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assetes/css/style_cliente.css"> 
    <link rel="icon" href="../imagenes/iconos.ico">
    <title>Doña Solina - Categorías</title>
</head>
<body>
    <header>
        <section class="lineaSuperior">
            <div class="lineaSupIzquierda">
                <img src="../imagenes/arma.png" alt="Logo">
                <h1>Doña Solina</h1>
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
                    <li><a href="categorias.php">Categorías</a></li>
                </ul>
            </nav>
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
                <li><a href="categorias.php">Categorías</a></li>
                <li><a href="ventas.php">Gestión de Ventas</a></li>
            </ul>
        </section>

        <section class="contenido">
            <div class="panel-clientes"> 
                <div class="encabezado-panel">
                    <div>
                        <h1 id="titulo-form">Gestión de Categorías</h1>
                        <p id="subtitulo-form">Completa el formulario para registrar o editar</p>
                    </div>
                    <span class="usuario-activo"><?php echo e($_SESSION['usuario'] ?? 'Admin'); ?></span>
                </div>

                <form method="POST" class="form-cliente"> <input type="hidden" name="id" id="id_input">
                    <input type="hidden" name="accion" id="accion_input" value="crear">
                    
                    <div class="grid-formulario">
                        <div class="grupo-input">
                            <label>Nombre de la Categoría *</label>
                            <input type="text" name="nombre" id="nombre_input" placeholder="Ej: Dulces de Selva" required>
                        </div>
                    </div>

                    <div class="botones-cliente">
                        <button type="submit" id="btn-submit" class="btn-principal">Crear Categoría</button>
                        <a href="categorias.php" class="btn-secundario">Cancelar</a>
                    </div>
                </form>

                <div class="separador"></div>

                <div class="encabezado-tabla">
                    <h2>Listado de Categorías (<?php echo count($categorias); ?>)</h2>
                </div>

                <div class="tabla-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th style="width: 200px;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($categorias)): ?>
                                <?php foreach ($categorias as $cat): ?>
                                    <tr>
                                        <td><?php echo e($cat['id_categoria']); ?></td>
                                        <td><?php echo e($cat['nombre_categoria']); ?></td>
                                        <td class="acciones-tabla">
                                            <button type="button" class="btn-editar" 
                                                    onclick="prepararEdicion(<?php echo $cat['id_categoria']; ?>, '<?php echo e($cat['nombre_categoria']); ?>')">
                                                Editar
                                            </button>
                                            <form method="POST" style="display:inline;" onsubmit="return confirm('¿Eliminar esta categoría?');">
                                                <input type="hidden" name="id" value="<?php echo $cat['id_categoria']; ?>">
                                                <input type="hidden" name="accion" value="eliminar">
                                                <button type="submit" class="btn-eliminar">Eliminar</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="3" style="text-align:center;">No hay categorías registradas.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </main>

    <script>
        function prepararEdicion(id, nombre) {
            // Cambiamos textos para que el usuario sepa que está editando
            document.getElementById('titulo-form').innerText = 'Editar Categoría';
            document.getElementById('subtitulo-form').innerText = 'Modifica el nombre de la categoría seleccionada';
            document.getElementById('btn-submit').innerText = 'Guardar Cambios';
            
            // Llenamos los inputs
            document.getElementById('id_input').value = id;
            document.getElementById('nombre_input').value = nombre;
            document.getElementById('accion_input').value = 'actualizar';
            
            // Hacemos scroll hacia arriba para que el usuario vea el formulario
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    </script>

    <footer>
        <section class="redes_sociales">
            <div class="redes"><img src="../imagenes/facebook.png" alt="FB"><a href="#">Facebook</a></div>
            <div class="redes"><img src="../imagenes/whatsapp.png" alt="WA"><a href="#">Whatsapp</a></div>
            <div class="redes"><img src="../imagenes/instagram.png" alt="IG"><a href="#">Instagram</a></div>
        </section>
        <section class="contacto">
            <p>© 2026 Doña Solina - Dulces Regionales</p>
        </section>
    </footer>
</body>
</html>