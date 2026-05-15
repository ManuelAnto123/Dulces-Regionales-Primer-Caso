<?php
require_once __DIR__ . '/../model/Categoria.php';

class CategoriaController
{
    private Categoria $modelo;

    public function __construct()
    {
        $this->modelo = new Categoria();
    }

    public function listar(): array
    {
        return $this->modelo->listar();
    }

    public function crear(string $nombre): bool
    {
        return $this->modelo->crear($nombre);
    }

    public function actualizar(int $id, string $nombre): bool
    {
        return $this->modelo->actualizar($id, $nombre);
    }

    public function eliminar(int $id): bool
    {
        return $this->modelo->eliminar($id);
    }
}

