<?php
require_once __DIR__ . '/../config/Database.php';

class Pedidos {
    private $db;

    public function __construct() {
        $this->db = (new Database())->conectar();
    }

    public function listar() {
        // JOIN para ver nombres en lugar de solo IDs
        $sql = "SELECT p.*, c.nombre as cliente_nom, c.apellido as cliente_ape, pr.nombre_producto 
                FROM pedido p
                INNER JOIN cliente c ON p.id_cliente = c.id_cliente
                INNER JOIN producto_regional pr ON p.id_producto = pr.id_producto
                ORDER BY p.id_pedido DESC";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function registrar($datos) {
        $sql = "INSERT INTO pedido (id_cliente, id_producto, cantidad, total, estado_pedido) 
                VALUES (:id_c, :id_p, :cant, :tot, :est)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id_c' => $datos['id_cliente'],
            ':id_p' => $datos['id_producto'],
            ':cant' => $datos['cantidad'],
            ':tot'  => $datos['total'],
            ':est'  => $datos['estado_pedido']
        ]);
    }

    public function eliminar($id) {
        $sql = "DELETE FROM pedido WHERE id_pedido = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}