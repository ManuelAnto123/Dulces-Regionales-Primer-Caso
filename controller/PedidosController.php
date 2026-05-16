<?php
require_once __DIR__ . '/../model/Pedidos.php';

class PedidosController {
    private Pedidos $modelo;

    public function __construct() {
        $this->modelo = new Pedidos();
    }

    public function listar() {
        return $this->modelo->listar();
    }

    public function guardarPedido(array $post, bool $redirect = true) {
        if (empty($post['id_cliente'])) return;

        $this->modelo->registrar([
            'id_cliente'     => (int)$post['id_cliente'],
            'id_producto'    => (int)($post['id_producto'] ?? 0),
            'cantidad'       => (int)($post['cantidad'] ?? 0),
            'precio_unitario'=> (float)($post['precio_unitario'] ?? 0),
            'total_estimado' => (float)$post['total_estimado'],
            'estado'         => $post['estado'],
            'metodo_pago'    => $post['metodo_pago']
        ]);
        if ($redirect) {
            header('Location: pedidos.php');
        }
    }

    public function actualizarEstado(int $id_pedido, string $estado): void {
        $this->modelo->actualizarEstado($id_pedido, $estado);
        header('Location: pedidos.php');
        exit;
    }
}