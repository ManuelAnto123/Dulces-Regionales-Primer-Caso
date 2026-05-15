<?php
require_once __DIR__ . '/../config/Database.php';

class Usuario {
    private PDO $pdo;

    public function __construct() {
        $database = new Database();
        $this->pdo = $database->conectar();
    }

    public function login(string $identificador, string $clave): ?array {
        // Ajustado a tu nueva BD:
        // usuarios(usuario, clave, id_rol) y roles(id_rol, nombre_rol)
        $sql = 'SELECT u.*, r.nombre_rol
                FROM usuarios u
                INNER JOIN roles r ON r.id_rol = u.id_rol
                WHERE u.usuario = :identificador
                LIMIT 1';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':identificador' => $identificador]);
        $usuario = $stmt->fetch();


        if (!$usuario) {
            return null;
        }

        // Ajustado a la columna: clave
        if ($clave === $usuario['clave'] || password_verify($clave, $usuario['clave'])) {
            return $usuario;
        }


        return null;
    }
}
?>