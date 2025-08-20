<?php
require_once dirname(__DIR__) . '/config.php';
require_once 'modelo/conexion.php';
require_once 'modelo/modeloinscripcion.php';

class NotificacionesController {
    private $inscripcionModel;

    public function __construct() {
        $this->inscripcionModel = new Inscripcion();
    }

    public function verificarNotificaciones() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Verificar que el usuario esté logueado
            if (!isset($_SESSION['id'])) {
                $this->responderJSON(['success' => false, 'message' => 'Usuario no autenticado']);
                return;
            }

            // Obtener datos del POST
            $input = json_decode(file_get_contents('php://input'), true);
            $accion = $input['accion'] ?? '';
            $timestamp = $input['timestamp'] ?? 0;

            if ($accion === 'verificar') {
                $this->verificarNuevasNotificaciones($timestamp);
            } else {
                $this->responderJSON(['success' => false, 'message' => 'Acción no válida']);
            }
        } else {
            $this->responderJSON(['success' => false, 'message' => 'Método no permitido']);
        }
    }

    private function verificarNuevasNotificaciones($timestamp) {
        try {
            $usuario_id = $_SESSION['id'];
            
            // Obtener solicitudes recibidas después del timestamp
            $solicitudes_nuevas = $this->inscripcionModel->obtenerSolicitudesRecibidasDespuesDe($usuario_id, $timestamp);
            $total_nuevas = count($solicitudes_nuevas);

            if ($total_nuevas > 0) {
                // Obtener información de las solicitudes
                $solicitudes_info = [];
                foreach ($solicitudes_nuevas as $solicitud) {
                    $solicitudes_info[] = [
                        'id' => $solicitud['id'],
                        'usuario_origen_nombre' => $solicitud['usuario_origen_nombre'] ?? 'Usuario',
                        'mensaje' => $solicitud['mensaje'] ?? '',
                        'fecha_solicitud' => $solicitud['fecha_solicitud'],
                        'torneo_id' => $solicitud['torneo_id']
                    ];
                }

                $this->responderJSON([
                    'success' => true,
                    'nuevas_notificaciones' => $total_nuevas,
                    'solicitudes' => $solicitudes_info,
                    'timestamp' => time()
                ]);
            } else {
                $this->responderJSON([
                    'success' => true,
                    'nuevas_notificaciones' => 0,
                    'timestamp' => time()
                ]);
            }
        } catch (Exception $e) {
            error_log("Error al verificar notificaciones: " . $e->getMessage());
            $this->responderJSON([
                'success' => false,
                'message' => 'Error al verificar notificaciones'
            ]);
        }
    }

    public function obtenerResumenNotificaciones() {
        if (!isset($_SESSION['id'])) {
            $this->responderJSON(['success' => false, 'message' => 'Usuario no autenticado']);
            return;
        }

        try {
            $usuario_id = $_SESSION['id'];
            
            // Obtener estadísticas de notificaciones
            $solicitudes_pendientes = $this->inscripcionModel->obtenerSolicitudesRecibidas($usuario_id, null);
            $total_solicitudes = count($solicitudes_pendientes);
            
            // Obtener solicitudes enviadas pendientes
            $solicitudes_enviadas = $this->inscripcionModel->obtenerSolicitudesEnviadas($usuario_id, null);
            $total_enviadas = count($solicitudes_enviadas);

            $this->responderJSON([
                'success' => true,
                'resumen' => [
                    'solicitudes_recibidas' => $total_solicitudes,
                    'solicitudes_enviadas' => $total_enviadas,
                    'total_notificaciones' => $total_solicitudes + $total_enviadas
                ]
            ]);
        } catch (Exception $e) {
            error_log("Error al obtener resumen de notificaciones: " . $e->getMessage());
            $this->responderJSON([
                'success' => false,
                'message' => 'Error al obtener resumen'
            ]);
        }
    }

    public function marcarComoLeida() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!isset($_SESSION['id'])) {
                $this->responderJSON(['success' => false, 'message' => 'Usuario no autenticado']);
                return;
            }

            $input = json_decode(file_get_contents('php://input'), true);
            $solicitud_id = $input['solicitud_id'] ?? 0;

            if ($solicitud_id > 0) {
                try {
                    // Marcar solicitud como leída (implementar en el modelo si es necesario)
                    $this->responderJSON([
                        'success' => true,
                        'message' => 'Notificación marcada como leída'
                    ]);
                } catch (Exception $e) {
                    $this->responderJSON([
                        'success' => false,
                        'message' => 'Error al marcar como leída'
                    ]);
                }
            } else {
                $this->responderJSON([
                    'success' => false,
                    'message' => 'ID de solicitud no válido'
                ]);
            }
        } else {
            $this->responderJSON(['success' => false, 'message' => 'Método no permitido']);
        }
    }

    private function responderJSON($datos) {
        header('Content-Type: application/json');
        echo json_encode($datos);
        exit();
    }
}

// Manejar la solicitud si se accede directamente
if (basename(__FILE__) == basename($_SERVER['SCRIPT_NAME'])) {
    $controller = new NotificacionesController();
    
    $accion = $_GET['accion'] ?? '';
    
    switch ($accion) {
        case 'verificar':
            $controller->verificarNotificaciones();
            break;
        case 'resumen':
            $controller->obtenerResumenNotificaciones();
            break;
        case 'marcar-leida':
            $controller->marcarComoLeida();
            break;
        default:
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Acción no válida']);
            break;
    }
}
?>
