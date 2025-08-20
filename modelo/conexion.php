<?php
require_once dirname(__FILE__) . '/../config.php';

class Conexion {
    public $conexion;

    /**
     * Establece la conexión con la base de datos
     * 
     * Crea una conexión con la base de datos utilizando PDO y
     * establece la configuración para que se muestren los errores
     * de forma detallada.
     * 
     * @throws PDOException Si no se puede establecer la conexión con la base de datos
     */
    public function conectar() {
        try {
            // Establecer la conexión con la base de datos
            $sdn = "mysql:host=localhost;dbname=".DB_NAME;
            $opciones= array(
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8", // Establecer la codificación de caracteres a UTF-8
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // Establecer el modo de error a excepción
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC // Establecer el modo de recuperación por defecto a asociativo
            );
            $this->conexion = new PDO($sdn, DB_USER, DB_PASS,);
            //echo "exito";
            return $this->conexion;
        } catch (PDOException $e) {
            echo "Error de conexión: " . $e->getMessage() . "\n";
            echo "Código de error: " . $e->getCode() . "\n";
            echo "Archivo y línea: " . $e->getFile() . ":" . $e->getLine() . "\n";
// Manejar la excepción de conexión
            throw new PDOException("Error al conectar a la base de datos: " . $e->getMessage());
        }
    }

    /**
     * Cierra la conexión establecida con la base de datos
     * 
     * Cierra la conexión con la base de datos y establece la variable
     * $conexion en null.
     */
    public function desconectar() {
        // Cerrar la conexión establecida
        $this->conexion = null;
    }
}

?>
