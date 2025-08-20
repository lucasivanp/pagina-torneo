<?php
// Controlador ultra-simplificado para pruebas
header('Content-Type: application/json');

// Verificar sesión
session_start();
if (!isset($_SESSION['id'])) {
    echo json_encode(['success' => false, 'message' => 'No hay sesión activa']);
    exit;
}

// Verificar método POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

// Verificar action
if (!isset($_POST['action'])) {
    echo json_encode(['success' => false, 'message' => 'Action no especificado']);
    exit;
}

$action = $_POST['action'];

if ($action === 'enviar') {
    // Datos básicos
    $usuario_origen_id = $_SESSION['id'];
    $torneo_id = $_POST['torneo_id'] ?? null;
    $usuario_destino_id = $_POST['usuario_destino_id'] ?? null;
    $mensaje = $_POST['mensaje'] ?? '';
    
    // Validaciones básicas
    if (!$torneo_id || !$usuario_destino_id) {
        echo json_encode(['success' => false, 'message' => 'Datos incompletos']);
        exit;
    }
    
    if ($usuario_origen_id == $usuario_destino_id) {
        echo json_encode(['success' => false, 'message' => 'No puedes enviar solicitud a ti mismo']);
        exit;
    }
    
    try {
        // Conexión directa
        require_once dirname(__FILE__) . "/../modelo/conexion.php";
        $conexion = new Conexion();
        $pdo = $conexion->conectar();
        
        // Verificar que ambos usuarios estén inscritos
        $stmt = $pdo->prepare("
            SELECT COUNT(*) as total FROM inscripciones_individuales 
            WHERE torneo_id = ? AND usuario_id IN (?, ?)
        ");
        $stmt->execute([$torneo_id, $usuario_origen_id, $usuario_destino_id]);
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($resultado['total'] < 2) {
            echo json_encode(['success' => false, 'message' => 'Uno o ambos usuarios no están inscritos en el torneo']);
            exit;
        }
        
        // Crear la solicitud
        $stmt = $pdo->prepare("
            INSERT INTO solicitudes_pareja (torneo_id, usuario_origen_id, usuario_destino_id, mensaje, estado, fecha_solicitud) 
            VALUES (?, ?, ?, ?, 'pendiente', NOW())
        ");
        
        if ($stmt->execute([$torneo_id, $usuario_origen_id, $usuario_destino_id, $mensaje])) {
            echo json_encode(['success' => true, 'message' => 'Solicitud enviada correctamente']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al enviar la solicitud']);
        }
        
    } catch (Exception $e) {
        error_log("Error en controlador ultra-simple: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Error interno: ' . $e->getMessage()]);
    }
    
} else {
    echo json_encode(['success' => false, 'message' => 'Action no válido: ' . $action]);
}
?>
