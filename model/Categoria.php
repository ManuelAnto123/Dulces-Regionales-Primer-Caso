<?php

require_once __DIR__ . '/../config/Database.php';

class Categoria
{
    private $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->conectar();
    }

    public function listar(): array
    {
        $query = "SELECT * FROM categorias";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function crear(string $nombre): bool
    {
        $query = "INSERT INTO categorias (nombre_categoria) VALUES (:nombre)";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':nombre', $nombre);
        return $stmt->execute();
    }

    public function actualizar(int $id, string $nombre): bool
    {
        $query = "UPDATE categorias SET nombre_categoria = :nombre WHERE id_categoria = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function eliminar(int $id): bool
    {
        $query = "DELETE FROM categorias WHERE id_categoria = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}

