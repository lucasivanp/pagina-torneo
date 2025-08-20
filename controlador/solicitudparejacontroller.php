<?php
// Verificar que no haya output antes de los headers
if (ob_get_level()) ob_end_clean();

// Asegurar que solo se devuelva JSON
header('Content-Type: application/json');

// Activar reporte de errores para debugging
error_reporting(E_ALL);
ini_set('display_errors', 0); // No mostrar errores HTML

// Iniciar sesión
session_start();

// Verificar que la sesión esté activa
if (!isset($_SESSION['id'])) {
    echo json_encode(['success' => false, 'message' => 'No hay sesión activa']);
    exit;
}

try {
    require_once dirname(__FILE__) . "/../modelo/conexion.php";
    require_once dirname(__FILE__) . "/../modelo/modeloinscripcion.php";
} catch (Exception $e) {
    error_log("Error al cargar archivos: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Error interno: No se pudieron cargar las dependencias']);
    exit;
}

class SolicitudParejaController {
    private $inscripcionModel;
    
    public function __construct() {
        try {
            $this->inscripcionModel = new Inscripcion();
        } catch (Exception $e) {
            error_log("Error al instanciar Inscripcion: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Error interno: No se pudo inicializar el modelo']);
            exit;
        }
    }
    
    // Enviar solicitud de pareja
    public function enviarSolicitud() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            return;
        }
        
        $usuario_origen_id = $_SESSION['id'] ?? null;
        $torneo_id = $_POST['torneo_id'] ?? null;
        $usuario_destino_id = $_POST['usuario_destino_id'] ?? null;
        $mensaje = $_POST['mensaje'] ?? '';
        
        if (!$usuario_origen_id || !$torneo_id || !$usuario_destino_id) {
            echo json_encode(['success' => false, 'message' => 'Datos incompletos']);
            return;
        }
        
        // VALIDACIÓN CRÍTICA: Prevenir que un usuario se envíe solicitud a sí mismo
        if ($usuario_origen_id == $usuario_destino_id) {
            echo json_encode(['success' => false, 'message' => 'No puedes enviarte una solicitud de pareja a ti mismo']);
            return;
        }
        
        try {
            // Verificar que ambos usuarios estén inscritos individualmente
            $usuarios_inscritos = $this->inscripcionModel->obtenerUsuariosInscritosTorneo($torneo_id);
            $usuarios_ids = array_column($usuarios_inscritos, 'usuario_id');
            
            if (!in_array($usuario_origen_id, $usuarios_ids) || !in_array($usuario_destino_id, $usuarios_ids)) {
                echo json_encode(['success' => false, 'message' => 'Uno o ambos usuarios no están inscritos en el torneo']);
                return;
            }
            
            // Verificar que no exista ya una solicitud entre estos usuarios
            $solicitudes_existentes = $this->inscripcionModel->obtenerSolicitudesPendientes($usuario_origen_id, $torneo_id);
            foreach ($solicitudes_existentes as $solicitud) {
                if ($solicitud['usuario_destino_id'] == $usuario_destino_id) {
                    echo json_encode(['success' => false, 'message' => 'Ya has enviado una solicitud a este usuario']);
                    return;
                }
            }
            
            // Verificar que no exista una solicitud en sentido contrario
            $solicitudes_recibidas = $this->inscripcionModel->obtenerSolicitudesRecibidas($usuario_origen_id, $torneo_id);
            foreach ($solicitudes_recibidas as $solicitud) {
                if ($solicitud['usuario_origen_id'] == $usuario_destino_id && $solicitud['estado'] == 'pendiente') {
                    echo json_encode(['success' => false, 'message' => 'Este usuario ya te ha enviado una solicitud. Revisa tus solicitudes recibidas.']);
                    return;
                }
            }
            
            // Crear la solicitud
            $stmt = $this->inscripcionModel->getPdo()->prepare("
                INSERT INTO solicitudes_pareja (torneo_id, usuario_origen_id, usuario_destino_id, mensaje, estado, fecha_solicitud) 
                VALUES (?, ?, ?, ?, 'pendiente', NOW())
            ");
            
            if ($stmt->execute([$torneo_id, $usuario_origen_id, $usuario_destino_id, $mensaje])) {
                echo json_encode(['success' => true, 'message' => 'Solicitud enviada correctamente']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error al enviar la solicitud']);
            }
            
        } catch (Exception $e) {
            error_log("Error al enviar solicitud: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Error interno del servidor']);
        }
    }
    
    // Aceptar solicitud de pareja
    public function aceptarSolicitud() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            return;
        }
        
        $usuario_destino_id = $_SESSION['id'] ?? null;
        $solicitud_id = $_POST['solicitud_id'] ?? null;
        
        if (!$usuario_destino_id || !$solicitud_id) {
            echo json_encode(['success' => false, 'message' => 'Datos incompletos']);
            return;
        }
        
        try {
            // Obtener la solicitud
            $stmt = $this->inscripcionModel->getPdo()->prepare("
                SELECT * FROM solicitudes_pareja 
                WHERE id = ? AND usuario_destino_id = ? AND estado = 'pendiente'
            ");
            $stmt->execute([$solicitud_id, $usuario_destino_id]);
            $solicitud = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$solicitud) {
                echo json_encode(['success' => false, 'message' => 'Solicitud no encontrada o ya procesada']);
                return;
            }
            
            // Actualizar estado de la solicitud
            $stmt = $this->inscripcionModel->getPdo()->prepare("
                UPDATE solicitudes_pareja 
                SET estado = 'aceptada', fecha_respuesta = NOW() 
                WHERE id = ?
            ");
            
            if ($stmt->execute([$solicitud_id])) {
                // Crear la pareja
                $pareja_id = $this->inscripcionModel->crearPareja(
                    $solicitud['usuario_origen_id'], 
                    $solicitud['usuario_destino_id'], 
                    "Pareja " . $solicitud['usuario_origen_id'] . "-" . $solicitud['usuario_destino_id']
                );
                
                if ($pareja_id) {
                    // Inscribir la pareja en el torneo
                    $inscripcion_id = $this->inscripcionModel->inscribirPareja($solicitud['torneo_id'], $pareja_id);
                    
                    if ($inscripcion_id) {
                        // Actualizar estado de las inscripciones individuales
                        $stmt = $this->inscripcionModel->getPdo()->prepare("
                            UPDATE inscripciones_individuales 
                            SET estado = 'confirmado' 
                            WHERE torneo_id = ? AND usuario_id IN (?, ?)
                        ");
                        $stmt->execute([$solicitud['torneo_id'], $solicitud['usuario_origen_id'], $solicitud['usuario_destino_id']]);
                        
                        echo json_encode(['success' => true, 'message' => 'Pareja formada correctamente']);
                    } else {
                        echo json_encode(['success' => false, 'message' => 'Error al inscribir la pareja en el torneo']);
                    }
                } else {
                    echo json_encode(['success' => false, 'message' => 'Error al crear la pareja']);
                }
            } else {
                echo json_encode(['success' => false, 'message' => 'Error al actualizar la solicitud']);
            }
            
        } catch (Exception $e) {
            error_log("Error al aceptar solicitud: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Error interno del servidor']);
        }
    }
    
    // Rechazar solicitud de pareja
    public function rechazarSolicitud() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            return;
        }
        
        $usuario_destino_id = $_SESSION['id'] ?? null;
        $solicitud_id = $_POST['solicitud_id'] ?? null;
        
        if (!$usuario_destino_id || !$solicitud_id) {
            echo json_encode(['success' => false, 'message' => 'Datos incompletos']);
            return;
        }
        
        try {
            // Actualizar estado de la solicitud
            $stmt = $this->inscripcionModel->getPdo()->prepare("
                UPDATE solicitudes_pareja 
                SET estado = 'rechazada', fecha_respuesta = NOW() 
                WHERE id = ? AND usuario_destino_id = ? AND estado = 'pendiente'
            ");
            
            if ($stmt->execute([$solicitud_id, $usuario_destino_id])) {
                echo json_encode(['success' => true, 'message' => 'Solicitud rechazada correctamente']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error al rechazar la solicitud']);
            }
            
        } catch (Exception $e) {
            error_log("Error al rechazar solicitud: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Error interno del servidor']);
        }
    }
}

// Procesar la solicitud según el parámetro
try {
    if (isset($_POST['action'])) {
        $controller = new SolicitudParejaController();
        
        switch ($_POST['action']) {
            case 'enviar':
                $controller->enviarSolicitud();
                break;
            case 'aceptar':
                $controller->aceptarSolicitud();
                break;
            case 'rechazar':
                $controller->rechazarSolicitud();
                break;
            default:
                echo json_encode(['success' => false, 'message' => 'Acción no válida']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'No se especificó acción']);
    }
} catch (Exception $e) {
    error_log("Error general en controlador: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Error interno del servidor']);
} catch (Error $e) {
    error_log("Error fatal en controlador: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Error interno del servidor']);
}
?>
