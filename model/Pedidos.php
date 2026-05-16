<?php
require_once __DIR__ . '/../config/Database.php';

class Pedidos {
    private PDO $pdo;

    public function __construct() {
        $database = new Database();
        $this->pdo = $database->conectar();
    }

    public function listar(): array {
        $sql = "SELECT p.*, c.nombre AS cliente_nombre, 
                       pr.nombre_producto, dp.cantidad
                FROM pedidos p
                INNER JOIN clientes c ON p.id_cliente = c.id_cliente
                LEFT JOIN detalle_pedidos dp ON p.id_pedido = dp.id_pedido
                LEFT JOIN productos pr ON dp.id_producto = pr.id_producto
                ORDER BY p.id_pedido DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function registrar(array $datos): int {
        try {
            $this->pdo->beginTransaction();

            $sql = "INSERT INTO pedidos (id_cliente, total_estimado, estado, metodo_pago) 
                    VALUES (:id_cliente, :total_estimado, :estado, :metodo_pago)";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                'id_cliente'     => $datos['id_cliente'],
                'total_estimado' => $datos['total_estimado'],
                'estado'         => $datos['estado'] ?? 'Pendiente',
                'metodo_pago'    => $datos['metodo_pago']
            ]);
            $id_pedido = (int)$this->pdo->lastInsertId();

            // Registrar Detalle y Descontar Stock si viene en los datos
            if (isset($datos['id_producto']) && (int)$datos['id_producto'] > 0) {
                $sqlDet = "INSERT INTO detalle_pedidos (id_pedido, id_producto, cantidad, precio_unitario) 
                           VALUES (?, ?, ?, ?)";
                $this->pdo->prepare($sqlDet)->execute([$id_pedido, $datos['id_producto'], $datos['cantidad'], $datos['precio_unitario']]);

                // Actualizar Stock (Solo si hay suficiente)
                $sqlStock = "UPDATE productos SET stock_actual = stock_actual - :cantidad 
                             WHERE id_producto = :id_producto AND stock_actual >= :cantidad_stock";
                $stmtStock = $this->pdo->prepare($sqlStock);
                $stmtStock->execute([
                    'cantidad'       => $datos['cantidad'],
                    'id_producto'    => $datos['id_producto'],
                    'cantidad_stock' => $datos['cantidad']
                ]);

                if ($stmtStock->rowCount() === 0) {
                    throw new Exception("Stock insuficiente para completar el pedido.");
                }
            }

            $this->pdo->commit();
            return $id_pedido;
        } catch (Exception $e) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            throw $e;
        }
    }

    public function actualizarEstado(int $id_pedido, string $estado): bool {
        $sql = "UPDATE pedidos SET estado = :estado WHERE id_pedido = :id_pedido";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute(['estado' => $estado, 'id_pedido' => $id_pedido]);
    }
}