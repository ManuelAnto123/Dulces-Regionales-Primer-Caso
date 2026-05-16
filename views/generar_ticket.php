<?php
session_start();
require_once __DIR__ . '/../controller/VentaController.php';

if (!isset($_SESSION['usuario']) || !isset($_GET['id'])) {
    die("Acceso denegado o ID de venta no proporcionado.");
}

$ventaCtrl = new VentaController();
$datos = $ventaCtrl->obtenerTicket((int)$_GET['id']);

if (empty($datos)) {
    die("La venta solicitada no existe.");
}

$v = $datos['cabecera'];
$detalles = $datos['detalles'];

function e($str) { return htmlspecialchars($str, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ticket de Venta #<?php echo $v['id_venta']; ?></title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; width: 80mm; margin: 0 auto; padding: 10px; color: #000; }
        .text-center { text-align: center; }
        .header { margin-bottom: 10px; border-bottom: 1px dashed #000; padding-bottom: 10px; }
        .info-cliente { font-size: 12px; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; font-size: 12px; }
        th { border-bottom: 1px dashed #000; text-align: left; }
        .total { margin-top: 10px; border-top: 1px dashed #000; padding-top: 5px; text-align: right; font-weight: bold; }
        .footer { margin-top: 20px; font-size: 10px; }
        @media print { .no-print { display: none; } }
        .btn-print { background: #6c5ce7; color: #fff; padding: 10px; border: none; border-radius: 5px; cursor: pointer; width: 100%; margin-bottom: 20px; font-weight: bold; }
    </style>
</head>
<body>
    <button class="btn-print no-print" onclick="window.print()">🖨️ IMPRIMIR / DESCARGAR PDF</button>

    <div class="header text-center">
        <h2 style="margin: 0;">VENTAS ARMAS</h2>
        <p style="margin: 5px 0;">Pucallpa, Perú<br>RUC: 10XXXXXXXXX</p>
        <strong>TICKET DE VENTA #<?php echo str_pad($v['id_venta'], 6, '0', STR_PAD_LEFT); ?></strong>
    </div>

    <div class="info-cliente">
        Fecha: <?php echo date('d/m/Y H:i', strtotime($v['fecha'])); ?><br>
        Cliente: <?php echo e($v['cliente_nombre']); ?><br>
        DNI: <?php echo e($v['dni']); ?><br>
        Vendedor: <?php echo e($v['vendedor']); ?>
    </div>

    <table>
        <thead>
            <tr>
                <th>Cant</th>
                <th>Producto</th>
                <th>P.Unit</th>
                <th>Subt</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($detalles as $d): ?>
            <tr>
                <td><?php echo $d['cantidad_vendida']; ?></td>
                <td><?php echo e($d['nombre_producto']); ?></td>
                <td>S/.<?php echo number_format($d['precio_al_momento'], 2); ?></td>
                <td>S/.<?php echo number_format($d['cantidad_vendida'] * $d['precio_al_momento'], 2); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="total">
        TOTAL A PAGAR: S/. <?php echo number_format($v['total_pagado'], 2); ?>
    </div>

    <div class="footer text-center">
        <p>¡Gracias por su compra!<br>Conserve su ticket para cualquier reclamo.</p>
    </div>
</body>
</html>