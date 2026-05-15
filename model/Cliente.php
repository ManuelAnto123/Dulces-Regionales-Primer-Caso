<?php
require_once __DIR__ . '/../config/Database.php';

class Cliente
{
    private PDO $pdo;

    public function __construct()
    {
        $database = new Database();
        $this->pdo = $database->conectar();
    }

    public function listar(): array
    {
        $sql = "SELECT * FROM clientes ORDER BY id_cliente DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId(int $idCliente): ?array
    {
        $sql = "SELECT * FROM clientes WHERE id_cliente = :id_cliente LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id_cliente' => $idCliente]);
        $cliente = $stmt->fetch(PDO::FETCH_ASSOC);
        return $cliente ?: null;
    }

    public function dniExiste(string $dni, ?int $idExcluir = null): bool
    {
        // A tu tabla no le definiste UNIQUE, pero mantenemos la validación lógica.
        if ($idExcluir !== null) {
            $sql = "SELECT id_cliente FROM clientes WHERE dni = :dni AND id_cliente != :id_cliente LIMIT 1";
            $params = ['dni' => $dni, 'id_cliente' => $idExcluir];
        } else {
            $sql = "SELECT id_cliente FROM clientes WHERE dni = :dni LIMIT 1";
            $params = ['dni' => $dni];
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return (bool)$stmt->fetch();
    }

    public function registrar(array $datos): int
    {
        $sql = "INSERT INTO clientes (nombre, dni, telefono, direccion)
                VALUES (:nombre, :dni, :telefono, :direccion)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'nombre' => $datos['nombre'],
            'dni' => $datos['dni'],
            'telefono' => $datos['telefono'],
            'direccion' => $datos['direccion'],
        ]);

        return (int)$this->pdo->lastInsertId();
    }

    public function actualizar(int $idCliente, array $datos): bool
    {
        $sql = "UPDATE clientes
                SET nombre = :nombre,
                    dni = :dni,
                    telefono = :telefono,
                    direccion = :direccion
                WHERE id_cliente = :id_cliente";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'nombre' => $datos['nombre'],
            'dni' => $datos['dni'],
            'telefono' => $datos['telefono'],
            'direccion' => $datos['direccion'],
            'id_cliente' => $idCliente,
        ]);
    }

    public function eliminar(int $idCliente): bool
    {
        $sql = "DELETE FROM clientes WHERE id_cliente = :id_cliente";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute(['id_cliente' => $idCliente]);
    }
}

