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

    public function obtenerTicket(int $id_venta): array {
        $venta = $this->modelo->obtenerPorId($id_venta);
        if (!$venta) return [];
        $detalles = $this->modelo->obtenerDetalles($id_venta);
        return ['cabecera' => $venta, 'detalles' => $detalles];
    }



    public function registrar(array $post): void {
        // Soporta carrito: productos (JSON) o productos[] array con id_producto, cantidad y precio (opcional)
        $id_cliente = (int)($post['id_cliente'] ?? 0);
        $id_usuario = (int)($_SESSION['id_usuario'] ?? 1);

        // carrito desde ventas.php (JSON en un hidden)
        $productos = $post['productos'] ?? null;
        if (is_string($productos) && $productos !== '') {
            $decoded = json_decode($productos, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $productos = $decoded;
            }
        }

        // Aceptamos ambos formatos: productos (array) o item único (id_producto,cantidad)
        if (!is_array($productos) || empty($productos)) {
            $id_producto = (int)($post['id_producto'] ?? 0);
            $cantidad = (int)($post['cantidad'] ?? 0);

            if ($id_producto > 0 && $cantidad > 0) {
                $productos = [
                    [
                        'id_producto' => $id_producto,
                        'cantidad' => $cantidad,
                        'precio' => (float)($post['precio_unitario'] ?? ($post['precio_venta'] ?? 0)),
                    ]
                ];
            } else {
                return;
            }
        }

        // Validación
        if ($id_cliente <= 0 || empty($productos)) {
            return;
        }

        // Calcular total y normalizar detalles
        $items = [];
        $total_pagado = 0.0;

        foreach ($productos as $p) {
            if (!is_array($p)) continue;
            $id_producto = (int)($p['id_producto'] ?? 0);
            $cantidad = (int)($p['cantidad'] ?? 0);
            $precio = isset($p['precio']) ? (float)$p['precio'] : 0.0;

            if ($id_producto <= 0 || $cantidad <= 0) continue;

            // si precio no viene, no podemos consultarlo porque el modelo Venta no tiene ese método.
            // En ventas.php siempre enviamos precio dentro del JSON.
            if ($precio <= 0) {
                continue;
            }


            $total_linea = $cantidad * $precio;
            $total_pagado += $total_linea;

            $items[] = [
                'id_producto' => $id_producto,
                'cantidad' => $cantidad,
                'precio' => $precio,
            ];
        }

        if (empty($items)) {
            return;
        }

        try {
            $ref = new ReflectionObject($this->modelo);
            $prop = $ref->getProperty('pdo');
            $prop->setAccessible(true);
            /** @var \PDO $pdo */
            $pdo = $prop->getValue($this->modelo);

            $pdo->beginTransaction();

            // Crear cabecera


            $id_venta = $this->modelo->registrar([
                'id_cliente' => $id_cliente,
                'id_usuario' => $id_usuario,
                'total_pagado' => 0.0,
            ]);

            // Insertar detalle y descontar stock
            foreach ($items as $it) {
                $this->modelo->registrarDetalleVenta([
                    'id_venta' => $id_venta,
                    'id_producto' => $it['id_producto'],
                    'cantidad_vendida' => $it['cantidad'],
                    'precio_al_momento' => $it['precio'],
                ]);

                $this->modelo->actualizarStock($it['id_producto'], $it['cantidad']);
            }

            // Actualizar total
            $stmt = $pdo->prepare("UPDATE ventas SET total_pagado = :total_pagado WHERE id_venta = :id_venta");
            $stmt->execute(['total_pagado' => $total_pagado, 'id_venta' => $id_venta]);

            $pdo->commit();


            header('Location: ventas.php');
            exit;
        } catch (Exception $e) {
            if (isset($pdo) && $pdo instanceof \PDO) {
                $pdo->rollBack();
            }
            die("Error al registrar la venta: " . $e->getMessage());
        }
    }

}
