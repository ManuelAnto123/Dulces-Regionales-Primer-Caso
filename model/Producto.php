<?php
require_once __DIR__ . '/../config/Database.php';

class Producto {
    private $db;

    public function __construct() {
        $this->db = (new Database())->conectar();
    }

    public function listar() {
        $sql = "SELECT * FROM producto_regional ORDER BY id_producto DESC";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function registrar($datos) {
        $sql = "INSERT INTO producto_regional (nombre_producto, categoria, region_origen, precio, stock, descripcion) 
                VALUES (:nombre, :cat, :reg, :prec, :stk, :desc)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nombre' => $datos['nombre_producto'],
            ':cat'    => $datos['categoria'],
            ':reg'    => $datos['region_origen'],
            ':prec'   => $datos['precio'],
            ':stk'    => $datos['stock'],
            ':desc'   => $datos['descripcion']
        ]);
    }

    public function obtenerPorId($id) {
        $sql = "SELECT * FROM producto_regional WHERE id_producto = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function actualizar($datos) {
        $sql = "UPDATE producto_regional SET 
                nombre_producto = :nombre, categoria = :cat, region_origen = :reg, 
                precio = :prec, stock = :stk, descripcion = :desc 
                WHERE id_producto = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'     => $datos['id_producto'],
            ':nombre' => $datos['nombre_producto'],
            ':cat'    => $datos['categoria'],
            ':reg'    => $datos['region_origen'],
            ':prec'   => $datos['precio'],
            ':stk'    => $datos['stock'],
            ':desc'   => $datos['descripcion']
        ]);
    }

    public function eliminar($id) {
        $sql = "DELETE FROM producto_regional WHERE id_producto = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}