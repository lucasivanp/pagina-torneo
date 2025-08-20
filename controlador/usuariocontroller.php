<?php
require_once dirname(__DIR__) . '/config.php';
require_once 'modelo/conexion.php';
require_once 'modelo/modelousuario.php';

class UsuarioController {
    private $modelo;

    public function __construct() {
        $this->modelo = new Usuario();
    }

    public function actualizarPerfil() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!isset($_SESSION['id'])) {
                echo '<div style="background-color: #f8d7da; color: #721c24; padding: 15px; margin: 10px; border: 1px solid #f5c6cb; border-radius: 5px; text-align: center;">
                    <strong>Error:</strong> Debes iniciar sesión para actualizar tu perfil.
                </div>';
                return;
            }

            // Obtener datos del formulario
            $usuario_id = $_SESSION['id'];
            $username = trim($_POST['usuario'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $dni = trim($_POST['dni'] ?? '');
            $fecha_nacimiento = $_POST['fecha_nacimiento'] ?? '';
            $telefono = trim($_POST['telefono'] ?? '');
            $direccion = trim($_POST['direccion'] ?? '');
            $nuevo_password = $_POST['nueva_password'] ?? '';

            // Validaciones básicas
            if (empty($username) || empty($email) || empty($dni)) {
                echo '<div style="background-color: #fff3cd; color: #856404; padding: 15px; margin: 10px; border: 1px solid #ffeaa7; border-radius: 5px; text-align: center;">
                    <strong>Advertencia:</strong> Los campos obligatorios no pueden estar vacíos.
                </div>';
                return;
            }

            // Validar email
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                echo '<div style="background-color: #f8d7da; color: #721c24; padding: 15px; margin: 10px; border: 1px solid #f5c6cb; border-radius: 5px; text-align: center;">
                    <strong>Error:</strong> El email proporcionado no es válido.
                </div>';
                return;
            }

            // Validar contraseña si se proporcionó
            if (!empty($nuevo_password)) {
                $confirmar_password = $_POST['confirmar_password'] ?? '';
                if (empty($confirmar_password)) {
                    echo '<div style="background-color: #f8d7da; color: #721c24; padding: 15px; margin: 10px; border: 1px solid #f5c6cb; border-radius: 5px; text-align: center;">
                        <strong>Error:</strong> Debes confirmar la nueva contraseña.
                    </div>';
                    return;
                }
                
                if ($nuevo_password !== $confirmar_password) {
                    echo '<div style="background-color: #f8d7da; color: #721c24; padding: 15px; margin: 10px; border: 1px solid #f5c6cb; border-radius: 5px; text-align: center;">
                        <strong>Error:</strong> Las contraseñas no coinciden.
                    </div>';
                    return;
                }
                
                if (strlen($nuevo_password) < 6) {
                    echo '<div style="background-color: #f8d7da; color: #721c24; padding: 15px; margin: 10px; border: 1px solid #f5c6cb; border-radius: 5px; text-align: center;">
                        <strong>Error:</strong> La contraseña debe tener al menos 6 caracteres.
                    </div>';
                    return;
                }
            }

            // Procesar imagen de perfil si se subió
            $foto_perfil = null;
            if (isset($_FILES['foto_perfil']) && $_FILES['foto_perfil']['error'] == 0) {
                $foto_perfil = $this->procesarImagenPerfil($_FILES['foto_perfil']);
                if (!$foto_perfil) {
                    echo '<div style="background-color: #f8d7da; color: #721c24; padding: 15px; margin: 10px; border: 1px solid #f5c6cb; border-radius: 5px; text-align: center;">
                        <strong>Error:</strong> No se pudo procesar la imagen de perfil.
                    </div>';
                    return;
                }
            }

            // Actualizar perfil
            $resultado = $this->modelo->actualizarPerfil(
                $usuario_id,
                $username,
                $email,
                $dni,
                $fecha_nacimiento,
                $telefono,
                $direccion,
                $nuevo_password,
                $foto_perfil
            );

            if ($resultado) {
                // Actualizar datos de sesión
                $_SESSION['usuario'] = $username;
                $_SESSION['email'] = $email;
                $_SESSION['fecha_nacimiento'] = $fecha_nacimiento;
                $_SESSION['dni'] = $dni;
                $_SESSION['telefono'] = $telefono;
                $_SESSION['direccion'] = $direccion;
                
                // Redirigir con mensaje de éxito
                header('Location: ' . urlsite . '?page=mi-perfil&success=1');
                exit();
            } else {
                // Redirigir con mensaje de error
                header('Location: ' . urlsite . '?page=mi-perfil&error=1');
                exit();
            }
        }
    }

    private function procesarImagenPerfil($archivo) {
        $directorio_destino = 'public/imagenes/perfiles/';
        
        // Crear directorio si no existe
        if (!is_dir($directorio_destino)) {
            mkdir($directorio_destino, 0755, true);
        }

        // Validar tipo de archivo
        $tipos_permitidos = ['image/jpeg', 'image/png', 'image/gif'];
        if (!in_array($archivo['type'], $tipos_permitidos)) {
            return false;
        }

        // Validar tamaño (máximo 5MB)
        if ($archivo['size'] > 5 * 1024 * 1024) {
            return false;
        }

        // Generar nombre único
        $extension = pathinfo($archivo['name'], PATHINFO_EXTENSION);
        $nombre_archivo = uniqid() . '.' . $extension;
        $ruta_completa = $directorio_destino . $nombre_archivo;

        // Mover archivo
        if (move_uploaded_file($archivo['tmp_name'], $ruta_completa)) {
            return $nombre_archivo;
        }

        return false;
    }

    public function obtenerPerfilUsuario($usuario_id = null) {
        if (!$usuario_id && isset($_SESSION['id'])) {
            $usuario_id = $_SESSION['id'];
        }

        if (!$usuario_id) {
            return null;
        }

        return $this->modelo->obtenerUsuarioPorId($usuario_id);
    }

    public function obtenerEstadisticasUsuario($usuario_id = null) {
        if (!$usuario_id && isset($_SESSION['id'])) {
            $usuario_id = $_SESSION['id'];
        }

        if (!$usuario_id) {
            return [];
        }

        return $this->modelo->obtenerEstadisticasUsuario($usuario_id);
    }

    public function cambiarPassword() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!isset($_SESSION['id'])) {
                echo '<div style="background-color: #f8d7da; color: #721c24; padding: 15px; margin: 10px; border: 1px solid #f5c6cb; border-radius: 5px; text-align: center;">
                    <strong>Error:</strong> Debes iniciar sesión para cambiar tu contraseña.
                </div>';
                return;
            }

            $usuario_id = $_SESSION['id'];
            $password_actual = $_POST['password_actual'] ?? '';
            $nuevo_password = $_POST['nuevo_password'] ?? '';
            $confirmar_password = $_POST['confirmar_password'] ?? '';

            // Validaciones
            if (empty($password_actual) || empty($nuevo_password) || empty($confirmar_password)) {
                echo '<div style="background-color: #fff3cd; color: #856404; padding: 15px; margin: 10px; border: 1px solid #ffeaa7; border-radius: 5px; text-align: center;">
                    <strong>Advertencia:</strong> Todos los campos son obligatorios.
                </div>';
                return;
            }

            if ($nuevo_password !== $confirmar_password) {
                echo '<div style="background-color: #f8d7da; color: #721c24; padding: 15px; margin: 10px; border: 1px solid #f5c6cb; border-radius: 5px; text-align: center;">
                    <strong>Error:</strong> Las contraseñas no coinciden.
                </div>';
                return;
            }

            if (strlen($nuevo_password) < 6) {
                echo '<div style="background-color: #f8d7da; color: #721c24; padding: 15px; margin: 10px; border: 1px solid #f5c6cb; border-radius: 5px; text-align: center;">
                    <strong>Error:</strong> La contraseña debe tener al menos 6 caracteres.
                </div>';
                return;
            }

            // Verificar contraseña actual
            $usuario = $this->modelo->obtenerUsuarioPorId($usuario_id);
            if (!$usuario || !password_verify($password_actual, $usuario['password'])) {
                echo '<div style="background-color: #f8d7da; color: #721c24; padding: 15px; margin: 10px; border: 1px solid #f5c6cb; border-radius: 5px; text-align: center;">
                    <strong>Error:</strong> La contraseña actual es incorrecta.
                </div>';
                return;
            }

            // Cambiar contraseña
            $resultado = $this->modelo->cambiarPassword($usuario_id, $nuevo_password);

            if ($resultado) {
                echo '<div style="background-color: #d4edda; color: #155724; padding: 15px; margin: 10px; border: 1px solid #c3e6cb; border-radius: 5px; text-align: center;">
                    <strong>¡Contraseña actualizada!</strong><br>
                    Tu contraseña ha sido cambiada correctamente.
                </div>';
            } else {
                echo '<div style="background-color: #f8d7da; color: #721c24; padding: 15px; margin: 10px; border: 1px solid #f5c6cb; border-radius: 5px; text-align: center;">
                    <strong>Error:</strong> No se pudo cambiar la contraseña. Por favor, intenta nuevamente.
                </div>';
            }
        }
    }
}
?> 