<?php
require_once __DIR__ . '/../model/Producto.php';

class ProductoController {
    private $modelo;

    public function __construct() {
        $this->modelo = new Producto();
    }

    public function listar() {
        return $this->modelo->listar();
    }

    public function registrar($post) {
        if (empty($post['txtNombre']) || empty($post['txtPrecio'])) {
            return ['ok' => false, 'mensaje' => 'Nombre y Precio son obligatorios'];
        }
        $datos = [
            'nombre_producto' => $post['txtNombre'],
            'categoria'       => $post['txtCategoria'],
            'region_origen'   => $post['txtRegion'],
            'precio'          => $post['txtPrecio'],
            'stock'           => $post['txtStock'],
            'descripcion'     => $post['txtDescripcion']
        ];
        return $this->modelo->registrar($datos) 
            ? ['ok' => true, 'mensaje' => 'Producto registrado con éxito']
            : ['ok' => false, 'mensaje' => 'Error al registrar producto'];
    }

    public function obtenerPorId($id) {
        return $this->modelo->obtenerPorId($id);
    }

    public function actualizar($post) {
        $datos = [
            'id_producto'     => $post['idProducto'],
            'nombre_producto' => $post['txtNombre'],
            'categoria'       => $post['txtCategoria'],
            'region_origen'   => $post['txtRegion'],
            'precio'          => $post['txtPrecio'],
            'stock'           => $post['txtStock'],
            'descripcion'     => $post['txtDescripcion']
        ];
        return $this->modelo->actualizar($datos)
            ? ['ok' => true, 'mensaje' => 'Producto actualizado']
            : ['ok' => false, 'mensaje' => 'Error al actualizar'];
    }

    public function eliminar($id) {
        return $this->modelo->eliminar($id)
            ? ['ok' => true, 'mensaje' => 'Producto eliminado']
            : ['ok' => false, 'mensaje' => 'Error al eliminar'];
    }
}