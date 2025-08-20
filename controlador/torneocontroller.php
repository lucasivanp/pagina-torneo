<?php
require_once 'config.php';
require_once 'modelo/modelotorneo.php';
require_once 'middleware/auth.php';

class TorneoController {
    private $modelo;
    
    public function __construct() {
        $this->modelo = new Torneo();
    }
    
    // Listar todos los torneos (admin)
    public function index() {
        // Verificar que sea admin
        Auth::requireAdmin();
        
        $filtros = [];
        if (isset($_GET['estado'])) {
            $filtros['estado'] = $_GET['estado'];
        }
        if (isset($_GET['categoria'])) {
            $filtros['categoria'] = $_GET['categoria'];
        }
        
        $torneos = $this->modelo->obtenerTodos($filtros);
        $estadisticas = $this->modelo->obtenerEstadisticas();
        
        require_once 'vista/admin/torneos/index.php';
    }
    
    // Mostrar formulario de crear torneo
    public function crear() {
        Auth::requireAdmin();
        require_once 'vista/admin/torneos/crear.php';
    }
    
    // Guardar nuevo torneo
    public function guardar() {
        Auth::requireAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Combinar fecha y hora para hora_inicio
            $hora_inicio = '';
            if (!empty($_POST['fecha_inicio']) && !empty($_POST['hora_inicio'])) {
                $hora_inicio = $_POST['fecha_inicio'] . ' ' . $_POST['hora_inicio'] . ':00';
            } elseif (!empty($_POST['hora_inicio'])) {
                $hora_inicio = date('Y-m-d') . ' ' . $_POST['hora_inicio'] . ':00';
            }
            
            $datos = [
                'nombre' => $_POST['nombre'],
                'descripcion' => $_POST['descripcion'],
                'fecha_inicio' => $_POST['fecha_inicio'],
                'fecha_fin' => $_POST['fecha_fin'],
                'hora_inicio' => $hora_inicio,
                'complejo' => $_POST['complejo'],
                'canchas' => $_POST['canchas'],
                'categoria' => $_POST['categoria'],
                'nivel' => $_POST['nivel'],
                'premio' => $_POST['premio'] ?? '',
                'precio_inscripcion' => $_POST['precio_inscripcion'] ?? 0,
                'cantidad_parejas' => $_POST['cantidad_parejas'],
                'estado' => $_POST['estado'] ?? 'pendiente',
                'direccion' => $_POST['direccion'] ?? '',
                'imagen' => $_POST['imagen'] ?? '',
                'creado_por' => $_SESSION['usuario_id']
            ];
            
            // Validaciones básicas
            $errores = $this->validarDatos($datos);
            
            if (empty($errores)) {
                $resultado = $this->modelo->crear($datos);
                
                if ($resultado) {
                    $_SESSION['mensaje'] = 'Torneo creado exitosamente';
                    $_SESSION['tipo_mensaje'] = 'success';
                    header('Location: index.php?page=admin-torneos');
                    exit;
                } else {
                    $_SESSION['mensaje'] = 'Error al crear el torneo';
                    $_SESSION['tipo_mensaje'] = 'danger';
                }
            } else {
                $_SESSION['errores'] = $errores;
                $_SESSION['datos_form'] = $datos;
            }
            
            header('Location: index.php?page=admin-torneos-crear');
            exit;
        }
    }
    
    // Mostrar formulario de editar torneo
    public function editar() {
        Auth::requireAdmin();
        
        if (!isset($_GET['id'])) {
            header('Location: index.php?page=admin-torneos');
            exit;
        }
        
        $id = intval($_GET['id']);
        $torneo = $this->modelo->obtenerPorId($id);
        
        if (!$torneo) {
            $_SESSION['mensaje'] = 'Torneo no encontrado';
            $_SESSION['tipo_mensaje'] = 'danger';
            header('Location: index.php?page=admin-torneos');
            exit;
        }
        
        require_once 'vista/admin/torneos/editar.php';
    }
    
    // Actualizar torneo existente
    public function actualizar() {
        Auth::requireAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
            $id = intval($_POST['id']);
            
            // Log para depuración
            error_log("Actualizando torneo ID: " . $id);
            error_log("Datos POST recibidos: " . print_r($_POST, true));
            
            // Combinar fecha y hora para hora_inicio
            $hora_inicio = '';
            if (!empty($_POST['fecha_inicio']) && !empty($_POST['hora_inicio'])) {
                $hora_inicio = $_POST['fecha_inicio'] . ' ' . $_POST['hora_inicio'] . ':00';
            } elseif (!empty($_POST['hora_inicio'])) {
                $hora_inicio = date('Y-m-d') . ' ' . $_POST['hora_inicio'] . ':00';
            }
            
            $datos = [
                'nombre' => $_POST['nombre'],
                'descripcion' => $_POST['descripcion'],
                'fecha_inicio' => $_POST['fecha_inicio'],
                'fecha_fin' => $_POST['fecha_fin'],
                'hora_inicio' => $hora_inicio,
                'complejo' => $_POST['complejo'],
                'canchas' => $_POST['canchas'],
                'categoria' => $_POST['categoria'],
                'nivel' => $_POST['nivel'],
                'premio' => $_POST['premio'] ?? '',
                'precio_inscripcion' => $_POST['precio_inscripcion'] ?? 0,
                'cantidad_parejas' => $_POST['cantidad_parejas'],
                'estado' => $_POST['estado'],
                'direccion' => $_POST['direccion'] ?? '',
                'imagen' => $_POST['imagen'] ?? ''
            ];
            
            error_log("Datos procesados: " . print_r($datos, true));
            
            $errores = $this->validarDatos($datos, $id);
            
            if (empty($errores)) {
                error_log("No hay errores de validación, procediendo a actualizar");
                $resultado = $this->modelo->actualizar($id, $datos);
                
                if ($resultado) {
                    error_log("Torneo actualizado exitosamente");
                    $_SESSION['mensaje'] = 'Torneo actualizado exitosamente';
                    $_SESSION['tipo_mensaje'] = 'success';
                    header('Location: index.php?page=admin-torneos');
                    exit;
                } else {
                    error_log("Error al actualizar el torneo en el modelo");
                    $_SESSION['mensaje'] = 'Error al actualizar el torneo';
                    $_SESSION['tipo_mensaje'] = 'danger';
                }
            } else {
                error_log("Errores de validación: " . print_r($errores, true));
                $_SESSION['errores'] = $errores;
                $_SESSION['datos_form'] = $datos;
            }
            
            header('Location: index.php?page=admin-torneos-editar&id=' . $id);
            exit;
        } else {
            error_log("Método no es POST o no hay ID: " . $_SERVER['REQUEST_METHOD'] . " - ID: " . ($_POST['id'] ?? 'no definido'));
        }
    }
    
    // Eliminar torneo
    public function eliminar() {
        Auth::requireAdmin();
        
        if (isset($_POST['id'])) {
            $id = intval($_POST['id']);
            $resultado = $this->modelo->eliminar($id);
            
            if ($resultado) {
                $_SESSION['mensaje'] = 'Torneo eliminado/cancelado exitosamente';
                $_SESSION['tipo_mensaje'] = 'success';
            } else {
                $_SESSION['mensaje'] = 'Error al eliminar el torneo';
                $_SESSION['tipo_mensaje'] = 'danger';
            }
        }
        
        header('Location: index.php?page=admin-torneos');
        exit;
    }
    
    // Ver detalles de un torneo
    public function ver() {
        Auth::requireAdmin();
        
        if (!isset($_GET['id'])) {
            header('Location: index.php?page=admin-torneos');
            exit;
        }
        
        $id = intval($_GET['id']);
        $torneo = $this->modelo->obtenerPorId($id);
        
        if (!$torneo) {
            $_SESSION['mensaje'] = 'Torneo no encontrado';
            $_SESSION['tipo_mensaje'] = 'danger';
            header('Location: index.php?page=admin-torneos');
            exit;
        }
        
        $inscripciones = $this->modelo->obtenerInscripciones($id);
        
        require_once 'vista/admin/torneos/ver.php';
    }
    
    // Validar datos del torneo
    private function validarDatos($datos, $id = null) {
        $errores = [];
        
        // Validar nombre
        if (empty($datos['nombre'])) {
            $errores['nombre'] = 'El nombre es obligatorio';
        } elseif (strlen($datos['nombre']) < 3) {
            $errores['nombre'] = 'El nombre debe tener al menos 3 caracteres';
        }
        
        // Validar fecha de inicio
        if (empty($datos['fecha_inicio'])) {
            $errores['fecha_inicio'] = 'La fecha de inicio es obligatoria';
        } elseif (strtotime($datos['fecha_inicio']) < strtotime('today')) {
            if (!$id) { // Solo validar para nuevos torneos
                $errores['fecha_inicio'] = 'La fecha de inicio debe ser futura';
            }
        }
        
        // Validar fecha de fin
        if (empty($datos['fecha_fin'])) {
            $errores['fecha_fin'] = 'La fecha de fin es obligatoria';
        } elseif (strtotime($datos['fecha_fin']) < strtotime($datos['fecha_inicio'])) {
            $errores['fecha_fin'] = 'La fecha de fin debe ser posterior a la fecha de inicio';
        }
        
        // Validar complejo
        if (empty($datos['complejo'])) {
            $errores['complejo'] = 'El complejo es obligatorio';
        }
        
        // Validar canchas
        if (empty($datos['canchas'])) {
            $errores['canchas'] = 'Debe especificar al menos una cancha';
        }
        
        // Validar cantidad de parejas
        if (empty($datos['cantidad_parejas']) || $datos['cantidad_parejas'] < 2) {
            $errores['cantidad_parejas'] = 'La cantidad de parejas debe ser al menos 2';
        } elseif ($datos['cantidad_parejas'] > 64) {
            $errores['cantidad_parejas'] = 'La cantidad de parejas no puede ser mayor a 64';
        }
        

        
        // Validar precio
        if ($datos['precio_inscripcion'] < 0) {
            $errores['precio_inscripcion'] = 'El precio no puede ser negativo';
        }
        
        return $errores;
    }
    
    // Exportar inscripciones a CSV
    public function exportarInscripciones() {
        Auth::requireAdmin();
        
        if (!isset($_GET['id'])) {
            header('Location: index.php?page=admin-torneos');
            exit;
        }
        
        $id = intval($_GET['id']);
        $torneo = $this->modelo->obtenerPorId($id);
        $inscripciones = $this->modelo->obtenerInscripciones($id);
        
        // Configurar headers para descarga CSV
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="inscripciones_' . $torneo['nombre'] . '_' . date('Y-m-d') . '.csv"');
        
        // Crear archivo CSV
        $output = fopen('php://output', 'w');
        
        // Agregar BOM para Excel
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Headers del CSV
        fputcsv($output, [
            'ID', 'Usuario', 'Email', 'Nombre', 'DNI', 'Teléfono', 
            'Compañero', 'DNI Compañero', 'Teléfono Compañero', 
            'Estado', 'Fecha Inscripción'
        ], ';');
        
        // Datos
        foreach ($inscripciones as $inscripcion) {
            fputcsv($output, [
                $inscripcion['id'],
                $inscripcion['username'],
                $inscripcion['usuario_email'],
                $inscripcion['nombre'],
                $inscripcion['dni'],
                $inscripcion['telefono'],
                $inscripcion['companero_nombre'],
                $inscripcion['companero_dni'],
                $inscripcion['companero_telefono'],
                $inscripcion['estado'],
                $inscripcion['fecha_inscripcion']
            ], ';');
        }
        
        fclose($output);
        exit;
    }
    
    // Obtener información del torneo para el cuadro
    public function obtenerInfoTorneo() {
        // Verificar que el usuario esté logueado
        if (!isset($_SESSION['id'])) {
            http_response_code(401);
            echo json_encode(['error' => 'No autorizado']);
            return;
        }
        
        // Obtener ID de la pareja desde la URL
        $pareja_id = isset($_GET['pareja_id']) ? intval($_GET['pareja_id']) : 0;
        
        if (!$pareja_id) {
            http_response_code(400);
            echo json_encode(['error' => 'ID de pareja requerido']);
            return;
        }
        
        try {
            // Obtener información de la pareja y el torneo
            $pareja = $this->modelo->obtenerParejaPorId($pareja_id);
            
            if (!$pareja) {
                http_response_code(404);
                echo json_encode(['error' => 'Pareja no encontrada']);
                return;
            }
            
            // Obtener el torneo donde está inscrita la pareja
            $torneo = $this->modelo->obtenerTorneoPorPareja($pareja_id);
            
            if (!$torneo) {
                http_response_code(404);
                echo json_encode(['error' => 'Torneo no encontrado']);
                return;
            }
            
            // Obtener total de inscripciones en el torneo
            $total_inscripciones = $this->modelo->obtenerTotalInscripcionesTorneo($torneo['id']);
            
            // Obtener parejas inscritas en el torneo
            $parejas_inscritas = $this->modelo->obtenerParejasInscritasTorneo($torneo['id']);
            
            // Obtener posición específica de la pareja del usuario
            $posicion_usuario = $this->modelo->obtenerPosicionParejaEnTorneo($torneo['id'], $pareja['id']);
            
            // Preparar respuesta
            $respuesta = [
                'nombre_torneo' => $torneo['nombre'],
                'total_inscripciones' => $total_inscripciones,
                'estado_torneo' => $torneo['estado'],
                'parejas_inscritas' => $parejas_inscritas,
                'pareja_usuario' => [
                    'id' => $pareja['id'],
                    'nombre_equipo' => $pareja['nombre_equipo'],
                    'posicion' => $posicion_usuario
                ]
            ];
            
            // Configurar headers para JSON
            header('Content-Type: application/json');
            header('Cache-Control: no-cache, must-revalidate');
            
            echo json_encode($respuesta);
            
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Error interno del servidor']);
            error_log("Error en obtenerInfoTorneo: " . $e->getMessage());
        }
    }
}
?>
