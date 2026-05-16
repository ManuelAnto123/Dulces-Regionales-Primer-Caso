<?php
require_once __DIR__ . '/../config/Database.php';

class Reportes {
    private $db;

    public function __construct() {
        $this->db = (new Database())->conectar();
    }

    // Obtener el total de dinero recaudado
    public function obtenerVentasTotales() {
        $sql = "SELECT COALESCE(SUM(dv.cantidad_vendida * dv.precio_al_momento),0) as gran_total
                FROM detalle_ventas dv";
        $res = $this->db->query($sql)->fetch(PDO::FETCH_ASSOC);
        return $res['gran_total'] ?? 0;
    }

    // Obtener los productos más vendidos (Ranking)
    public function productosMasVendidos() {
        $sql = "SELECT pr.nombre_producto,
                SUM(dp.cantidad) as cantidad_total,
                SUM(dp.cantidad * dp.precio_unitario) as dinero_generado
                FROM detalle_pedidos dp
                INNER JOIN pedidos p ON dp.id_pedido = p.id_pedido
                INNER JOIN productos pr ON dp.id_producto = pr.id_producto
                GROUP BY dp.id_producto
                ORDER BY cantidad_total DESC
                LIMIT 5";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // Listar ventas por fecha (para el historial del reporte)
    public function ventasPorFecha($desde, $hasta) {
        $sql = "SELECT p.*, c.nombre, c.dni, c.telefono, c.direccion 
                FROM pedidos p
                INNER JOIN clientes c ON p.id_cliente = c.id_cliente
                WHERE DATE(p.fecha_pedido) BETWEEN :desde AND :hasta
                ORDER BY p.fecha_pedido DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':desde' => $desde, ':hasta' => $hasta]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}