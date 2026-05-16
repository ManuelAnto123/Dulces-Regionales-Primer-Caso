<?php
require_once __DIR__ . '/../config/Database.php';

class Venta {
    private PDO $pdo;

    public function __construct() {
        $database = new Database();
        $this->pdo = $database->conectar();
    }

    public function listar(): array {
        // Unimos con clientes y usuarios para mostrar nombres reales
        $sql = "SELECT v.*, c.nombre AS cliente_nombre, u.usuario AS vendedor,
                       GROUP_CONCAT(CONCAT(dv.cantidad_vendida, 'x ', p.nombre_producto) SEPARATOR ', ') AS productos_resumen
                FROM ventas v
                INNER JOIN clientes c ON v.id_cliente = c.id_cliente
                INNER JOIN usuarios u ON v.id_usuario = u.id_usuario
                LEFT JOIN detalle_ventas dv ON v.id_venta = dv.id_venta
                LEFT JOIN productos p ON dv.id_producto = p.id_producto
                GROUP BY v.id_venta
                ORDER BY v.id_venta DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function registrar(array $datos): int {
        $sql = "INSERT INTO ventas (id_cliente, id_usuario, fecha, total_pagado) 
                VALUES (:id_cliente, :id_usuario, NOW(), :total_pagado)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'id_cliente'   => $datos['id_cliente'],
            'id_usuario'   => $datos['id_usuario'],
            'total_pagado' => $datos['total_pagado']
        ]);
        return (int)$this->pdo->lastInsertId();
    }

    public function registrarDetalleVenta(array $detalle): void {
        $sql = "INSERT INTO detalle_ventas (id_venta, id_producto, cantidad_vendida, precio_al_momento) 
                VALUES (:id_venta, :id_producto, :cantidad_vendida, :precio_al_momento)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'id_venta'         => $detalle['id_venta'],
            'id_producto'      => $detalle['id_producto'],
            'cantidad_vendida' => $detalle['cantidad_vendida'],
            'precio_al_momento'=> $detalle['precio_al_momento']
        ]);
    }

    public function actualizarStock(int $id_producto, int $cantidad): void {
        $sql = "UPDATE productos SET stock_actual = stock_actual - :cantidad WHERE id_producto = :id_producto AND stock_actual >= :cantidad_stock";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'id_producto'    => $id_producto,
            'cantidad'       => $cantidad,
            'cantidad_stock' => $cantidad
        ]);

        if ($stmt->rowCount() === 0) {
            throw new Exception("Stock insuficiente para el producto con ID $id_producto.");
        }
    }

    public function obtenerPorId(int $id_venta): ?array {
        $sql = "SELECT v.*, c.nombre AS cliente_nombre, c.dni, c.telefono, c.direccion, u.usuario AS vendedor
                FROM ventas v
                INNER JOIN clientes c ON v.id_cliente = c.id_cliente
                INNER JOIN usuarios u ON v.id_usuario = u.id_usuario
                WHERE v.id_venta = :id_venta
                LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id_venta' => $id_venta]);
        $res = $stmt->fetch();
        return $res ?: null;
    }

    public function obtenerDetalles(int $id_venta): array {
        $sql = "SELECT dv.*, p.nombre_producto
                FROM detalle_ventas dv
                INNER JOIN productos p ON dv.id_producto = p.id_producto
                WHERE dv.id_venta = :id_venta";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id_venta' => $id_venta]);
        return $stmt->fetchAll();
    }
}