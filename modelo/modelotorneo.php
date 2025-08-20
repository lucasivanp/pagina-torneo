<?php
require_once 'modelo/conexion.php';

class Torneo {
    private $pdo;

    public function __construct() {
        $this->pdo = (new Conexion())->conectar();
    }

    // Obtener todos los torneos con información adicional
    public function obtenerTodos($filtros = []) {
        // Primero verificar qué columnas existen en la tabla usuarios
        try {
            $checkColumns = $this->pdo->query("SHOW COLUMNS FROM usuarios LIKE 'usuario'");
            $hasUsuario = $checkColumns->rowCount() > 0;
            
            $checkColumns = $this->pdo->query("SHOW COLUMNS FROM usuarios LIKE 'email'");
            $hasEmail = $checkColumns->rowCount() > 0;
            
            // Construir SQL dinámicamente basado en las columnas disponibles
            $userFields = [];
            if ($hasUsuario) {
                $userFields[] = "u.usuario as creado_por_nombre";
            } elseif ($hasEmail) {
                $userFields[] = "u.email as creado_por_nombre";
            } else {
                $userFields[] = "'Usuario' as creado_por_nombre";
            }
            
            $userFieldsStr = implode(', ', $userFields);
            
            $sql = "SELECT t.*, $userFieldsStr,
                    COUNT(DISTINCT i.id) as total_inscripciones
                    FROM torneos t
                    LEFT JOIN usuarios u ON t.creado_por = u.id
                    LEFT JOIN inscripciones_torneos i ON t.id = i.torneo_id
                    WHERE 1=1";
            
            $params = [];
            
            // Aplicar filtros si existen
            if (!empty($filtros['estado'])) {
                $sql .= " AND t.estado = :estado";
                $params[':estado'] = $filtros['estado'];
            }
            
            if (!empty($filtros['categoria'])) {
                $sql .= " AND t.categoria = :categoria";
                $params[':categoria'] = $filtros['categoria'];
            }
            
            if (!empty($filtros['fecha_desde'])) {
                $sql .= " AND t.fecha_inicio >= :fecha_desde";
                $params[':fecha_desde'] = $filtros['fecha_desde'];
            }
            
            $sql .= " GROUP BY t.id ORDER BY t.fecha_inicio DESC";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            // Si hay error, devolver solo los torneos sin información de usuario
            $sql = "SELECT t.*, 'Usuario' as creado_por_nombre,
                    COUNT(DISTINCT i.id) as total_inscripciones
                    FROM torneos t
                    LEFT JOIN inscripciones_torneos i ON t.id = i.torneo_id
                    WHERE 1=1";
            
            $params = [];
            
            if (!empty($filtros['estado'])) {
                $sql .= " AND t.estado = :estado";
                $params[':estado'] = $filtros['estado'];
            }
            
            if (!empty($filtros['categoria'])) {
                $sql .= " AND t.categoria = :categoria";
                $params[':categoria'] = $filtros['categoria'];
            }
            
            if (!empty($filtros['fecha_desde'])) {
                $sql .= " AND t.fecha_inicio >= :fecha_desde";
                $params[':fecha_desde'] = $filtros['fecha_desde'];
            }
            
            $sql .= " GROUP BY t.id ORDER BY t.fecha_inicio DESC";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }



    // Obtener un torneo por ID
    public function obtenerPorId($id) {
        try {
            // Verificar qué columnas existen en la tabla usuarios
            $checkColumns = $this->pdo->query("SHOW COLUMNS FROM usuarios LIKE 'usuario'");
            $hasUsuario = $checkColumns->rowCount() > 0;
            
            $checkColumns = $this->pdo->query("SHOW COLUMNS FROM usuarios LIKE 'email'");
            $hasEmail = $checkColumns->rowCount() > 0;
            
            // Construir SQL dinámicamente
            $userFields = [];
            if ($hasUsuario) {
                $userFields[] = "u.usuario as creado_por_nombre";
            } elseif ($hasEmail) {
                $userFields[] = "u.email as creado_por_nombre";
            } else {
                $userFields[] = "'Usuario' as creado_por_nombre";
            }
            
            $userFieldsStr = implode(', ', $userFields);
            
            $sql = "SELECT t.*, $userFieldsStr
                    FROM torneos t
                    LEFT JOIN usuarios u ON t.creado_por = u.id
                    WHERE t.id = :id";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            // Si hay error, devolver solo el torneo sin información de usuario
            $sql = "SELECT t.*, 'Usuario' as creado_por_nombre
                    FROM torneos t
                    WHERE t.id = :id";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
    }

    // Crear nuevo torneo
    public function crear($datos) {
        try {
            $sql = "INSERT INTO torneos (
                nombre, descripcion, fecha_inicio, fecha_fin, hora_inicio, 
                complejo, canchas, categoria, nivel, 
                premio, precio_inscripcion, cantidad_parejas, 
                estado, direccion, imagen, creado_por
            ) VALUES (
                :nombre, :descripcion, :fecha_inicio, :fecha_fin, :hora_inicio,
                :complejo, :canchas, :categoria, :nivel,
                :premio, :precio_inscripcion, :cantidad_parejas,
                :estado, :direccion, :imagen, :creado_por
            )";
            
            $stmt = $this->pdo->prepare($sql);
            
            // Bind de parámetros
            $stmt->bindParam(':nombre', $datos['nombre']);
            $stmt->bindParam(':descripcion', $datos['descripcion']);
            $stmt->bindParam(':fecha_inicio', $datos['fecha_inicio']);
            $stmt->bindParam(':fecha_fin', $datos['fecha_fin']);
            $stmt->bindParam(':hora_inicio', $datos['hora_inicio']);
            $stmt->bindParam(':complejo', $datos['complejo']);
            $stmt->bindParam(':canchas', $datos['canchas']);
            $stmt->bindParam(':categoria', $datos['categoria']);
            $stmt->bindParam(':nivel', $datos['nivel']);
            $stmt->bindParam(':premio', $datos['premio']);
            $stmt->bindParam(':precio_inscripcion', $datos['precio_inscripcion']);
            $stmt->bindParam(':cantidad_parejas', $datos['cantidad_parejas']);
            $stmt->bindParam(':estado', $datos['estado']);
            $stmt->bindParam(':direccion', $datos['direccion']);
            $stmt->bindParam(':imagen', $datos['imagen']);
            $stmt->bindParam(':creado_por', $datos['creado_por']);
            $stmt->bindParam(':creado_por', $datos['creado_por']);
            
            $stmt->execute();
            return $this->pdo->lastInsertId();
            
        } catch (PDOException $e) {
            error_log("Error al crear torneo: " . $e->getMessage());
            return false;
        }
    }

    // Actualizar torneo
    public function actualizar($id, $datos) {
        try {
            error_log("Modelo: Actualizando torneo ID: " . $id);
            error_log("Modelo: Datos recibidos: " . print_r($datos, true));
            
            $sql = "UPDATE torneos SET 
                nombre = :nombre,
                descripcion = :descripcion,
                fecha_inicio = :fecha_inicio,
                fecha_fin = :fecha_fin,
                hora_inicio = :hora_inicio,
                complejo = :complejo,
                canchas = :canchas,
                categoria = :categoria,
                nivel = :nivel,
                premio = :premio,
                precio_inscripcion = :precio_inscripcion,
                cantidad_parejas = :cantidad_parejas,
                estado = :estado,
                direccion = :direccion,
                imagen = :imagen,
                fecha_modificacion = CURRENT_TIMESTAMP
                WHERE id = :id";
            
            error_log("Modelo: SQL generado: " . $sql);
            
            $stmt = $this->pdo->prepare($sql);
            
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->bindParam(':nombre', $datos['nombre']);
            $stmt->bindParam(':descripcion', $datos['descripcion']);
            $stmt->bindParam(':fecha_inicio', $datos['fecha_inicio']);
            $stmt->bindParam(':fecha_fin', $datos['fecha_fin']);
            $stmt->bindParam(':hora_inicio', $datos['hora_inicio']);
            $stmt->bindParam(':complejo', $datos['complejo']);
            $stmt->bindParam(':canchas', $datos['canchas']);
            $stmt->bindParam(':categoria', $datos['categoria']);
            $stmt->bindParam(':nivel', $datos['nivel']);
            $stmt->bindParam(':premio', $datos['premio']);
            $stmt->bindParam(':precio_inscripcion', $datos['precio_inscripcion']);
            $stmt->bindParam(':cantidad_parejas', $datos['cantidad_parejas']);
            $stmt->bindParam(':estado', $datos['estado']);
            $stmt->bindParam(':direccion', $datos['direccion']);
            $stmt->bindParam(':imagen', $datos['imagen']);
            
            error_log("Modelo: Parámetros vinculados, ejecutando consulta...");
            $resultado = $stmt->execute();
            error_log("Modelo: Resultado de execute(): " . ($resultado ? 'true' : 'false'));
            
            if (!$resultado) {
                error_log("Modelo: Error info: " . print_r($stmt->errorInfo(), true));
            }
            
            return $resultado;
            
        } catch (PDOException $e) {
            error_log("Error al actualizar torneo: " . $e->getMessage());
            error_log("Stack trace: " . $e->getTraceAsString());
            return false;
        }
    }

    // Eliminar torneo
    public function eliminar($id) {
        try {
            // Verificar si hay inscripciones
            $sql = "SELECT COUNT(*) as total FROM inscripciones_torneos WHERE torneo_id = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($result['total'] > 0) {
                // Si hay inscripciones, solo cambiar estado a finalizado
                $sql = "UPDATE torneos SET estado = 'finalizado' WHERE id = :id";
                $stmt = $this->pdo->prepare($sql);
                $stmt->bindParam(':id', $id, PDO::PARAM_INT);
                return $stmt->execute();
            } else {
                // Si no hay inscripciones, eliminar físicamente
                $sql = "DELETE FROM torneos WHERE id = :id";
                $stmt = $this->pdo->prepare($sql);
                $stmt->bindParam(':id', $id, PDO::PARAM_INT);
                return $stmt->execute();
            }
        } catch (PDOException $e) {
            error_log("Error al eliminar torneo: " . $e->getMessage());
            return false;
        }
    }

    // Obtener estadísticas de torneos
    public function obtenerEstadisticas() {
        $sql = "SELECT 
                COUNT(*) as total_torneos,
                COUNT(CASE WHEN estado = 'pendiente' THEN 1 END) as torneos_pendientes,
                COUNT(CASE WHEN estado = 'en_curso' THEN 1 END) as torneos_en_curso,
                COUNT(CASE WHEN estado = 'finalizado' THEN 1 END) as torneos_finalizados,
                SUM(CASE WHEN estado = 'pendiente' THEN cantidad_parejas - parejas_inscritas ELSE 0 END) as total_cupos_disponibles
                FROM torneos";
        
        $stmt = $this->pdo->query($sql);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Obtener inscripciones de un torneo
    public function obtenerInscripciones($torneo_id) {
        try {
            // Verificar qué columnas existen en la tabla usuarios
            $checkColumns = $this->pdo->query("SHOW COLUMNS FROM usuarios LIKE 'usuario'");
            $hasUsuario = $checkColumns->rowCount() > 0;
            
            $checkColumns = $this->pdo->query("SHOW COLUMNS FROM usuarios LIKE 'email'");
            $hasEmail = $checkColumns->rowCount() > 0;
            
            // Construir SQL dinámicamente
            $userFields = [];
            if ($hasUsuario) {
                $userFields[] = "u.usuario as username";
            } else {
                $userFields[] = "'Usuario' as username";
            }
            
            if ($hasEmail) {
                $userFields[] = "u.email as usuario_email";
            } else {
                $userFields[] = "'N/A' as usuario_email";
            }
            
            $userFieldsStr = implode(', ', $userFields);
            
            $sql = "SELECT i.*, $userFieldsStr
                    FROM inscripciones_torneos i
                    INNER JOIN usuarios u ON i.usuario_id = u.id
                    WHERE i.torneo_id = :torneo_id
                    ORDER BY i.id DESC";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':torneo_id', $torneo_id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            // Si hay error, devolver solo las inscripciones sin información de usuario
            $sql = "SELECT i.*, 'Usuario' as username, 'N/A' as usuario_email
                    FROM inscripciones_torneos i
                    WHERE i.torneo_id = :torneo_id
                    ORDER BY i.id DESC";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':torneo_id', $torneo_id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }

    // Calcular cupos máximos basado en categoría y cantidad de parejas
    private function calcularCuposMaximos($cantidad_parejas, $categoria) {
        // Si es individual, los cupos son iguales a la cantidad de jugadores
        if ($categoria == 'individual') {
            return $cantidad_parejas; // En individual, cantidad_parejas sería cantidad de jugadores
        }
        // Si es dobles o mixto, multiplicar por 2 (2 jugadores por pareja)
        return $cantidad_parejas * 2;
    }

    // Actualizar parejas inscritas
    public function actualizarParejasInscritas($torneo_id) {
        try {
            $sql = "UPDATE torneos t
                    SET parejas_inscritas = (
                        SELECT COUNT(*) FROM inscripciones 
                        WHERE torneo_id = :torneo_id
                    )
                    WHERE id = :torneo_id2";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':torneo_id', $torneo_id, PDO::PARAM_INT);
            $stmt->bindParam(':torneo_id2', $torneo_id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error actualizando parejas inscritas: " . $e->getMessage());
            return false;
        }
    }

    // Obtener torneos próximos
    public function obtenerProximos($limite = 5) {
        $sql = "SELECT t.*, 
                CONCAT(ROUND((t.parejas_inscritas / t.cantidad_parejas) * 100), '%') as porcentaje_ocupacion
                FROM torneos t
                WHERE t.estado = 'pendiente' 
                AND t.fecha_inicio >= CURDATE()
                ORDER BY t.fecha_inicio ASC
                LIMIT :limite";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':limite', $limite, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Actualiza el estado de un torneo
     */
    public function actualizarEstado($torneo_id, $nuevo_estado) {
        try {
            $stmt = $this->pdo->prepare("UPDATE torneos SET estado = ? WHERE id = ?");
            return $stmt->execute([$nuevo_estado, $torneo_id]);
        } catch (PDOException $e) {
            error_log("Error actualizando estado del torneo: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtiene todos los torneos disponibles para inscripción (excluyendo los que el usuario ya está inscrito)
     */
    public function obtenerTorneosDisponibles($usuario_id = null, $filtros = []) {
        try {
            $checkColumns = $this->pdo->query("SHOW COLUMNS FROM usuarios LIKE 'usuario'");
            $hasUsuario = $checkColumns->rowCount() > 0;
            
            $checkColumns = $this->pdo->query("SHOW COLUMNS FROM usuarios LIKE 'email'");
            $hasEmail = $checkColumns->rowCount() > 0;
            
            // Construir SQL dinámicamente basado en las columnas disponibles
            $userFields = [];
            if ($hasUsuario) {
                $userFields[] = "u.usuario as creado_por_nombre";
            } elseif ($hasEmail) {
                $userFields[] = "u.email as creado_por_nombre";
            } else {
                $userFields[] = "'Usuario' as creado_por_nombre";
            }
            
            $userFieldsStr = implode(', ', $userFields);
            
            if ($usuario_id) {
                // Si se especifica usuario_id, excluir torneos donde ya está inscrito
                $sql = "SELECT DISTINCT t.*, $userFieldsStr,
                        COUNT(DISTINCT i.id) as total_inscripciones
                        FROM torneos t
                        LEFT JOIN usuarios u ON t.creado_por = u.id
                        LEFT JOIN inscripciones_torneos i ON t.id = i.torneo_id
                        WHERE t.estado = 'pendiente' 
                        AND t.fecha_inicio >= CURDATE()
                        AND t.id NOT IN (
                            -- Torneos donde el usuario está inscrito individualmente
                            SELECT DISTINCT torneo_id 
                            FROM inscripciones_individuales 
                            WHERE usuario_id = :usuario_id
                            
                            UNION
                            
                            -- Torneos donde el usuario está inscrito como pareja
                            SELECT DISTINCT it.torneo_id
                            FROM inscripciones_torneos it
                            INNER JOIN parejas p ON it.pareja_id = p.id
                            WHERE p.jugador1_id = :usuario_id OR p.jugador2_id = :usuario_id
                        )";
                
                $params = [':usuario_id' => $usuario_id];
                
                // Aplicar filtros si existen
                if (!empty($filtros['categoria'])) {
                    $sql .= " AND t.categoria = :categoria";
                    $params[':categoria'] = $filtros['categoria'];
                }
                
                if (!empty($filtros['fecha_desde'])) {
                    $sql .= " AND t.fecha_inicio >= :fecha_desde";
                    $params[':fecha_desde'] = $filtros['fecha_desde'];
                }
                
                $sql .= " GROUP BY t.id ORDER BY t.fecha_inicio ASC";
                
                $stmt = $this->pdo->prepare($sql);
                $stmt->execute($params);
            } else {
                // Si no se especifica usuario_id, mostrar todos los torneos disponibles
                $sql = "SELECT t.*, $userFieldsStr,
                        COUNT(DISTINCT i.id) as total_inscripciones
                        FROM torneos t
                        LEFT JOIN usuarios u ON t.creado_por = u.id
                        LEFT JOIN inscripciones_torneos i ON t.id = i.torneo_id
                        WHERE t.estado = 'pendiente' 
                        AND t.fecha_inicio >= CURDATE()";
                
                $params = [];
                
                // Aplicar filtros si existen
                if (!empty($filtros['categoria'])) {
                    $sql .= " AND t.categoria = :categoria";
                    $params[':categoria'] = $filtros['categoria'];
                }
                
                if (!empty($filtros['fecha_desde'])) {
                    $sql .= " AND t.fecha_inicio >= :fecha_desde";
                    $params[':fecha_desde'] = $filtros['fecha_desde'];
                }
                
                $sql .= " GROUP BY t.id ORDER BY t.fecha_inicio ASC";
                
                $stmt = $this->pdo->prepare($sql);
                $stmt->execute($params);
            }
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log("Error obteniendo torneos disponibles: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Obtiene una pareja por ID
     */
    public function obtenerParejaPorId($pareja_id) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT p.*, u1.usuario as jugador1_nombre, u2.usuario as jugador2_nombre
                FROM parejas p
                JOIN usuarios u1 ON p.jugador1_id = u1.id
                JOIN usuarios u2 ON p.jugador2_id = u2.id
                WHERE p.id = ?
            ");
            $stmt->execute([$pareja_id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error obteniendo pareja: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Obtiene el torneo donde está inscrita una pareja
     */
    public function obtenerTorneoPorPareja($pareja_id) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT t.*
                FROM torneos t
                JOIN inscripciones i ON t.id = i.torneo_id
                WHERE i.pareja_id = ?
            ");
            $stmt->execute([$pareja_id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error obteniendo torneo por pareja: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Obtiene el total de inscripciones en un torneo
     */
    public function obtenerTotalInscripcionesTorneo($torneo_id) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT COUNT(*) as total
                FROM inscripciones
                WHERE torneo_id = ?
            ");
            $stmt->execute([$torneo_id]);
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            return $resultado['total'];
        } catch (PDOException $e) {
            error_log("Error obteniendo total de inscripciones: " . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Obtiene las parejas inscritas en un torneo
     */
    public function obtenerParejasInscritasTorneo($torneo_id) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT p.id, p.nombre_equipo, p.jugador1_id, p.jugador2_id,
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
            error_log("Error obteniendo parejas inscritas: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Obtiene la posición específica de una pareja en el torneo
     */
    public function obtenerPosicionParejaEnTorneo($torneo_id, $pareja_id) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT COUNT(*) as posicion
                FROM inscripciones i1
                WHERE i1.torneo_id = ? 
                AND i1.fecha_inscripcion <= (
                    SELECT i2.fecha_inscripcion 
                    FROM inscripciones i2 
                    WHERE i2.torneo_id = ? AND i2.pareja_id = ?
                )
            ");
            $stmt->execute([$torneo_id, $torneo_id, $pareja_id]);
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            return $resultado['posicion'];
        } catch (PDOException $e) {
            error_log("Error obteniendo posición de pareja: " . $e->getMessage());
            return 1;
        }
    }
}
?>
