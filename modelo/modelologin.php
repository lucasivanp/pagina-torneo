<?php
require_once 'modelo/conexion.php';
class login{

    function __construct() {
        $this->conexion = new conexion();
        $this->conexion->conectar();
    }
    public function login($email,$password)
    {
        $sql = "SELECT * FROM usuarios WHERE email = :email AND password = :password";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $password);
        $stmt->execute();
        
        // Verifica si se encontró al menos un registro
        if ($stmt->rowCount() > 0) {
            return true; // Credenciales válidas
        } else {
            return false; // Credenciales inválidas
        }
        
        $stmt->close();
    }
    

    /**
     * Verifica si un usuario existe en la base de datos
     * 
     * @param string $usuario Nombre de usuario a verificar
     * @return bool Retorna true si el usuario existe, false en caso contrario
     */
    public function verificarUsuario($usuario) {
        $sql = "SELECT * FROM usuarios WHERE usuario = :usuario";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bindParam(':usuario', $usuario);
        $stmt->execute();
        
        // Verifica si se encontró al menos un registro
        if ($stmt->rowCount() > 0) {
            return true; // El usuario existe
        } else {
            return false; // El usuario no existe
        }
        
        $stmt->close();
    }
    /**
     * Verifica las credenciales de un usuario
     * 
     * @param string $usuario Nombre de usuario
     * @param string $clave Contraseña del usuario
     * @return bool Retorna true si las credenciales son válidas, false en caso contrario
     */
    public function verificarCredenciales($usuario, $clave) {
        $sql = "SELECT * FROM usuarios WHERE usuario = :usuario AND clave = :clave";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bindParam(':usuario', $usuario);
        $stmt->bindParam(':clave', $clave);
        $stmt->execute();
        
        // Verifica si se encontró al menos un registro
        if ($stmt->rowCount() > 0) {
            return true; // Credenciales válidas
        } else {
            return false; // Credenciales inválidas
        }
        
        $stmt->close();
    }
    /**
     * Cierra la conexión a la base de datos
     */
    public function cerrarConexion() {
        $this->conexion->desconectar();
    }       
}