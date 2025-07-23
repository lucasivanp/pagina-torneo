<?php
session_start();
include_once 'modelo/modelologin.php';

class LoginController {
    public function index() {
    if (isset($_SESSION['id_usuario'])) {
        header('Location: ' . urlsite);
        exit; // Agregar exit para detener el script
    } else {
        require "formlogin.php";
    }
}
    public function login() {
        $_modelo = new Login();
        $_email = trim($_POST['username']);
        $_password = trim($_POST['password']);
        if (isset($_POST['username']) && isset($_POST['password'])) {
            if ($_modelo->login($_email, $_password)) {
                $usuario = $_modelo->verificarUsuario($_email);
                if ($usuario) {
                    $_SESSION['id_usuario'] = $usuario['id'];
                    header('Location: ' . urlsite . '?page=admin');
                } else {
                    header('Location: ' . urlsite . '?msg= No coinciden las credenciales');
                }
            } else {
                header('Location: ' . urlsite . '?msg= No coinciden las credenciales');
            }
        }
    }

    public function logout() {
        session_destroy();
        header('Location: ' . urlsite . '?msg= No coinciden las credenciales');
    }

    public function verificarUsuario($usuario) {
        $login = new Login();
        return $login->verificarUsuario($usuario);
    }

    public function verificarCredenciales($usuario, $clave) {
        $login = new Login();
        return $login->verificarCredenciales($usuario, $clave);
    }

    public function verificarEmail($email) {
        $login = new Login();
        return $login->verificarEmail($email);
    }
}

$loginController = new LoginController();
if (isset($_POST['username']) && isset($_POST['password'])) {
    $loginController->login();
}
?>