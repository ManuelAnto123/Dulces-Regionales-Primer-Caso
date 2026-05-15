<?php
require_once __DIR__ . '/../config/Database.php';

class Pedidos {
    private PDO $pdo;

    public function __construct() {
        $database = new Database();
        $this->pdo = $database->conectar();
    }

    public function listar(): array {
        $sql = "SELECT p.*, c.nombre AS cliente_nombre 
                FROM pedidos p
                INNER JOIN clientes c ON p.id_cliente = c.id_cliente
                ORDER BY p.fecha_pedido DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function registrar(array $datos): int {
        $sql = "INSERT INTO pedidos (id_cliente, total_estimado, estado, metodo_pago) 
                VALUES (:id_cliente, :total_estimado, :estado, :metodo_pago)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'id_cliente'     => $datos['id_cliente'],
            'total_estimado' => $datos['total_estimado'],
            'estado'         => $datos['estado'] ?? 'Pendiente',
            'metodo_pago'    => $datos['metodo_pago']
        ]);
        return (int)$this->pdo->lastInsertId();
    }
}