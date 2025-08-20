<?php
session_start();
require_once '../config.php';
require_once '../modelo/conexion.php';
require_once '../modelo/modeloinscripcion.php';

// Verificar que el usuario sea admin
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Acceso denegado']);
    exit();
}

$inscripcionModel = new Inscripcion();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    
    switch ($accion) {
        case 'cambiar_estado':
            $inscripcion_id = $_POST['inscripcion_id'] ?? null;
            $nuevo_estado = $_POST['nuevo_estado'] ?? null;
            
            if (!$inscripcion_id || !$nuevo_estado) {
                echo json_encode(['success' => false, 'message' => 'Datos incompletos']);
                exit();
            }
            
            $resultado = $inscripcionModel->cambiarEstadoInscripcion($inscripcion_id, $nuevo_estado);
            
            if ($resultado) {
                echo json_encode(['success' => true, 'message' => 'Estado actualizado correctamente']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error al actualizar el estado']);
            }
            break;
            
        case 'obtener_detalles':
            $inscripcion_id = $_POST['inscripcion_id'] ?? null;
            
            if (!$inscripcion_id) {
                echo json_encode(['success' => false, 'message' => 'ID de inscripción requerido']);
                exit();
            }
            
            $detalles = $inscripcionModel->obtenerDetallesInscripcion($inscripcion_id);
            
            if ($detalles) {
                $html = generarHTMLDetalles($detalles);
                echo json_encode(['success' => true, 'html' => $html]);
            } else {
                echo json_encode(['success' => false, 'message' => 'No se encontraron detalles']);
            }
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => 'Acción no válida']);
            break;
    }
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
}

function generarHTMLDetalles($inscripcion) {
    $html = '
    <div class="row">
        <div class="col-md-6">
            <h6 class="text-primary">Información del Usuario</h6>
            <table class="table table-sm">
                <tr><td><strong>Usuario:</strong></td><td>' . htmlspecialchars($inscripcion['usuario']) . '</td></tr>
                <tr><td><strong>Email:</strong></td><td>' . htmlspecialchars($inscripcion['email']) . '</td></tr>
                <tr><td><strong>DNI:</strong></td><td>' . htmlspecialchars($inscripcion['dni'] ?? 'No especificado') . '</td></tr>
                <tr><td><strong>Teléfono:</strong></td><td>' . htmlspecialchars($inscripcion['telefono'] ?? 'No especificado') . '</td></tr>
                <tr><td><strong>Fecha Nacimiento:</strong></td><td>' . ($inscripcion['fecha_nacimiento'] ? date('d/m/Y', strtotime($inscripcion['fecha_nacimiento'])) : 'No especificada') . '</td></tr>
            </table>
        </div>
        <div class="col-md-6">
            <h6 class="text-primary">Información del Torneo</h6>
            <table class="table table-sm">
                <tr><td><strong>Nombre:</strong></td><td>' . htmlspecialchars($inscripcion['nombre_torneo']) . '</td></tr>
                <tr><td><strong>Fecha:</strong></td><td>' . date('d/m/Y', strtotime($inscripcion['fecha_torneo'])) . '</td></tr>
                <tr><td><strong>Estado:</strong></td><td><span class="badge bg-' . ($inscripcion['estado'] == 'pendiente' ? 'warning' : ($inscripcion['estado'] == 'confirmada' ? 'success' : 'danger')) . '">' . ucfirst($inscripcion['estado']) . '</span></td></tr>
                <tr><td><strong>Fecha Inscripción:</strong></td><td>' . date('d/m/Y H:i', strtotime($inscripcion['fecha_inscripcion'])) . '</td></tr>
            </table>
        </div>
    </div>';
    
    if (!empty($inscripcion['observaciones'])) {
        $html .= '
        <div class="row mt-3">
            <div class="col-md-12">
                <h6 class="text-primary">Observaciones</h6>
                <div class="alert alert-info">
                    ' . htmlspecialchars($inscripcion['observaciones']) . '
                </div>
            </div>
        </div>';
    }
    
    return $html;
}
?>
