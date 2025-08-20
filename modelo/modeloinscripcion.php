<?php
require_once 'conexion.php';

class Inscripcion {
    private $conexion;
    private $pdo;

    public function __construct() {
        $this->conexion = new Conexion();
        $this->pdo = $this->conexion->conectar();
    }

    /**
     * Inscribe un usuario individual a un torneo (nuevo sistema)
     */
    public function inscribirUsuarioIndividual($torneo_id, $usuario_id, $observaciones = '') {
        try {
            // Verificar que el usuario existe
            $stmt = $this->pdo->prepare("SELECT id FROM usuarios WHERE id = ?");
            $stmt->execute([$usuario_id]);
            
            if ($stmt->rowCount() == 0) {
                return false; // Usuario no existe
            }

            // Verificar que el torneo existe y está activo
            $stmt = $this->pdo->prepare("SELECT id FROM torneos WHERE id = ? AND estado = 'pendiente'");
            $stmt->execute([$torneo_id]);
            
            if ($stmt->rowCount() == 0) {
                return false; // Torneo no existe o no está disponible
            }

            // Crear inscripción individual (sin pareja)
            $stmt = $this->pdo->prepare("
                INSERT INTO inscripciones_individuales (torneo_id, usuario_id, observaciones, estado, fecha_inscripcion) 
                VALUES (?, ?, ?, 'pendiente', NOW())
            ");
            $resultado = $stmt->execute([$torneo_id, $usuario_id, $observaciones]);

            return $resultado ? $this->pdo->lastInsertId() : false;
        } catch (PDOException $e) {
            error_log("Error en inscripción individual: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtiene usuarios inscritos individualmente a un torneo
     */
    public function obtenerUsuariosInscritosTorneo($torneo_id) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT ui.*, u.usuario, u.email
                FROM inscripciones_individuales ui
                JOIN usuarios u ON ui.usuario_id = u.id
                WHERE ui.torneo_id = ? AND ui.estado = 'pendiente'
                ORDER BY ui.fecha_inscripcion ASC
            ");
            $stmt->execute([$torneo_id]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener usuarios inscritos: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtiene usuarios disponibles para formar pareja
     */
    public function obtenerUsuariosDisponiblesParaPareja($torneo_id, $usuario_actual_id, $filtro_nivel = '', $filtro_categoria = '') {
        try {
            $sql = "
                SELECT ui.*, u.usuario, u.email
                FROM inscripciones_individuales ui
                JOIN usuarios u ON ui.usuario_id = u.id
                WHERE ui.torneo_id = ? 
                AND ui.usuario_id != ? 
                AND ui.estado = 'pendiente'
                AND NOT EXISTS (
                    SELECT 1 FROM solicitudes_pareja sp 
                    WHERE sp.torneo_id = ui.torneo_id 
                    AND ((sp.usuario_origen_id = ? AND sp.usuario_destino_id = ui.usuario_id) 
                         OR (sp.usuario_origen_id = ui.usuario_id AND sp.usuario_destino_id = ?))
                )
            ";
            
            $params = [$torneo_id, $usuario_actual_id, $usuario_actual_id, $usuario_actual_id];
            
            // Nota: Los filtros de nivel y categoría se han removido temporalmente
            // hasta confirmar qué columnas existen en la tabla usuarios
            
            $sql .= " ORDER BY ui.fecha_inscripcion ASC";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener usuarios disponibles: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtiene solicitudes pendientes enviadas por el usuario
     */
    public function obtenerSolicitudesPendientes($usuario_id, $torneo_id) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT sp.*, u.usuario as usuario_destino
                FROM solicitudes_pareja sp
                JOIN usuarios u ON sp.usuario_destino_id = u.id
                WHERE sp.usuario_origen_id = ? AND sp.torneo_id = ? AND sp.estado = 'pendiente'
                ORDER BY sp.fecha_solicitud DESC
            ");
            $stmt->execute([$usuario_id, $torneo_id]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener solicitudes pendientes: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtiene solicitudes recibidas por el usuario
     */
    public function obtenerSolicitudesRecibidas($usuario_id, $torneo_id) {
        try {
            if ($torneo_id === null) {
                // Obtener solicitudes de todos los torneos
                $stmt = $this->pdo->prepare("
                    SELECT sp.*, u.usuario as usuario_origen_nombre, t.nombre as torneo_nombre
                    FROM solicitudes_pareja sp
                    JOIN usuarios u ON sp.usuario_origen_id = u.id
                    JOIN torneos t ON sp.torneo_id = t.id
                    WHERE sp.usuario_destino_id = ? AND sp.estado = 'pendiente'
                    ORDER BY sp.fecha_solicitud DESC
                ");
                $stmt->execute([$usuario_id]);
            } else {
                // Obtener solicitudes de un torneo específico
                $stmt = $this->pdo->prepare("
                    SELECT sp.*, u.usuario as usuario_origen_nombre, t.nombre as torneo_nombre
                    FROM solicitudes_pareja sp
                    JOIN usuarios u ON sp.usuario_origen_id = u.id
                    JOIN torneos t ON sp.torneo_id = t.id
                    WHERE sp.usuario_destino_id = ? AND sp.torneo_id = ? AND sp.estado = 'pendiente'
                    ORDER BY sp.fecha_solicitud DESC
                ");
                $stmt->execute([$usuario_id, $torneo_id]);
            }
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener solicitudes recibidas: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtiene solicitudes recibidas después de un timestamp específico
     */
    public function obtenerSolicitudesRecibidasDespuesDe($usuario_id, $timestamp) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT sp.*, u.usuario as usuario_origen_nombre, t.nombre as torneo_nombre
                FROM solicitudes_pareja sp
                JOIN usuarios u ON sp.usuario_origen_id = u.id
                JOIN torneos t ON sp.torneo_id = t.id
                WHERE sp.usuario_destino_id = ? AND sp.estado = 'pendiente' 
                AND sp.fecha_solicitud > FROM_UNIXTIME(?)
                ORDER BY sp.fecha_solicitud DESC
            ");
            $stmt->execute([$usuario_id, $timestamp]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener solicitudes recibidas después de timestamp: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Inscribe una pareja completa en un torneo (método original)
     */
    public function inscribirParejaCompleta($torneo_id, $jugador1_id, $jugador2_id, $nombre_equipo = null) {
        try {
            // Verificar que ambos usuarios existen
            $stmt = $this->pdo->prepare("SELECT id FROM usuarios WHERE id IN (?, ?)");
            $stmt->execute([$jugador1_id, $jugador2_id]);
            
            if ($stmt->rowCount() != 2) {
                return false; // Uno o ambos usuarios no existen
            }

            // Verificar que el torneo existe y está activo
            $stmt = $this->pdo->prepare("SELECT id FROM torneos WHERE id = ? AND estado = 'pendiente'");
            $stmt->execute([$torneo_id]);
            
            if ($stmt->rowCount() == 0) {
                return false; // Torneo no existe o no está disponible
            }

            // Crear la pareja
            $stmt = $this->pdo->prepare("INSERT INTO parejas (jugador1_id, jugador2_id, nombre_equipo) VALUES (?, ?, ?)");
            $resultado = $stmt->execute([$jugador1_id, $jugador2_id, $nombre_equipo]);
            
            if (!$resultado) {
                return false;
            }
            
            $pareja_id = $this->pdo->lastInsertId();

            // Inscribir la pareja al torneo
            $stmt = $this->pdo->prepare("INSERT INTO inscripciones (torneo_id, pareja_id) VALUES (?, ?)");
            $resultado = $stmt->execute([$torneo_id, $pareja_id]);

            return $resultado;
        } catch (PDOException $e) {
            error_log("Error en inscripción: " . $e->getMessage());
            return false;
        }
    }

    public function obtenerInscripcionesUsuario($usuario_id) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT i.*, t.nombre as torneo_nombre, t.fecha_inicio, t.fecha_fin, t.estado as torneo_estado,
                       t.categoria, t.nivel, t.hora_inicio, t.complejo,
                       p.nombre_equipo, 
                       u1.usuario as jugador1_nombre, u2.usuario as jugador2_nombre,
                       '' as resultado_final,
                       0 as premio_ganado
                FROM inscripciones i
                JOIN torneos t ON i.torneo_id = t.id
                JOIN parejas p ON i.pareja_id = p.id
                JOIN usuarios u1 ON p.jugador1_id = u1.id
                JOIN usuarios u2 ON p.jugador2_id = u2.id
                WHERE p.jugador1_id = ? OR p.jugador2_id = ?
                ORDER BY i.fecha_inscripcion DESC
            ");
            $stmt->execute([$usuario_id, $usuario_id]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener inscripciones: " . $e->getMessage());
            return [];
        }
    }

    public function obtenerTorneosDisponibles() {
        try {
            $stmt = $this->pdo->prepare("
                SELECT * FROM torneos 
                WHERE estado = 'pendiente' 
                AND fecha_inicio >= CURDATE()
                ORDER BY fecha_inicio ASC
            ");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener torneos disponibles: " . $e->getMessage());
            return [];
        }
    }

    public function obtenerTorneoPorId($torneo_id) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM torneos WHERE id = ?");
            $stmt->execute([$torneo_id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener torneo: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Verifica si un usuario ya está inscrito en un torneo
     */
    public function verificarInscripcion($usuario_id, $torneo_id) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT COUNT(*) as total
                FROM inscripciones i
                JOIN parejas p ON i.pareja_id = p.id
                WHERE i.torneo_id = ? AND (p.jugador1_id = ? OR p.jugador2_id = ?)
            ");
            $stmt->execute([$torneo_id, $usuario_id, $usuario_id]);
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            return $resultado['total'] > 0;
        } catch (PDOException $e) {
            error_log("Error verificando inscripción: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtiene todas las inscripciones de un torneo específico
     */
    public function obtenerInscripcionesTorneo($torneo_id) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT i.*, p.nombre_equipo, p.jugador1_id, p.jugador2_id,
                       u1.usuario as jugador1_nombre, u2.usuario as jugador2_nombre,
                       i.fecha_inscripcion
                FROM inscripciones i
                JOIN parejas p ON i.pareja_id = p.id
                JOIN usuarios u1 ON p.jugador1_id = u1.id
                JOIN usuarios u2 ON p.jugador2_id = u2.id
                WHERE i.torneo_id = ?
                ORDER BY i.fecha_inscripcion ASC
            ");
            $stmt->execute([$torneo_id]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error obteniendo inscripciones del torneo: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Crea una pareja (por ahora solo con el jugador principal)
     */
    public function crearPareja($jugador1_id, $jugador2_id = null, $nombre_equipo = null) {
        try {
            // Si no hay jugador2, usar el mismo jugador1 (temporal)
            if (!$jugador2_id) {
                $jugador2_id = $jugador1_id;
            }
            
            $stmt = $this->pdo->prepare("
                INSERT INTO parejas (jugador1_id, jugador2_id, nombre_equipo) 
                VALUES (?, ?, ?)
            ");
            $stmt->execute([$jugador1_id, $jugador2_id, $nombre_equipo]);
            return $this->pdo->lastInsertId();
        } catch (PDOException $e) {
            error_log("Error creando pareja: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Inscribe una pareja en un torneo
     */
    public function inscribirPareja($torneo_id, $pareja_id) {
        try {
            $stmt = $this->pdo->prepare("
                INSERT INTO inscripciones (torneo_id, pareja_id, fecha_inscripcion) 
                VALUES (?, ?, NOW())
            ");
            $stmt->execute([$torneo_id, $pareja_id]);
            return $this->pdo->lastInsertId();
        } catch (PDOException $e) {
            error_log("Error inscribiendo pareja: " . $e->getMessage());
            return false;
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
                       p1.nombre_equipo as pareja1_nombre, p2.nombre_equipo as pareja2_nombre
                FROM partidos pt
                JOIN torneos t ON pt.torneo_id = t.id
                JOIN fases f ON pt.fase_id = f.id
                JOIN parejas p1 ON pt.pareja1_id = p1.id
                JOIN parejas p2 ON pt.pareja2_id = p2.id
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
            $stats = $stmt->fetch(PDO::FETCH_ASSOC);

            // Obtener torneos jugados
            $stmt = $this->pdo->prepare("
                SELECT COUNT(DISTINCT i.torneo_id) as total_torneos
                FROM inscripciones i
                JOIN parejas p ON i.pareja_id = p.id
                WHERE p.jugador1_id = ? OR p.jugador2_id = ?
            ");
            $stmt->execute([$usuario_id, $usuario_id]);
            $torneos = $stmt->fetch(PDO::FETCH_ASSOC);

            return [
                'partidos' => $stats,
                'torneos' => $torneos
            ];
        } catch (PDOException $e) {
            error_log("Error al obtener estadísticas: " . $e->getMessage());
            return ['partidos' => [], 'torneos' => []];
        }
    }
    
    /**
     * Obtiene las inscripciones individuales de un usuario
     */
    public function obtenerInscripcionesIndividualesUsuario($usuario_id) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT ui.*, t.nombre as torneo_nombre, t.fecha_inicio, t.fecha_fin, 
                       t.estado as torneo_estado, t.categoria, t.nivel
                FROM inscripciones_individuales ui
                JOIN torneos t ON ui.torneo_id = t.id
                WHERE ui.usuario_id = ?
                ORDER BY ui.fecha_inscripcion DESC
            ");
            $stmt->execute([$usuario_id]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener inscripciones individuales del usuario: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtiene la conexión PDO para uso externo
     */
    public function getPdo() {
        return $this->pdo;
    }

    /**
     * Obtiene todas las inscripciones para administración con filtros
     */
    public function obtenerInscripcionesAdmin($filtro_torneo = '', $filtro_estado = '', $filtro_buscar = '') {
        try {
            $sql = "
                SELECT ui.*, u.usuario, u.email, u.dni, u.telefono, u.fecha_nacimiento, u.foto_perfil,
                       t.nombre as nombre_torneo, t.fecha_inicio as fecha_torneo
                FROM inscripciones_individuales ui
                JOIN usuarios u ON ui.usuario_id = u.id
                JOIN torneos t ON ui.torneo_id = t.id
                WHERE 1=1
            ";
            
            $params = [];
            
            if (!empty($filtro_torneo)) {
                $sql .= " AND ui.torneo_id = ?";
                $params[] = $filtro_torneo;
            }
            
            if (!empty($filtro_estado)) {
                $sql .= " AND ui.estado = ?";
                $params[] = $filtro_estado;
            }
            
            if (!empty($filtro_buscar)) {
                $sql .= " AND (u.usuario LIKE ? OR u.email LIKE ? OR u.dni LIKE ?)";
                $buscar = "%$filtro_buscar%";
                $params[] = $buscar;
                $params[] = $buscar;
                $params[] = $buscar;
            }
            
            $sql .= " ORDER BY ui.fecha_inscripcion DESC";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener inscripciones para admin: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Cambia el estado de una inscripción
     */
    public function cambiarEstadoInscripcion($inscripcion_id, $nuevo_estado) {
        try {
            $estados_validos = ['pendiente', 'confirmada', 'cancelada'];
            
            if (!in_array($nuevo_estado, $estados_validos)) {
                return false;
            }
            
            $stmt = $this->pdo->prepare("
                UPDATE inscripciones_individuales 
                SET estado = ? 
                WHERE id = ?
            ");
            
            return $stmt->execute([$nuevo_estado, $inscripcion_id]);
        } catch (PDOException $e) {
            error_log("Error al cambiar estado de inscripción: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtiene detalles completos de una inscripción
     */
    public function obtenerDetallesInscripcion($inscripcion_id) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT ui.*, u.usuario, u.email, u.dni, u.telefono, u.fecha_nacimiento, u.foto_perfil,
                       t.nombre as nombre_torneo, t.fecha_inicio as fecha_torneo, t.categoria, t.nivel
                FROM inscripciones_individuales ui
                JOIN usuarios u ON ui.usuario_id = u.id
                JOIN torneos t ON ui.torneo_id = t.id
                WHERE ui.id = ?
            ");
            
            $stmt->execute([$inscripcion_id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener detalles de inscripción: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Obtiene estadísticas de inscripciones para el dashboard
     */
    public function obtenerEstadisticasInscripciones() {
        try {
            $stmt = $this->pdo->prepare("
                SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN estado = 'pendiente' THEN 1 ELSE 0 END) as pendientes,
                    SUM(CASE WHEN estado = 'confirmada' THEN 1 ELSE 0 END) as confirmadas,
                    SUM(CASE WHEN estado = 'cancelada' THEN 1 ELSE 0 END) as canceladas
                FROM inscripciones_individuales
            ");
            
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener estadísticas de inscripciones: " . $e->getMessage());
            return ['total' => 0, 'pendientes' => 0, 'confirmadas' => 0, 'canceladas' => 0];
        }
    }
}
?> 