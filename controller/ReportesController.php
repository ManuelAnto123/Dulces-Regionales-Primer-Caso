<?php
require_once __DIR__ . '/../model/Reportes.php';

class ReportesController {
    private $modelo;

    public function __construct() {
        $this->modelo = new Reportes();
    }

    public function generarResumen() {
        return [
            'total_dinero' => $this->modelo->obtenerVentasTotales(),
            'mas_vendidos' => $this->modelo->productosMasVendidos()
        ];
    }

    public function filtrarVentas($desde, $hasta) {
        return $this->modelo->ventasPorFecha($desde, $hasta);
    }
}