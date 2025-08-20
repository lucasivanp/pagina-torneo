<?php
require_once 'modelo/modeloinscripcion.php';
require_once 'modelo/modelotorneo.php';
require_once 'modelo/modelousuario.php';

class InscripcionController {
    
    /**
     * Procesa la inscripción de un usuario a un torneo
     */
    public function procesarInscripcion() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Verificar que el usuario esté logueado
        if (!isset($_SESSION['usuario']) || !isset($_SESSION['id'])) {
            header('Location: index.php?page=login');
            exit();
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $usuario_id = $_SESSION['id'];
            $torneo_id = $_POST['torneo_id'] ?? null;
            $observaciones = $_POST['observaciones'] ?? '';
            
            if (!$torneo_id) {
                $_SESSION['error'] = 'Datos incompletos para la inscripción';
                header('Location: index.php?page=inscribir-torneo&id=' . $torneo_id);
                exit();
            }
            
            try {
                $inscripcionModel = new Inscripcion();
                $torneoModel = new Torneo();
                
                // Verificar que el torneo esté disponible
                $torneo = $torneoModel->obtenerPorId($torneo_id);
                if (!$torneo || $torneo['estado'] !== 'pendiente') {
                    $_SESSION['error'] = 'El torneo no está disponible para inscripciones';
                    header('Location: index.php?page=torneos-disponibles');
                    exit();
                }
                
                // Verificar que el usuario no esté ya inscrito
                if ($inscripcionModel->verificarInscripcion($usuario_id, $torneo_id)) {
                    $_SESSION['error'] = 'Ya estás inscrito a este torneo';
                    header('Location: index.php?page=inscribir-torneo&id=' . $torneo_id);
                    exit();
                }
                
                // Verificar cupo disponible (ahora por usuarios individuales)
                $usuarios_inscritos = $inscripcionModel->obtenerUsuariosInscritosTorneo($torneo_id);
                $cupo_maximo = $torneo['cantidad_parejas'] * 2; // 2 usuarios por pareja
                
                if (count($usuarios_inscritos) >= $cupo_maximo) {
                    $_SESSION['error'] = 'El torneo ya no tiene cupo disponible';
                    header('Location: index.php?page=torneos-disponibles');
                    exit();
                }
                
                // Inscribir usuario individual (sin pareja)
                $inscripcion_id = $inscripcionModel->inscribirUsuarioIndividual($torneo_id, $usuario_id, $observaciones);
                
                if ($inscripcion_id) {
                    $_SESSION['success'] = 'Inscripción realizada correctamente. Ahora busca una pareja para completar tu equipo.';
                    header('Location: index.php?page=mis-inscripciones');
                    exit();
                } else {
                    $_SESSION['error'] = 'Error al procesar la inscripción';
                    header('Location: index.php?page=inscribir-torneo&id=' . $torneo_id);
                    exit();
                }
                
            } catch (Exception $e) {
                $_SESSION['error'] = 'Error del sistema: ' . $e->getMessage();
                header('Location: index.php?page=inscribir-torneo&id=' . $torneo_id);
                exit();
            }
        }
        
        // Si no es POST, redirigir
        header('Location: index.php?page=torneos-disponibles');
        exit();
    }
    
    /**
     * Genera las llaves del torneo basándose en las inscripciones
     */
    private function generarLlavesTorneo($torneo_id) {
        try {
            $inscripcionModel = new Inscripcion();
            $torneoModel = new Torneo();
            
            // Obtener todas las inscripciones del torneo
            $inscripciones = $inscripcionModel->obtenerInscripcionesTorneo($torneo_id);
            
            if (empty($inscripciones)) {
                throw new Exception('No hay inscripciones para generar las llaves');
            }
            
            // Obtener información del torneo
            $torneo = $torneoModel->obtenerPorId($torneo_id);
            
            // Determinar el formato del torneo
            $formato = $torneo['formato'] ?? 'eliminacion_directa';
            $cantidad_parejas = count($inscripciones);
            
            // Generar llaves según el formato
            switch ($formato) {
                case 'eliminacion_directa':
                    $this->generarLlavesEliminacionDirecta($torneo_id, $inscripciones);
                    break;
                case 'grupos':
                    $this->generarLlavesGrupos($torneo_id, $inscripciones);
                    break;
                case 'liga':
                    $this->generarLlavesLiga($torneo_id, $inscripciones);
                    break;
                default:
                    $this->generarLlavesEliminacionDirecta($torneo_id, $inscripciones);
            }
            
        } catch (Exception $e) {
            error_log("Error generando llaves del torneo $torneo_id: " . $e->getMessage());
            throw $e;
        }
    }
    
    /**
     * Genera llaves de eliminación directa
     */
    private function generarLlavesEliminacionDirecta($torneo_id, $inscripciones) {
        $inscripcionModel = new Inscripcion();
        
        // Mezclar aleatoriamente las inscripciones
        shuffle($inscripciones);
        
        // Calcular número de rondas
        $cantidad_parejas = count($inscripciones);
        $rondas = ceil(log($cantidad_parejas, 2));
        $total_partidos = pow(2, $rondas) - 1;
        
        // Crear fase del torneo
        $fase_id = $inscripcionModel->crearFase($torneo_id, 'Eliminación Directa', $rondas);
        
        // Generar partidos de la primera ronda
        $partidos_primera_ronda = [];
        $partidos_restantes = [];
        
        // Si hay número impar de parejas, la última pasa directo a segunda ronda
        $pasan_directo = $total_partidos - $cantidad_parejas;
        
        for ($i = 0; $i < $cantidad_parejas - $pasan_directo; $i += 2) {
            if (isset($inscripciones[$i + 1])) {
                $partidos_primera_ronda[] = [
                    'pareja1_id' => $inscripciones[$i]['pareja_id'],
                    'pareja2_id' => $inscripciones[$i + 1]['pareja_id'],
                    'ronda' => 1,
                    'numero_partido' => ($i / 2) + 1
                ];
            }
        }
        
        // Crear partidos de la primera ronda
        foreach ($partidos_primera_ronda as $partido) {
            $inscripcionModel->crearPartido($fase_id, $partido['pareja1_id'], $partido['pareja2_id'], 1, $partido['numero_partido']);
        }
        
        // Si hay parejas que pasan directo, crear partidos de segunda ronda
        if ($pasan_directo > 0) {
            $parejas_pasan_directo = array_slice($inscripciones, -$pasan_directo);
            $partidos_segunda_ronda = [];
            
            for ($i = 0; $i < count($parejas_pasan_directo); $i += 2) {
                if (isset($parejas_pasan_directo[$i + 1])) {
                    $partidos_segunda_ronda[] = [
                        'pareja1_id' => $parejas_pasan_directo[$i]['pareja_id'],
                        'pareja2_id' => $parejas_pasan_directo[$i + 1]['pareja_id'],
                        'ronda' => 2,
                        'numero_partido' => ($i / 2) + 1
                    ];
                }
            }
            
            foreach ($partidos_segunda_ronda as $partido) {
                $inscripcionModel->crearPartido($fase_id, $partido['pareja1_id'], $partido['pareja2_id'], 2, $partido['numero_partido']);
            }
        }
    }
    
    /**
     * Genera llaves de grupos
     */
    private function generarLlavesGrupos($torneo_id, $inscripciones) {
        $inscripcionModel = new Inscripcion();
        
        // Determinar número de grupos (4 grupos de 4 parejas es común)
        $cantidad_parejas = count($inscripciones);
        $grupos = ceil($cantidad_parejas / 4);
        
        // Mezclar aleatoriamente
        shuffle($inscripciones);
        
        // Crear fase de grupos
        $fase_id = $inscripcionModel->crearFase($torneo_id, 'Fase de Grupos', 1);
        
        // Distribuir parejas en grupos
        $partidos_grupo = [];
        for ($grupo = 1; $grupo <= $grupos; $grupo++) {
            $inicio = ($grupo - 1) * 4;
            $fin = min($inicio + 4, $cantidad_parejas);
            $parejas_grupo = array_slice($inscripciones, $inicio, $fin - $inicio);
            
            // Crear partidos dentro del grupo (todos contra todos)
            for ($i = 0; $i < count($parejas_grupo); $i++) {
                for ($j = $i + 1; $j < count($parejas_grupo); $j++) {
                    $partidos_grupo[] = [
                        'pareja1_id' => $parejas_grupo[$i]['pareja_id'],
                        'pareja2_id' => $parejas_grupo[$j]['pareja_id'],
                        'ronda' => 1,
                        'numero_partido' => count($partidos_grupo) + 1,
                        'grupo' => $grupo
                    ];
                }
            }
        }
        
        // Crear todos los partidos de grupos
        foreach ($partidos_grupo as $partido) {
            $inscripcionModel->crearPartido($fase_id, $partido['pareja1_id'], $partido['pareja2_id'], 1, $partido['numero_partido']);
        }
    }
    
    /**
     * Genera llaves de liga (todos contra todos)
     */
    private function generarLlavesLiga($torneo_id, $inscripciones) {
        $inscripcionModel = new Inscripcion();
        
        // Crear fase de liga
        $fase_id = $inscripcionModel->crearFase($torneo_id, 'Liga', 1);
        
        // Crear partidos de todos contra todos
        $numero_partido = 1;
        for ($i = 0; $i < count($inscripciones); $i++) {
            for ($j = $i + 1; $j < count($inscripciones); $j++) {
                $inscripcionModel->crearPartido(
                    $fase_id, 
                    $inscripciones[$i]['pareja_id'], 
                    $inscripciones[$j]['pareja_id'], 
                    1, 
                    $numero_partido++
                );
            }
        }
    }
    
    /**
     * Cancela una inscripción
     */
    public function cancelarInscripcion() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['usuario']) || !isset($_SESSION['id'])) {
            header('Location: index.php?page=login');
            exit();
        }
        
        $inscripcion_id = $_POST['inscripcion_id'] ?? null;
        
        if ($inscripcion_id) {
            try {
                $inscripcionModel = new Inscripcion();
                $resultado = $inscripcionModel->cancelarInscripcion($inscripcion_id, $_SESSION['id']);
                
                if ($resultado) {
                    $_SESSION['success'] = 'Inscripción cancelada correctamente';
                } else {
                    $_SESSION['error'] = 'No se pudo cancelar la inscripción';
                }
            } catch (Exception $e) {
                $_SESSION['error'] = 'Error al cancelar la inscripción';
            }
        }
        
        header('Location: index.php?page=mis-inscripciones');
        exit();
    }
    
    /**
     * Muestra las llaves del torneo
     */
    public function mostrarLlaves($torneo_id) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        try {
            $inscripcionModel = new Inscripcion();
            $torneoModel = new Torneo();
            
            $torneo = $torneoModel->obtenerPorId($torneo_id);
            $fases = $inscripcionModel->obtenerFasesTorneo($torneo_id);
            
            // Obtener partidos de cada fase
            foreach ($fases as &$fase) {
                $fase['partidos'] = $inscripcionModel->obtenerPartidosFase($fase['id']);
            }
            
            return [
                'torneo' => $torneo,
                'fases' => $fases
            ];
            
        } catch (Exception $e) {
            error_log("Error obteniendo llaves del torneo $torneo_id: " . $e->getMessage());
            return false;
        }
    }
}
?> 