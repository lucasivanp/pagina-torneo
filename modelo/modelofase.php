<?php
require_once 'conexion.php';

class Fase {
    private $conexion;
    private $pdo;

    public function __construct() {
        $this->conexion = new Conexion();
        $this->pdo = $this->conexion->conectar();
    }

    /**
     * Crea una nueva fase del torneo
     */
    public function crearFase($torneo_id, $nombre, $rondas) {
        try {
            $stmt = $this->pdo->prepare("
                INSERT INTO fases (torneo_id, nombre, rondas, fecha_creacion) 
                VALUES (?, ?, ?, NOW())
            ");
            $stmt->execute([$torneo_id, $nombre, $rondas]);
            return $this->pdo->lastInsertId();
        } catch (Exception $e) {
            error_log("Error creando fase: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Obtiene todas las fases de un torneo
     */
    public function obtenerFasesTorneo($torneo_id) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT * FROM fases 
                WHERE torneo_id = ? 
                ORDER BY fecha_creacion ASC
            ");
            $stmt->execute([$torneo_id]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Error obteniendo fases del torneo: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Crea un partido en una fase
     */
    public function crearPartido($fase_id, $pareja1_id, $pareja2_id, $ronda, $numero_partido, $grupo = null) {
        try {
            $stmt = $this->pdo->prepare("
                INSERT INTO partidos (fase_id, pareja1_id, pareja2_id, ronda, numero_partido, grupo, estado, fecha_creacion) 
                VALUES (?, ?, ?, ?, ?, ?, 'pendiente', NOW())
            ");
            $stmt->execute([$fase_id, $pareja1_id, $pareja2_id, $ronda, $numero_partido, $grupo]);
            return $this->pdo->lastInsertId();
        } catch (Exception $e) {
            error_log("Error creando partido: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Obtiene todos los partidos de una fase
     */
    public function obtenerPartidosFase($fase_id) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT p.*, 
                       pa1.nombre_equipo as pareja1_nombre,
                       pa2.nombre_equipo as pareja2_nombre,
                       u1.usuario as jugador1_pareja1,
                       u2.usuario as jugador2_pareja1,
                       u3.usuario as jugador1_pareja2,
                       u4.usuario as jugador2_pareja2
                FROM partidos p
                JOIN parejas pa1 ON p.pareja1_id = pa1.id
                JOIN parejas pa2 ON p.pareja2_id = pa2.id
                JOIN usuarios u1 ON pa1.jugador1_id = u1.id
                JOIN usuarios u2 ON pa1.jugador2_id = u2.id
                JOIN usuarios u3 ON pa2.jugador1_id = u3.id
                JOIN usuarios u4 ON pa2.jugador2_id = u4.id
                WHERE p.fase_id = ?
                ORDER BY p.ronda ASC, p.numero_partido ASC
            ");
            $stmt->execute([$fase_id]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Error obteniendo partidos de la fase: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Actualiza el resultado de un partido
     */
    public function actualizarResultadoPartido($partido_id, $resultado_pareja1, $resultado_pareja2, $sets = []) {
        try {
            $this->pdo->beginTransaction();
            
            // Actualizar el partido
            $stmt = $this->pdo->prepare("
                UPDATE partidos 
                SET resultado_pareja1 = ?, resultado_pareja2 = ?, estado = 'finalizado', fecha_fin = NOW()
                WHERE id = ?
            ");
            $stmt->execute([$resultado_pareja1, $resultado_pareja2, $partido_id]);
            
            // Guardar los sets individuales
            if (!empty($sets)) {
                foreach ($sets as $set) {
                    $stmt = $this->pdo->prepare("
                        INSERT INTO sets (partido_id, numero_set, puntos_pareja1, puntos_pareja2) 
                        VALUES (?, ?, ?, ?)
                    ");
                    $stmt->execute([$partido_id, $set['numero'], $set['puntos1'], $set['puntos2']]);
                }
            }
            
            $this->pdo->commit();
            return true;
            
        } catch (Exception $e) {
            $this->pdo->rollBack();
            error_log("Error actualizando resultado del partido: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Obtiene el siguiente partido de una pareja
     */
    public function obtenerSiguientePartido($pareja_id, $fase_id, $ronda_actual) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT * FROM partidos 
                WHERE fase_id = ? AND ronda = ? AND (pareja1_id = ? OR pareja2_id = ?)
                LIMIT 1
            ");
            $stmt->execute([$fase_id, $ronda_actual + 1, $pareja_id, $pareja_id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Error obteniendo siguiente partido: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Genera el siguiente partido cuando se completa uno
     */
    public function generarSiguientePartido($partido_id, $ganador_id) {
        try {
            // Obtener información del partido actual
            $stmt = $this->pdo->prepare("SELECT * FROM partidos WHERE id = ?");
            $stmt->execute([$partido_id]);
            $partido_actual = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$partido_actual) {
                throw new Exception('Partido no encontrado');
            }
            
            // Buscar el siguiente partido en la misma ronda
            $stmt = $this->pdo->prepare("
                SELECT * FROM partidos 
                WHERE fase_id = ? AND ronda = ? AND numero_partido > ? 
                ORDER BY numero_partido ASC 
                LIMIT 1
            ");
            $stmt->execute([$partido_actual['fase_id'], $partido_actual['ronda'], $partido_actual['numero_partido']]);
            $siguiente_partido = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($siguiente_partido) {
                // Si el siguiente partido ya tiene una pareja, crear el partido de la siguiente ronda
                if ($siguiente_partido['pareja1_id'] && $siguiente_partido['pareja2_id']) {
                    $nueva_ronda = $partido_actual['ronda'] + 1;
                    $nuevo_numero = ceil($partido_actual['numero_partido'] / 2);
                    
                    $stmt = $this->pdo->prepare("
                        INSERT INTO partidos (fase_id, pareja1_id, pareja2_id, ronda, numero_partido, estado, fecha_creacion) 
                        VALUES (?, ?, ?, ?, ?, 'pendiente', NOW())
                    ");
                    $stmt->execute([$partido_actual['fase_id'], $ganador_id, $siguiente_partido['ganador_id'], $nueva_ronda, $nuevo_numero]);
                } else {
                    // Actualizar el siguiente partido con el ganador
                    $campo = $siguiente_partido['pareja1_id'] ? 'pareja2_id' : 'pareja1_id';
                    $stmt = $this->pdo->prepare("UPDATE partidos SET $campo = ? WHERE id = ?");
                    $stmt->execute([$ganador_id, $siguiente_partido['id']]);
                }
            }
            
            return true;
            
        } catch (Exception $e) {
            error_log("Error generando siguiente partido: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Obtiene el cuadro completo de un torneo
     */
    public function obtenerCuadroTorneo($torneo_id) {
        try {
            $fases = $this->obtenerFasesTorneo($torneo_id);
            $cuadro = [];
            
            foreach ($fases as $fase) {
                $partidos = $this->obtenerPartidosFase($fase['id']);
                $cuadro[$fase['nombre']] = $this->organizarPartidosPorRonda($partidos);
            }
            
            return $cuadro;
            
        } catch (Exception $e) {
            error_log("Error obteniendo cuadro del torneo: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Organiza los partidos por rondas para mostrar en el cuadro
     */
    private function organizarPartidosPorRonda($partidos) {
        $rondas = [];
        
        foreach ($partidos as $partido) {
            $ronda = $partido['ronda'];
            if (!isset($rondas[$ronda])) {
                $rondas[$ronda] = [];
            }
            $rondas[$ronda][] = $partido;
        }
        
        // Ordenar por número de partido
        foreach ($rondas as &$ronda) {
            usort($ronda, function($a, $b) {
                return $a['numero_partido'] - $b['numero_partido'];
            });
        }
        
        return $rondas;
    }

    /**
     * Obtiene estadísticas de un torneo
     */
    public function obtenerEstadisticasTorneo($torneo_id) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT 
                    COUNT(*) as total_partidos,
                    SUM(CASE WHEN estado = 'pendiente' THEN 1 ELSE 0 END) as partidos_pendientes,
                    SUM(CASE WHEN estado = 'en_curso' THEN 1 ELSE 0 END) as partidos_en_curso,
                    SUM(CASE WHEN estado = 'finalizado' THEN 1 ELSE 0 END) as partidos_finalizados
                FROM partidos p
                JOIN fases f ON p.fase_id = f.id
                WHERE f.torneo_id = ?
            ");
            $stmt->execute([$torneo_id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
            
        } catch (Exception $e) {
            error_log("Error obteniendo estadísticas del torneo: " . $e->getMessage());
            return [];
        }
    }
}
?>
