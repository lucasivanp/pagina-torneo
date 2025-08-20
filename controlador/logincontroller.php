<?php
if (!isset($_SESSION)) {
    session_start();
}
include_once 'modelo/modelologin.php';
include_once dirname(__DIR__) . '/middleware/auth.php';

class LoginController {
    public function index() {
        if (isset($_SESSION['login'])) {
            // Redirigir según el rol
            if ($_SESSION['rol'] == 'admin') {
                header('Location: ' . urlsite . '?page=admin');
            } else {
                header('Location: ' . urlsite . '?page=usuario-dashboard');
            }
            exit;
        }
        require "formlogin.php";
    }

    public function login() {
        if (isset($_POST['username']) && isset($_POST['password'])) {
            $_email = trim($_POST['username']); // Este campo es el email
            $_password = trim($_POST['password']);
            $_modelo = new Login();

            //Usamos el metodo login del modelo que valida hash y texto plano
            $_resultado = $_modelo->login($_email, $_password);

            if ($_resultado) {
                // Guardar datos de sesión
                $_SESSION['login'] = true;
                $_SESSION['id'] = $_resultado['id']; // Cambiado de usuario_id a id
                $_SESSION['usuario'] = $_resultado['usuario'];
                $_SESSION['email'] = $_resultado['email'];
                $_SESSION['rol'] = $_resultado['rol'];

                // Redirigir según el rol
                if ($_resultado['rol'] == 'admin') {
                    header('Location: ' . urlsite . '?page=admin');
                } else {
                    header('Location: ' . urlsite . '?page=usuario-dashboard');
                }
                exit;
            } else {
                $_SESSION['error'] = "No coinciden las credenciales";
                header('Location: ' . urlsite . '?page=login');
                exit;
            }
        }
    }

    public function logout() {
        Auth::logout();
    }
}
?>