<?php
require_once __DIR__ . '/../model/Usuario.php';

class AuthController
{
  public function login(string $nombre, string $clave): bool
  {
    $usuarioModel = new Usuario();
    $usuario = $usuarioModel->login($nombre, $clave);
    if ($usuario) {
      $_SESSION['id_usuario'] = $usuario['id_usuario'];
      // Guardamos los campos de tu nueva BD
      $_SESSION['usuario'] = $usuario['usuario'];
      $_SESSION['rol'] = $usuario['nombre_rol'];

      return true;
    }
    return false;
  }

  public static function verificarSesion(): void{
    if (empty($_SESSION['id_usuario'])) {
      header('Location: login.php');
      exit;
    }
  }
}
?>