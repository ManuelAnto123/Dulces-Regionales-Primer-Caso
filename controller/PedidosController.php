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
        // 1. Validación de campos obligatorios
        if (empty($post['txtCliente']) || empty($post['txtProducto']) || empty($post['txtCantidad'])) {
            return ['ok' => false, 'mensaje' => 'Todos los campos son obligatorios'];
        }

        $id_prod = $post['txtProducto'];
        $cant_solicitada = (int)$post['txtCantidad'];

        // 2. Obtener datos del producto para verificar precio y stock
        $objProd = new Producto();
        $prodData = $objProd->obtenerPorId($id_prod);
        
        if (!$prodData) {
            return ['ok' => false, 'mensaje' => 'Producto no encontrado'];
        }

        // 3. VALIDACIÓN DE STOCK: Verificar si hay suficiente antes de proceder
        if ($prodData['stock'] < $cant_solicitada) {
            return [
                'ok' => false, 
                'mensaje' => "Stock insuficiente. Solo quedan {$prodData['stock']} unidades de " . $prodData['nombre_producto']
            ];
        }

        // 4. Calcular el total de la venta
        $total = $prodData['precio'] * $cant_solicitada;

        $datos = [
            'id_cliente'    => $post['txtCliente'],
            'id_producto'   => $id_prod,
            'cantidad'      => $cant_solicitada,
            'total'         => $total,
            'estado_pedido' => $post['txtEstado'] ?? 'Pendiente'
        ];

        // 5. Registrar el pedido en la base de datos
        if ($this->modelo->registrar($datos)) {
            // 6. ACTUALIZACIÓN DE STOCK: Si el pedido se guardó, restamos la cantidad del inventario
            $objProd->descontarStock($id_prod, $cant_solicitada);
            
            return [
                'ok' => true, 
                'mensaje' => 'Pedido registrado con éxito y stock actualizado'
            ];
        } else {
            return ['ok' => false, 'mensaje' => 'Error al registrar el pedido en la base de datos'];
        }
    }

    public function eliminar($id) {
        if (empty($id)) {
            return ['ok' => false, 'mensaje' => 'ID de pedido no válido'];
        }

        return $this->modelo->eliminar($id)
            ? ['ok' => true, 'mensaje' => 'Pedido eliminado correctamente']
            : ['ok' => false, 'mensaje' => 'Error al eliminar el pedido'];
    }
}