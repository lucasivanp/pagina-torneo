<?php
require_once 'modelo/conexion.php';

class Login {
    private $pdo;

    function __construct() {
        $this->pdo = (new Conexion())->conectar();
    }

    // Login por email - Soporta contraseñas con hash y texto plano
    public function login($email, $password) {
        $sql = "SELECT * FROM usuarios WHERE email = :email LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

            // Primero intentar verificar como contraseña hasheada
            if (password_verify($password, $usuario['password'])) {
                return $usuario;
            }
            
            // Si no funciona con hash, verificar como texto plano
            // (para usuarios ingresados directamente por SQL)
            if ($password === $usuario['password']) {
                // Opcional: Actualizar la contraseña a hash para mayor seguridad
                $this->actualizarPasswordAHash($usuario['id'], $password);
                return $usuario;
            }
        }
        
        return false;
    }
    
    // Método opcional para actualizar contraseñas de texto plano a hash
    private function actualizarPasswordAHash($userId, $plainPassword) {
        try {
            $hashedPassword = password_hash($plainPassword, PASSWORD_DEFAULT);
            $sql = "UPDATE usuarios SET password = :password WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':password', $hashedPassword);
            $stmt->bindParam(':id', $userId);
            $stmt->execute();
        } catch (Exception $e) {
            // Si falla la actualización, no interrumpir el login
            // Solo registrar el error si es necesario
        }
    }

    public function verificarUsuario($usuario) {
        $sql = "SELECT * FROM usuarios WHERE usuario = :usuario";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':usuario', $usuario);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    public function verificarEmail($email) {
        $sql = "SELECT * FROM usuarios WHERE email = :email";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }
}
?>