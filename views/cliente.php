<?php

session_start();

require_once __DIR__ . '/../controller/AuthController.php';
require_once __DIR__ . '/../controller/ClienteController.php';

AuthController::verificarSesion();

/* =========================
   FUNCIÓN ESCAPE
========================= */
function e($valor): string
{
    return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
}

/* =========================
   CONTROLADOR
========================= */
$clienteController = new ClienteController();

/* =========================
   VARIABLES
========================= */
$mensaje = '';
$tipoMensaje = '';

$idCliente = '';
$nombre = '';
$apellido = '';
$correo = '';
$dni = '';
$telefono = '';
$direccion = '';
$edad = '';

$modoEditar = false;

/* =========================
   PROCESAR FORMULARIO
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $accion = $_POST['accion'] ?? '';

    /* REGISTRAR */
    if ($accion === 'registrar') {

        $resultado = $clienteController->registrar($_POST);

        $mensaje = $resultado['mensaje'];
        $tipoMensaje = $resultado['ok'] ? 'exito' : 'error';

        if (!$resultado['ok']) {

            $nombre = trim($_POST['txtNombre'] ?? '');
            $apellido = trim($_POST['txtApellido'] ?? '');
            $correo = trim($_POST['txtCorreo'] ?? '');
            $dni = trim($_POST['txtDni'] ?? '');
            $telefono = trim($_POST['txtTelefono'] ?? '');
            $direccion = trim($_POST['txtDireccion'] ?? '');
            $edad = trim($_POST['txtEdad'] ?? '');
        }
    }

    /* ACTUALIZAR */
    if ($accion === 'actualizar') {

        $resultado = $clienteController->actualizar($_POST);

        $mensaje = $resultado['mensaje'];
        $tipoMensaje = $resultado['ok'] ? 'exito' : 'error';

        if (!$resultado['ok']) {

            $modoEditar = true;

            $idCliente = trim($_POST['idCliente'] ?? '');
            $nombre = trim($_POST['txtNombre'] ?? '');
            $apellido = trim($_POST['txtApellido'] ?? '');
            $correo = trim($_POST['txtCorreo'] ?? '');
            $dni = trim($_POST['txtDni'] ?? '');
            $telefono = trim($_POST['txtTelefono'] ?? '');
            $direccion = trim($_POST['txtDireccion'] ?? '');
            $edad = trim($_POST['txtEdad'] ?? '');
        }
    }

    /* ELIMINAR */
    if ($accion === 'eliminar') {

        $idEliminar = (int)($_POST['idCliente'] ?? 0);

        $resultado = $clienteController->eliminar($idEliminar);

        $mensaje = $resultado['mensaje'];
        $tipoMensaje = $resultado['ok'] ? 'exito' : 'error';
    }
}

/* =========================
   EDITAR CLIENTE
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['editar'])) {

    $idEditar = (int)$_GET['editar'];

    $clienteEditar = $clienteController->obtenerPorId($idEditar);

    if ($clienteEditar) {

        $modoEditar = true;

        $idCliente = $clienteEditar['id_cliente'];
        $nombre = $clienteEditar['nombre'];
        $apellido = $clienteEditar['apellido'];
        $correo = $clienteEditar['correo'];
        $dni = $clienteEditar['dni'];
        $telefono = $clienteEditar['telefono'];
        $direccion = $clienteEditar['direccion'];
        $edad = $clienteEditar['edad'];

    } else {

        $mensaje = 'Cliente no encontrado';
        $tipoMensaje = 'error';
    }
}

/* =========================
   LISTAR CLIENTES
========================= */
$clientes = $clienteController->listar();

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <meta
        name="robots"
        content="index, follow"
    >

    <meta
        name="description"
        content="Software agenda, útil y fácil de usar"
    >

    <meta
        name="keywords"
        content="agenda, gratis, fácil, interactiva"
    >

    <meta
        name="author"
        content="GR TECH"
    >

    <link
        rel="stylesheet"
        href="../assetes/css/style_cliente.css"
    >

    <link
        rel="icon"
        href="../imagenes/icono2.ico"
    >

    <title>Agenda - Clientes</title>

</head>

<body>

<!-- =========================
     HEADER
========================= -->

<header>

    <section class="lineaSuperior">

        <div class="lineaSupIzquierda">

            <img
                src="../imagenes/logo2.png"
                alt="Logo institucional"
            >

            <h1>Agenda Digital</h1>

        </div>

        <div class="lineaSupDerecha">

            <a href="quienes.php">
                Quienes somos
            </a>

            <a href="contacto.php">
                Contacto
            </a>

        </div>

    </section>

    <section class="lineaInferior">

        <nav>

            <ul>

                <li>
                    <a href="home.php">Inicio</a>
                </li>

                <li>
                    <a href="cita.php">Citas</a>
                </li>

                <li>
                    <a href="#">Clientes</a>
                </li>

                <li>
                    <a href="logout.php">Cerrar Sesión</a>
                </li>

            </ul>

        </nav>

        <div class="buscar">

            <div class="cajaBuscar">

                <button type="button">
                    Buscar
                </button>

                <img
                    src="../imagenes/lupa.png"
                    alt="Buscar"
                    width="30"
                >

                <input
                    type="text"
                    id="txtBuscar"
                    placeholder="Buscar por cliente"
                >

            </div>

        </div>

    </section>

</header>

<!-- =========================
     MAIN
========================= -->

<main>

    <!-- MENU -->
    <section class="menuVertical">

        <ul>

            <li>
                <a href="home.php">Inicio</a>
            </li>

            <li>
                <a href="cita.php">Citas</a>
            </li>

            <li>
                <a href="reporte_cliente.php">Reportes</a>
            </li>

            <li>
                <a href="logout.php">Cerrar Sesión</a>
            </li>

        </ul>

    </section>

    <!-- CONTENIDO -->
    <section class="contenido">

        <div class="panel-clientes">

            <!-- ENCABEZADO -->
            <div class="encabezado-panel">

                <div>

                    <h1>

                        <?php
                        echo $modoEditar
                            ? 'Editar Cliente'
                            : 'Registro de Cliente';
                        ?>

                    </h1>

                    <p>

                        <?php
                        echo $modoEditar
                            ? 'Actualiza la información del cliente seleccionado'
                            : 'Registra y administra tus clientes';
                        ?>

                    </p>

                </div>

                <span class="usuario-activo">

                    <?php
                    echo e($_SESSION['usuario'] ?? 'Usuario');
                    ?>

                </span>

            </div>

            <!-- MENSAJE -->
            <?php if ($mensaje !== ''): ?>

                <div class="mensaje <?php echo e($tipoMensaje); ?>">

                    <?php echo e($mensaje); ?>

                </div>

            <?php endif; ?>

            <!-- FORMULARIO -->
            <form action="" method="post" class="form-cliente">

                <input
                    type="hidden"
                    name="accion"
                    value="<?php echo $modoEditar ? 'actualizar' : 'registrar'; ?>"
                >

                <input
                    type="hidden"
                    name="idCliente"
                    value="<?php echo e($idCliente); ?>"
                >

                <div class="grid-formulario">

                    <!-- NOMBRE -->
                    <div class="grupo-input">

                        <label for="txtNombre">
                            Nombre *
                        </label>

                        <input
                            type="text"
                            name="txtNombre"
                            id="txtNombre"
                            maxlength="30"
                            placeholder="Nombre"
                            value="<?php echo e($nombre); ?>"
                        >

                    </div>

                    <!-- APELLIDO -->
                    <div class="grupo-input">

                        <label for="txtApellido">
                            Apellido *
                        </label>

                        <input
                            type="text"
                            name="txtApellido"
                            id="txtApellido"
                            maxlength="50"
                            placeholder="Apellido"
                            value="<?php echo e($apellido); ?>"
                        >

                    </div>

                    <!-- CORREO -->
                    <div class="grupo-input">

                        <label for="txtCorreo">
                            Correo *
                        </label>

                        <input
                            type="email"
                            name="txtCorreo"
                            id="txtCorreo"
                            maxlength="80"
                            placeholder="correo@ejemplo.com"
                            value="<?php echo e($correo); ?>"
                        >

                    </div>

                    <!-- DNI -->
                    <div class="grupo-input">

                        <label for="txtDni">
                            DNI
                        </label>

                        <input
                            type="text"
                            name="txtDni"
                            id="txtDni"
                            maxlength="8"
                            placeholder="DNI"
                            value="<?php echo e($dni); ?>"
                        >

                    </div>

                    <!-- TELEFONO -->
                    <div class="grupo-input">

                        <label for="txtTelefono">
                            Teléfono *
                        </label>

                        <input
                            type="text"
                            name="txtTelefono"
                            id="txtTelefono"
                            maxlength="12"
                            placeholder="Teléfono"
                            value="<?php echo e($telefono); ?>"
                        >

                    </div>

                    <!-- DIRECCION -->
                    <div class="grupo-input">

                        <label for="txtDireccion">
                            Dirección
                        </label>

                        <input
                            type="text"
                            name="txtDireccion"
                            id="txtDireccion"
                            maxlength="90"
                            placeholder="Dirección"
                            value="<?php echo e($direccion); ?>"
                        >

                    </div>

                    <!-- EDAD -->
                    <div class="grupo-input">

                        <label for="txtEdad">
                            Edad
                        </label>

                        <input
                            type="number"
                            name="txtEdad"
                            id="txtEdad"
                            min="0"
                            max="120"
                            placeholder="Edad"
                            value="<?php echo e($edad); ?>"
                        >

                    </div>

                </div>

                <!-- BOTONES -->
                <div class="botones-cliente">

                    <button
                        type="submit"
                        class="btn-principal"
                    >

                        <?php
                        echo $modoEditar
                            ? 'Actualizar Cliente'
                            : 'Registrar Cliente';
                        ?>

                    </button>

                    <?php if ($modoEditar): ?>

                        <a
                            href="cliente.php"
                            class="btn-secundario"
                        >
                            Cancelar
                        </a>

                    <?php else: ?>

                        <button
                            type="reset"
                            class="btn-secundario"
                        >
                            Cancelar
                        </button>

                    <?php endif; ?>

                </div>

            </form>

            <!-- TABLA -->
            <div class="separador"></div>

            <div class="encabezado-tabla">

                <h2>Listado de Clientes</h2>

                <p>
                    Total registrados:
                    <?php echo count($clientes); ?>
                </p>

            </div>

            <div class="tabla-responsive">

                <table class="tabla-clientes">

                    <thead>

                        <tr>

                            <th>ID</th>
                            <th>Cliente</th>
                            <th>Correo</th>
                            <th>DNI</th>
                            <th>Teléfono</th>
                            <th>Dirección</th>
                            <th>Edad</th>
                            <th>Registro</th>
                            <th>Acciones</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php if (count($clientes) > 0): ?>

                            <?php foreach ($clientes as $cliente): ?>

                                <tr>

                                    <td>
                                        <?php echo e($cliente['id_cliente']); ?>
                                    </td>

                                    <td>

                                        <?php
                                        echo e(
                                            $cliente['nombre'] . ' ' .
                                            $cliente['apellido']
                                        );
                                        ?>

                                    </td>

                                    <td>
                                        <?php echo e($cliente['correo']); ?>
                                    </td>

                                    <td>
                                        <?php echo e($cliente['dni'] ?? '-'); ?>
                                    </td>

                                    <td>
                                        <?php echo e($cliente['telefono']); ?>
                                    </td>

                                    <td>
                                        <?php echo e($cliente['direccion'] ?? '-'); ?>
                                    </td>

                                    <td>
                                        <?php echo e($cliente['edad'] ?? '-'); ?>
                                    </td>

                                    <td>
                                        <?php echo e($cliente['fecha_reg'] ?? '-'); ?>
                                    </td>

                                    <td>

                                        <div class="acciones-tabla">

                                            <!-- EDITAR -->
                                            <a
                                                href="cliente.php?editar=<?php echo e($cliente['id_cliente']); ?>"
                                                class="btn-editar"
                                            >
                                                Editar
                                            </a>

                                            <!-- ELIMINAR -->
                                            <form
                                                action=""
                                                method="post"
                                                onsubmit="return confirm('¿Seguro que deseas eliminar este cliente?');"
                                            >

                                                <input
                                                    type="hidden"
                                                    name="accion"
                                                    value="eliminar"
                                                >

                                                <input
                                                    type="hidden"
                                                    name="idCliente"
                                                    value="<?php echo e($cliente['id_cliente']); ?>"
                                                >

                                                <button
                                                    type="submit"
                                                    class="btn-eliminar"
                                                >
                                                    Eliminar
                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>

                                <td
                                    colspan="9"
                                    class="sin-registros"
                                >

                                    No hay clientes registrados

                                </td>

                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </section>

</main>

<!-- =========================
     FOOTER
========================= -->

<footer>

    <section class="redes_sociales">

        <div class="redes">
            <img src="../imagenes/facebook.png" alt="">
            <a href="https://www.facebook.com">Facebook</a>
        </div>

        <div class="redes">
            <img src="../imagenes/whatsapp.png" alt="">
            <a href="https://www.whatsapp.com">Whatsapp</a>
        </div>

        <div class="redes">
            <img src="../imagenes/instagram.png" alt="">
            <a href="https://www.instagram.com">Instagram</a>
        </div>

        <div class="redes">
            <img src="../imagenes/youtube.png" alt="">
            <a href="https://www.youtube.com">Youtube</a>
        </div>

        <div class="redes">
            <img src="../imagenes/x.png" alt="">
            <a href="https://www.x.com">X</a>
        </div>

        <div class="redes">
            <img src="../imagenes/tiktok.png" alt="">
            <a href="https://www.tiktok.com">TikTok</a>
        </div>

    </section>

    <section class="contacto">

        <a href="contacto.php">
            Contacto
        </a>

        <a href="quienes.php">
            Quienes Somos
        </a>

        <a href="cliente.php">
            Nuestros Clientes
        </a>

    </section>

</footer>

</body>
</html>