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

    public function guardarPedido(array $post) {
        if (empty($post['id_cliente'])) return;

        $this->modelo->registrar([
            'id_cliente'     => (int)$post['id_cliente'],
            'total_estimado' => (float)$post['total_estimado'],
            'estado'         => $post['estado'],
            'metodo_pago'    => $post['metodo_pago']
        ]);
        header('Location: pedidos.php');
    }
}