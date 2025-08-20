<?php
session_start();

class Auth {
    
    /**
     * Verifica si el usuario está autenticado
     */
    public static function isAuthenticated() {
        return isset($_SESSION['id']) && isset($_SESSION['login']);
    }
    
    /**
     * Verifica si el usuario es administrador
     */
    public static function isAdmin() {
        return self::isAuthenticated() && isset($_SESSION['rol']) && $_SESSION['rol'] == 'admin';
    }
    
    /**
     * Verifica si el usuario es jugador (usuario común)
     */
    public static function isUser() {
        return self::isAuthenticated() && isset($_SESSION['rol']) && $_SESSION['rol'] == 'usuario';
    }
    
    /**
     * Obtiene el ID del usuario autenticado
     */
    public static function getUserId() {
        return $_SESSION['id'] ?? null;
    }
    
    /**
     * Obtiene el rol del usuario autenticado
     */
    public static function getUserRole() {
        return $_SESSION['rol'] ?? null;
    }
    
    /**
     * Obtiene el nombre de usuario
     */
    public static function getUsername() {
        return $_SESSION['usuario'] ?? null;
    }
    
    /**
     * Obtiene el email del usuario
     */
    public static function getUserEmail() {
        return $_SESSION['email'] ?? null;
    }
    
    /**
     * Requiere autenticación para acceder a una página
     */
    public static function requireAuth() {
        if (!self::isAuthenticated()) {
            header('Location: ' . urlsite . '?page=login&msg=Debes iniciar sesión para acceder a esta página');
            exit;
        }
    }
    
    /**
     * Requiere rol de administrador
     */
    public static function requireAdmin() {
        self::requireAuth();
        if (!self::isAdmin()) {
            header('Location: ' . urlsite . '?page=usuario-dashboard&msg=No tienes permisos para acceder a esta página');
            exit;
        }
    }
    
    /**
     * Requiere rol de usuario (jugador)
     */
    public static function requireUser() {
        self::requireAuth();
        if (!self::isUser()) {
            header('Location: ' . urlsite . '?page=admin&msg=No tienes permisos para acceder a esta página');
            exit;
        }
    }
    
    /**
     * Cierra la sesión del usuario
     */
    public static function logout() {
        session_unset();
        session_destroy();
        header('Location: ' . urlsite . '?page=login&msg=Sesión cerrada correctamente');
        exit;
    }
    
    /**
     * Verifica si el usuario puede acceder a un recurso específico
     */
    public static function canAccess($resource, $resourceId = null) {
        if (!self::isAuthenticated()) {
            return false;
        }
        
        // Los administradores pueden acceder a todo
        if (self::isAdmin()) {
            return true;
        }
        
        // Los usuarios solo pueden acceder a sus propios recursos
        switch ($resource) {
            case 'perfil':
                return $resourceId == self::getUserId();
            case 'inscripcion':
                // Verificar que la inscripción pertenece al usuario
                return self::belongsToUser('inscripciones', $resourceId);
            case 'resultado':
                // Verificar que el resultado pertenece al usuario
                return self::belongsToUser('inscripciones', $resourceId);
            default:
                return false;
        }
    }
    
    /**
     * Verifica si un recurso pertenece al usuario autenticado
     */
    private static function belongsToUser($table, $resourceId) {
        if (!$resourceId || !self::isAuthenticated()) {
            return false;
        }
        
        try {
            require_once 'modelo/conexion.php';
            $conexion = new Conexion();
            $pdo = $conexion->conectar();
            
            $stmt = $pdo->prepare("SELECT id FROM $table WHERE id = ? AND usuario_id = ?");
            $stmt->execute([$resourceId, self::getUserId()]);
            
            return $stmt->rowCount() > 0;
        } catch (Exception $e) {
            error_log("Error verificando pertenencia: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Genera un token CSRF
     */
    public static function generateCSRFToken() {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
    
    /**
     * Verifica un token CSRF
     */
    public static function verifyCSRFToken($token) {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }
}
?> 