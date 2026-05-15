<?php
require_once __DIR__ . '/../model/Venta.php';

class VentaController {
    private Venta $modelo;

    public function __construct() {
        $this->modelo = new Venta();
    }

    public function listar() {
        return $this->modelo->listar();
    }

    public function registrar(array $post) {
        $id_cliente = (int)($post['id_cliente'] ?? 0);
        $total = (float)($post['total_pagado'] ?? 0);
        $id_usuario = (int)($_SESSION['id_usuario'] ?? 1); // Usuario de sesión

        if ($id_cliente > 0 && $total > 0) {
            $this->modelo->registrar([
                'id_cliente' => $id_cliente,
                'id_usuario' => $id_usuario,
                'total_pagado' => $total
            ]);
            header('Location: ventas.php');
            exit;
        }
    }
}