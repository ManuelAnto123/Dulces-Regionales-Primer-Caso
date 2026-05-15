<?php
require_once __DIR__ . '/../config/Database.php';

class Producto {
    private PDO $db;

    public function __construct() {
        $this->db = (new Database())->conectar();
    }

    public function listar(): array {
        $sql = "SELECT p.*, c.nombre_categoria
                FROM productos p
                INNER JOIN categorias c ON c.id_categoria = p.id_categoria
                ORDER BY p.id_producto DESC";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function registrar(array $datos): bool {
        $sql = "INSERT INTO productos (id_categoria, nombre_producto, marca, precio_venta, stock_actual)
                VALUES (:id_categoria, :nombre_producto, :marca, :precio_venta, :stock_actual)";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id_categoria'   => (int)$datos['id_categoria'],
            ':nombre_producto'=> $datos['nombre_producto'],
            ':marca'          => $datos['marca'] ?? null,
            ':precio_venta'  => (float)$datos['precio_venta'],
            ':stock_actual'  => (int)$datos['stock_actual'],
        ]);
    }

    public function obtenerPorId(int $id): ?array {
        $sql = "SELECT p.*, c.nombre_categoria
                FROM productos p
                INNER JOIN categorias c ON c.id_categoria = p.id_categoria
                WHERE p.id_producto = :id
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function actualizar(array $datos): bool {
        $sql = "UPDATE productos SET
                    id_categoria = :id_categoria,
                    nombre_producto = :nombre_producto,
                    marca = :marca,
                    precio_venta = :precio_venta,
                    stock_actual = :stock_actual
                WHERE id_producto = :id_producto";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id_producto'     => (int)$datos['id_producto'],
            ':id_categoria'    => (int)$datos['id_categoria'],
            ':nombre_producto' => $datos['nombre_producto'],
            ':marca'           => $datos['marca'] ?? null,
            ':precio_venta'   => (float)$datos['precio_venta'],
            ':stock_actual'   => (int)$datos['stock_actual'],
        ]);
    }

    public function eliminar(int $id): bool {
        $sql = "DELETE FROM productos WHERE id_producto = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    public function descontarStock(int $id_producto, int $cantidad): bool {
        $sql = "UPDATE productos
                SET stock_actual = stock_actual - :cant
                WHERE id_producto = :id AND stock_actual >= :cant";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':cant' => $cantidad,
            ':id'   => $id_producto,
        ]);
    }
}

