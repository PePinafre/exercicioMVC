<?php
require_once 'Usuario.php';

class LoginControler {
    public function handleRequest() {
        $error = null;
        $usuarioAutenticacao = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST'){
            $email = $_POST['email'] ?? '';
            $senha = $_POST['senha'] ?? '';
        
            $usuarioAutenticacao = Usuario::autenticar($email, $senha);

            if (!$usuarioAutenticacao) {
                $error = "E-mail ou senha inválidos";
            }
        }
        include 'login_view.php';
    }
}

$controller = new LoginController();
$controller->handleRequest();
?>