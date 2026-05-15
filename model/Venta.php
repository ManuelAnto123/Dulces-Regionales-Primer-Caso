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
        $sql = "SELECT v.*, c.nombre AS cliente_nombre, u.usuario AS vendedor
                FROM ventas v
                INNER JOIN clientes c ON v.id_cliente = c.id_cliente
                INNER JOIN usuarios u ON v.id_usuario = u.id_usuario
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
}