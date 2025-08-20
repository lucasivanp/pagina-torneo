<?php
require_once 'conexion.php';
class Registro{
    private $pdo;
    private $conexion;
    public function __construct() {
        $this->conexion = new Conexion();
        $this->pdo = $this->conexion->conectar();
    }

    public function registrarUsuario($usuario, $password, $email, $rol, $fecha_registro, $fecha_nacimiento, $dni) {
        $sql = "INSERT INTO usuarios (usuario, password, email, rol, fecha_registro, fecha_nacimiento, dni, foto_perfil) 
                VALUES (:usuario, :password, :email, :rol, :fecha_registro, :fecha_nacimiento, :dni, :foto_perfil)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':usuario', $usuario);
        $stmt->bindParam(':password', $password);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':rol', $rol);
        $stmt->bindParam(':fecha_registro', $fecha_registro);
        $stmt->bindParam(':fecha_nacimiento', $fecha_nacimiento);
        $stmt->bindParam(':dni', $dni);
        $foto_perfil = 'default.jpg';
        $stmt->bindParam(':foto_perfil', $foto_perfil);

        try {
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                return true;
            } else {
                return false;
            }
        } catch (PDOException $e) {
            echo "Error en la consulta SQL: " . $e->getMessage();
            return false;
        }
        $stmt = null;
    }
}
