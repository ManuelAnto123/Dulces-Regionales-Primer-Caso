<?php
require_once __DIR__ . '/../config/Database.php';

class Reportes {
    private $db;

    public function __construct() {
        $this->db = (new Database())->conectar();
    }

    // Obtener el total de dinero recaudado
    public function obtenerVentasTotales() {
        $sql = "SELECT SUM(total) as gran_total FROM pedido";
        $res = $this->db->query($sql)->fetch(PDO::FETCH_ASSOC);
        return $res['gran_total'] ?? 0;
    }

    // Obtener los productos más vendidos (Ranking)
    public function productosMasVendidos() {
        $sql = "SELECT pr.nombre_producto, SUM(p.cantidad) as cantidad_total, SUM(p.total) as dinero_generado
                FROM pedido p
                INNER JOIN producto_regional pr ON p.id_producto = pr.id_producto
                GROUP BY p.id_producto
                ORDER BY cantidad_total DESC
                LIMIT 5";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // Listar ventas por fecha (para el historial del reporte)
    public function ventasPorFecha($desde, $hasta) {
        $sql = "SELECT p.*, c.nombre, c.apellido 
                FROM pedido p
                INNER JOIN cliente c ON p.id_cliente = c.id_cliente
                WHERE DATE(p.fecha_pedido) BETWEEN :desde AND :hasta
                ORDER BY p.fecha_pedido DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':desde' => $desde, ':hasta' => $hasta]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}