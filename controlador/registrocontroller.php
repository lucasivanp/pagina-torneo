<?php
session_start();
require_once dirname(__DIR__) . '/config.php';
require_once 'modelo/conexion.php';
require_once 'modelo/modeloregistro.php';

class RegistroController {
    private $modelo;

    public function __construct() {
        $this->modelo = new Registro();
    }

    public function registrarUsuario() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $usuario = trim($_POST['username'] ?? '');
            $password = trim($_POST['password'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $fecha_nacimiento = trim($_POST['fecha_nacimiento'] ?? '');
            $dni = trim($_POST['dni'] ?? '');

            // Validación básica
            if (empty($usuario) || empty($password) || empty($email) || empty($fecha_nacimiento) || empty($dni)) {
                echo '<div style="background-color: #fff3cd; color: #856404; padding: 15px; margin: 10px; border: 1px solid #ffeaa7; border-radius: 5px; text-align: center;">
                    <strong>Advertencia:</strong> Todos los campos son obligatorios.
                </div>';
                return;
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                echo '<div style="background-color: #fff3cd; color: #856404; padding: 15px; margin: 10px; border: 1px solid #ffeaa7; border-radius: 5px; text-align: center;">
                    <strong>Advertencia:</strong> El correo electrónico no es válido.
                </div>';
                return;
            }

            // Hashear contraseña
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            // Fecha de registro actual
            $fecha_registro = date('Y-m-d H:i:s');

            // Rol por defecto
            $rol = 'usuario';

            // Insertar usuario
            $resultado = $this->modelo->registrarUsuario(
                $usuario,
                $passwordHash,
                $email,
                $rol,
                $fecha_registro,
                $fecha_nacimiento,
                $dni
            );

            if ($resultado) {
                echo '<div style="background-color: #d4edda; color: #155724; padding: 15px; margin: 10px; border: 1px solid #c3e6cb; border-radius: 5px; text-align: center;">
                    <strong>¡Usuario registrado con éxito!</strong><br>
                    Serás redirigido al login en 3 segundos...
                </div>';
                echo '<script>
                    setTimeout(function() {
                        window.location.href = "' . urlsite . '?page=login&msg=Registro exitoso";
                    }, 3000);
                </script>';
            } else {
                echo '<div style="background-color: #f8d7da; color: #721c24; padding: 15px; margin: 10px; border: 1px solid #f5c6cb; border-radius: 5px; text-align: center;">
                    <strong>Error en el registro</strong><br>
                    Por favor, intenta nuevamente.
                </div>';
            }
        } else {
            echo '<div style="background-color: #f8d7da; color: #721c24; padding: 15px; margin: 10px; border: 1px solid #f5c6cb; border-radius: 5px; text-align: center;">
                <strong>Error:</strong> Método no permitido.
            </div>';
        }
    }
}
?>
