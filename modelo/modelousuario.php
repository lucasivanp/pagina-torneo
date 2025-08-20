<?php
require_once 'conexion.php';

class Usuario {
    private $conexion;
    private $pdo;

    public function __construct() {
        $this->conexion = new Conexion();
        $this->pdo = $this->conexion->conectar();
    }

    public function obtenerUsuarioPorId($usuario_id) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
            $stmt->execute([$usuario_id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener usuario: " . $e->getMessage());
            return null;
        }
    }

    public function obtenerUsuarioPorEmail($email) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
            $stmt->execute([$email]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener usuario por email: " . $e->getMessage());
            return null;
        }
    }

    public function actualizarPerfil($usuario_id, $usuario, $email, $dni = null, $fecha_nacimiento = null, $telefono = null, $direccion = null, $nuevo_password = null, $foto_perfil = null) {
        try {
            // Construir query dinámicamente
            $campos = [];
            $valores = [];

            if (!empty($usuario)) {
                $campos[] = "usuario = ?";
                $valores[] = $usuario;
            }

            if (!empty($email)) {
                $campos[] = "email = ?";
                $valores[] = $email;
            }

            if (!empty($dni)) {
                $campos[] = "dni = ?";
                $valores[] = $dni;
            }

            if (!empty($fecha_nacimiento)) {
                $campos[] = "fecha_nacimiento = ?";
                $valores[] = $fecha_nacimiento;
            }

            if (!empty($telefono)) {
                $campos[] = "telefono = ?";
                $valores[] = $telefono;
            }

            if (!empty($direccion)) {
                $campos[] = "direccion = ?";
                $valores[] = $direccion;
            }

            if (!empty($nuevo_password)) {
                $campos[] = "password = ?";
                $valores[] = password_hash($nuevo_password, PASSWORD_DEFAULT);
            }

            if (!empty($foto_perfil)) {
                $campos[] = "foto_perfil = ?";
                $valores[] = $foto_perfil;
            }

            if (empty($campos)) {
                return false;
            }

            $valores[] = $usuario_id;
            $sql = "UPDATE usuarios SET " . implode(", ", $campos) . " WHERE id = ?";
            
            $stmt = $this->pdo->prepare($sql);
            $resultado = $stmt->execute($valores);

            return $resultado;
        } catch (PDOException $e) {
            error_log("Error al actualizar perfil: " . $e->getMessage());
            return false;
        }
    }

    public function cambiarPassword($usuario_id, $nuevo_password) {
        try {
            $password_hash = password_hash($nuevo_password, PASSWORD_DEFAULT);
            $stmt = $this->pdo->prepare("UPDATE usuarios SET password = ? WHERE id = ?");
            $resultado = $stmt->execute([$password_hash, $usuario_id]);
            return $resultado;
        } catch (PDOException $e) {
            error_log("Error al cambiar password: " . $e->getMessage());
            return false;
        }
    }

    public function obtenerEstadisticasUsuario($usuario_id) {
        try {
            // Obtener partidos jugados
            $stmt = $this->pdo->prepare("
                SELECT COUNT(*) as total_partidos,
                       SUM(CASE WHEN pt.resultado_p1 > pt.resultado_p2 THEN 1 ELSE 0 END) as victorias
                FROM partidos pt
                JOIN parejas p ON (pt.pareja1_id = p.id OR pt.pareja2_id = p.id)
                WHERE p.jugador1_id = ? OR p.jugador2_id = ?
            ");
            $stmt->execute([$usuario_id, $usuario_id]);
            $partidos = $stmt->fetch(PDO::FETCH_ASSOC);

            // Obtener torneos jugados
            $stmt = $this->pdo->prepare("
                SELECT COUNT(DISTINCT i.torneo_id) as total_torneos
                FROM inscripciones i
                JOIN parejas p ON i.pareja_id = p.id
                WHERE p.jugador1_id = ? OR p.jugador2_id = ?
            ");
            $stmt->execute([$usuario_id, $usuario_id]);
            $torneos = $stmt->fetch(PDO::FETCH_ASSOC);

            // Obtener parejas formadas
            $stmt = $this->pdo->prepare("
                SELECT COUNT(*) as total_parejas
                FROM parejas
                WHERE jugador1_id = ? OR jugador2_id = ?
            ");
            $stmt->execute([$usuario_id, $usuario_id]);
            $parejas = $stmt->fetch(PDO::FETCH_ASSOC);

            return [
                'partidos' => $partidos,
                'torneos' => $torneos,
                'parejas' => $parejas
            ];
        } catch (PDOException $e) {
            error_log("Error al obtener estadísticas: " . $e->getMessage());
            return ['partidos' => [], 'torneos' => [], 'parejas' => []];
        }
    }

    public function obtenerParejasUsuario($usuario_id) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT p.*, u1.usuario as jugador1_nombre, u2.usuario as jugador2_nombre
                FROM parejas p
                JOIN usuarios u1 ON p.jugador1_id = u1.id
                JOIN usuarios u2 ON p.jugador2_id = u2.id
                WHERE p.jugador1_id = ? OR p.jugador2_id = ?
            ");
            $stmt->execute([$usuario_id, $usuario_id]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener parejas: " . $e->getMessage());
            return [];
        }
    }

    public function obtenerPartidosUsuario($usuario_id) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT pt.*, t.nombre as torneo_nombre, f.nombre as fase_nombre,
                       p1.nombre_equipo as pareja1_nombre, p2.nombre_equipo as pareja2_nombre,
                       u1.usuario as jugador1_pareja1, u2.usuario as jugador2_pareja1,
                       u3.usuario as jugador1_pareja2, u4.usuario as jugador2_pareja2
                FROM partidos pt
                JOIN torneos t ON pt.torneo_id = t.id
                JOIN fases f ON pt.fase_id = f.id
                JOIN parejas p1 ON pt.pareja1_id = p1.id
                JOIN parejas p2 ON pt.pareja2_id = p2.id
                JOIN usuarios u1 ON p1.jugador1_id = u1.id
                JOIN usuarios u2 ON p1.jugador2_id = u2.id
                JOIN usuarios u3 ON p2.jugador1_id = u3.id
                JOIN usuarios u4 ON p2.jugador2_id = u4.id
                WHERE p1.jugador1_id = ? OR p1.jugador2_id = ? 
                   OR p2.jugador1_id = ? OR p2.jugador2_id = ?
                ORDER BY pt.fecha DESC
            ");
            $stmt->execute([$usuario_id, $usuario_id, $usuario_id, $usuario_id]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener partidos: " . $e->getMessage());
            return [];
        }
    }

    public function verificarEmailExistente($email, $usuario_id = null) {
        try {
            $sql = "SELECT id FROM usuarios WHERE email = ?";
            $params = [$email];
            
            if ($usuario_id) {
                $sql .= " AND id != ?";
                $params[] = $usuario_id;
            }
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            error_log("Error al verificar email: " . $e->getMessage());
            return false;
        }
    }

    public function obtenerTodosLosUsuarios() {
        try {
            $stmt = $this->pdo->prepare("SELECT id, usuario, email, rol, fecha_registro FROM usuarios ORDER BY usuario");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener usuarios: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtiene usuarios para administración con filtros
     */
    public function obtenerUsuariosAdmin($filtro_rol = '', $filtro_estado = '', $filtro_buscar = '') {
        try {
            $sql = "
                SELECT id, usuario, email, dni, telefono, fecha_nacimiento, direccion, foto_perfil,
                       rol, estado, fecha_registro, ultima_sesion
                FROM usuarios 
                WHERE 1=1
            ";
            
            $params = [];
            
            if (!empty($filtro_rol)) {
                $sql .= " AND rol = ?";
                $params[] = $filtro_rol;
            }
            
            if (!empty($filtro_estado)) {
                $sql .= " AND estado = ?";
                $params[] = $filtro_estado;
            }
            
            if (!empty($filtro_buscar)) {
                $sql .= " AND (usuario LIKE ? OR email LIKE ? OR dni LIKE ?)";
                $buscar = "%$filtro_buscar%";
                $params[] = $buscar;
                $params[] = $buscar;
                $params[] = $buscar;
            }
            
            $sql .= " ORDER BY fecha_registro DESC";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener usuarios para admin: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Crea un nuevo usuario
     */
    public function crearUsuario($datos) {
        try {
            $stmt = $this->pdo->prepare("
                INSERT INTO usuarios (usuario, email, password, dni, fecha_nacimiento, telefono, 
                                    direccion, rol, estado, fecha_registro) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
            ");
            
            $password_hash = password_hash($datos['password'], PASSWORD_DEFAULT);
            
            $resultado = $stmt->execute([
                $datos['usuario'],
                $datos['email'],
                $password_hash,
                $datos['dni'] ?: null,
                $datos['fecha_nacimiento'] ?: null,
                $datos['telefono'] ?: null,
                $datos['direccion'] ?: null,
                $datos['rol'],
                $datos['estado']
            ]);
            
            return $resultado ? $this->pdo->lastInsertId() : false;
        } catch (PDOException $e) {
            error_log("Error al crear usuario: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Actualiza un usuario desde administración
     */
    public function actualizarUsuarioAdmin($usuario_id, $datos) {
        try {
            // Construir query dinámicamente
            $campos = [];
            $valores = [];

            if (isset($datos['usuario'])) {
                $campos[] = "usuario = ?";
                $valores[] = $datos['usuario'];
            }

            if (isset($datos['email'])) {
                $campos[] = "email = ?";
                $valores[] = $datos['email'];
            }

            if (isset($datos['dni'])) {
                $campos[] = "dni = ?";
                $valores[] = $datos['dni'] ?: null;
            }

            if (isset($datos['fecha_nacimiento'])) {
                $campos[] = "fecha_nacimiento = ?";
                $valores[] = $datos['fecha_nacimiento'] ?: null;
            }

            if (isset($datos['telefono'])) {
                $campos[] = "telefono = ?";
                $valores[] = $datos['telefono'] ?: null;
            }

            if (isset($datos['direccion'])) {
                $campos[] = "direccion = ?";
                $valores[] = $datos['direccion'] ?: null;
            }

            if (isset($datos['rol'])) {
                $campos[] = "rol = ?";
                $valores[] = $datos['rol'];
            }

            if (isset($datos['estado'])) {
                $campos[] = "estado = ?";
                $valores[] = $datos['estado'];
            }

            if (isset($datos['password']) && !empty($datos['password'])) {
                $campos[] = "password = ?";
                $valores[] = password_hash($datos['password'], PASSWORD_DEFAULT);
            }

            if (empty($campos)) {
                return false;
            }

            $valores[] = $usuario_id;
            $sql = "UPDATE usuarios SET " . implode(", ", $campos) . " WHERE id = ?";
            
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute($valores);
        } catch (PDOException $e) {
            error_log("Error al actualizar usuario admin: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Elimina un usuario
     */
    public function eliminarUsuario($usuario_id) {
        try {
            // Verificar si el usuario tiene inscripciones o parejas
            $stmt = $this->pdo->prepare("
                SELECT 
                    (SELECT COUNT(*) FROM inscripciones_individuales WHERE usuario_id = ?) as inscripciones,
                    (SELECT COUNT(*) FROM parejas WHERE jugador1_id = ? OR jugador2_id = ?) as parejas
            ");
            $stmt->execute([$usuario_id, $usuario_id, $usuario_id]);
            $dependencias = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($dependencias['inscripciones'] > 0 || $dependencias['parejas'] > 0) {
                // Si tiene dependencias, solo desactivar
                $stmt = $this->pdo->prepare("UPDATE usuarios SET estado = 'inactivo' WHERE id = ?");
                return $stmt->execute([$usuario_id]);
            } else {
                // Si no tiene dependencias, eliminar completamente
                $stmt = $this->pdo->prepare("DELETE FROM usuarios WHERE id = ?");
                return $stmt->execute([$usuario_id]);
            }
        } catch (PDOException $e) {
            error_log("Error al eliminar usuario: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtiene estadísticas de usuarios para el dashboard
     */
    public function obtenerEstadisticasUsuarios() {
        try {
            $stmt = $this->pdo->prepare("
                SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN rol = 'usuario' THEN 1 ELSE 0 END) as usuarios,
                    SUM(CASE WHEN rol = 'admin' THEN 1 ELSE 0 END) as administradores,
                    SUM(CASE WHEN estado = 'activo' THEN 1 ELSE 0 END) as activos,
                    SUM(CASE WHEN estado = 'inactivo' THEN 1 ELSE 0 END) as inactivos
                FROM usuarios
            ");
            
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener estadísticas de usuarios: " . $e->getMessage());
            return ['total' => 0, 'usuarios' => 0, 'administradores' => 0, 'activos' => 0, 'inactivos' => 0];
        }
    }
}
?> 