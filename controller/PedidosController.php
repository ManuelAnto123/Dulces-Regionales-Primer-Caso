<?php
require_once __DIR__ . '/../model/Pedidos.php';
require_once __DIR__ . '/../model/Producto.php';

class PedidosController {
    private $modelo;

    public function __construct() {
        $this->modelo = new Pedidos();
    }

    public function listar() {
        return $this->modelo->listar();
    }

    public function registrar($post) {
        if (empty($post['txtCliente']) || empty($post['txtProducto']) || empty($post['txtCantidad'])) {
            return ['ok' => false, 'mensaje' => 'Todos los campos son obligatorios'];
        }

        // Obtener precio para calcular el total
        $objProd = new Producto();
        $prodData = $objProd->obtenerPorId($post['txtProducto']);
        
        if (!$prodData) {
            return ['ok' => false, 'mensaje' => 'Producto no encontrado'];
        }

        $total = $prodData['precio'] * $post['txtCantidad'];

        $datos = [
            'id_cliente'    => $post['txtCliente'],
            'id_producto'   => $post['txtProducto'],
            'cantidad'      => $post['txtCantidad'],
            'total'         => $total,
            'estado_pedido' => $post['txtEstado']
        ];

        return $this->modelo->registrar($datos) 
            ? ['ok' => true, 'mensaje' => 'Pedido registrado con éxito']
            : ['ok' => false, 'mensaje' => 'Error al registrar en la base de datos'];
    }

    public function eliminar($id) {
        return $this->modelo->eliminar($id)
            ? ['ok' => true, 'mensaje' => 'Pedido eliminado']
            : ['ok' => false, 'mensaje' => 'Error al eliminar'];
    }
}