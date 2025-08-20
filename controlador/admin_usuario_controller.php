<?php
session_start();
require_once '../config.php';
require_once '../modelo/conexion.php';
require_once '../modelo/modelousuario.php';

// Verificar que el usuario sea admin
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Acceso denegado']);
    exit();
}

$usuarioModel = new Usuario();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    
    switch ($accion) {
        case 'crear':
            $resultado = crearUsuario($usuarioModel);
            if ($resultado['success']) {
                $_SESSION['mensaje'] = 'Usuario creado correctamente';
                $_SESSION['tipo_mensaje'] = 'success';
            } else {
                $_SESSION['mensaje'] = 'Error: ' . $resultado['message'];
                $_SESSION['tipo_mensaje'] = 'danger';
            }
            header('Location: ../index.php?page=admin-usuarios');
            exit();
            break;
            
        case 'editar':
            $resultado = editarUsuario($usuarioModel);
            if ($resultado['success']) {
                $_SESSION['mensaje'] = 'Usuario actualizado correctamente';
                $_SESSION['tipo_mensaje'] = 'success';
            } else {
                $_SESSION['mensaje'] = 'Error: ' . $resultado['message'];
                $_SESSION['tipo_mensaje'] = 'danger';
            }
            header('Location: ../index.php?page=admin-usuarios');
            exit();
            break;
            
        case 'eliminar':
            $usuario_id = $_POST['usuario_id'] ?? null;
            
            if (!$usuario_id) {
                echo json_encode(['success' => false, 'message' => 'ID de usuario requerido']);
                exit();
            }
            
            // No permitir eliminar el propio usuario
            if ($usuario_id == $_SESSION['id']) {
                echo json_encode(['success' => false, 'message' => 'No puedes eliminar tu propia cuenta']);
                exit();
            }
            
            $resultado = $usuarioModel->eliminarUsuario($usuario_id);
            
            if ($resultado) {
                echo json_encode(['success' => true, 'message' => 'Usuario eliminado correctamente']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error al eliminar el usuario']);
            }
            break;
            
        case 'obtener_detalles':
            $usuario_id = $_POST['usuario_id'] ?? null;
            
            if (!$usuario_id) {
                echo json_encode(['success' => false, 'message' => 'ID de usuario requerido']);
                exit();
            }
            
            $detalles = $usuarioModel->obtenerUsuarioPorId($usuario_id);
            
            if ($detalles) {
                $html = generarHTMLDetallesUsuario($detalles);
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

function crearUsuario($usuarioModel) {
    // Validar campos requeridos
    $campos_requeridos = ['usuario', 'email', 'password', 'confirmar_password', 'rol', 'estado'];
    foreach ($campos_requeridos as $campo) {
        if (empty($_POST[$campo])) {
            return ['success' => false, 'message' => "El campo $campo es requerido"];
        }
    }
    
    // Validar contraseñas
    if ($_POST['password'] !== $_POST['confirmar_password']) {
        return ['success' => false, 'message' => 'Las contraseñas no coinciden'];
    }
    
    if (strlen($_POST['password']) < 6) {
        return ['success' => false, 'message' => 'La contraseña debe tener al menos 6 caracteres'];
    }
    
    // Validar email
    if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        return ['success' => false, 'message' => 'El email proporcionado no es válido'];
    }
    
    // Verificar si el usuario ya existe
    if ($usuarioModel->obtenerUsuarioPorEmail($_POST['email'])) {
        return ['success' => false, 'message' => 'El email ya está registrado'];
    }
    
    // Crear usuario
    $datos = [
        'usuario' => trim($_POST['usuario']),
        'email' => trim($_POST['email']),
        'password' => $_POST['password'],
        'dni' => trim($_POST['dni'] ?? ''),
        'fecha_nacimiento' => $_POST['fecha_nacimiento'] ?: null,
        'telefono' => trim($_POST['telefono'] ?? ''),
        'direccion' => trim($_POST['direccion'] ?? ''),
        'rol' => $_POST['rol'],
        'estado' => $_POST['estado']
    ];
    
    $resultado = $usuarioModel->crearUsuario($datos);
    
    if ($resultado) {
        return ['success' => true, 'message' => 'Usuario creado correctamente'];
    } else {
        return ['success' => false, 'message' => 'Error al crear el usuario'];
    }
}

function editarUsuario($usuarioModel) {
    $usuario_id = $_POST['usuario_id'] ?? null;
    
    if (!$usuario_id) {
        return ['success' => false, 'message' => 'ID de usuario requerido'];
    }
    
    // Validar campos requeridos
    $campos_requeridos = ['usuario', 'email', 'rol', 'estado'];
    foreach ($campos_requeridos as $campo) {
        if (empty($_POST[$campo])) {
            return ['success' => false, 'message' => "El campo $campo es requerido"];
        }
    }
    
    // Validar email
    if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        return ['success' => false, 'message' => 'El email proporcionado no es válido'];
    }
    
    // Verificar si el email ya existe en otro usuario
    $usuario_existente = $usuarioModel->obtenerUsuarioPorEmail($_POST['email']);
    if ($usuario_existente && $usuario_existente['id'] != $usuario_id) {
        return ['success' => false, 'message' => 'El email ya está registrado por otro usuario'];
    }
    
    // Validar contraseña si se proporcionó
    if (!empty($_POST['password'])) {
        if ($_POST['password'] !== $_POST['confirmar_password']) {
            return ['success' => false, 'message' => 'Las contraseñas no coinciden'];
        }
        
        if (strlen($_POST['password']) < 6) {
            return ['success' => false, 'message' => 'La contraseña debe tener al menos 6 caracteres'];
        }
    }
    
    // Actualizar usuario
    $datos = [
        'usuario' => trim($_POST['usuario']),
        'email' => trim($_POST['email']),
        'dni' => trim($_POST['dni'] ?? ''),
        'fecha_nacimiento' => $_POST['fecha_nacimiento'] ?: null,
        'telefono' => trim($_POST['telefono'] ?? ''),
        'direccion' => trim($_POST['direccion'] ?? ''),
        'rol' => $_POST['rol'],
        'estado' => $_POST['estado']
    ];
    
    // Agregar contraseña si se proporcionó
    if (!empty($_POST['password'])) {
        $datos['password'] = $_POST['password'];
    }
    
    $resultado = $usuarioModel->actualizarUsuarioAdmin($usuario_id, $datos);
    
    if ($resultado) {
        return ['success' => true, 'message' => 'Usuario actualizado correctamente'];
    } else {
        return ['success' => false, 'message' => 'Error al actualizar el usuario'];
    }
}

function generarHTMLDetallesUsuario($usuario) {
    $html = '
    <div class="row">
        <div class="col-md-6">
            <h6 class="text-primary">Información Personal</h6>
            <table class="table table-sm">
                <tr><td><strong>ID:</strong></td><td>' . $usuario['id'] . '</td></tr>
                <tr><td><strong>Usuario:</strong></td><td>' . htmlspecialchars($usuario['usuario']) . '</td></tr>
                <tr><td><strong>Email:</strong></td><td>' . htmlspecialchars($usuario['email']) . '</td></tr>
                <tr><td><strong>DNI:</strong></td><td>' . htmlspecialchars($usuario['dni'] ?? 'No especificado') . '</td></tr>
                <tr><td><strong>Teléfono:</strong></td><td>' . htmlspecialchars($usuario['telefono'] ?? 'No especificado') . '</td></tr>
            </table>
        </div>
        <div class="col-md-6">
            <h6 class="text-primary">Información del Sistema</h6>
            <table class="table table-sm">
                <tr><td><strong>Rol:</strong></td><td><span class="badge bg-' . ($usuario['rol'] == 'admin' ? 'danger' : 'primary') . '">' . ucfirst($usuario['rol']) . '</span></td></tr>
                <tr><td><strong>Estado:</strong></td><td><span class="badge bg-' . ($usuario['estado'] == 'activo' ? 'success' : 'warning') . '">' . ucfirst($usuario['estado']) . '</span></td></tr>
                <tr><td><strong>Fecha Registro:</strong></td><td>' . date('d/m/Y H:i', strtotime($usuario['fecha_registro'])) . '</td></tr>
                <tr><td><strong>Última Sesión:</strong></td><td>' . ($usuario['ultima_sesion'] ? date('d/m/Y H:i', strtotime($usuario['ultima_sesion'])) : 'Nunca') . '</td></tr>
            </table>
        </div>
    </div>';
    
    if (!empty($usuario['fecha_nacimiento'])) {
        $html .= '
        <div class="row mt-3">
            <div class="col-md-6">
                <h6 class="text-primary">Información Adicional</h6>
                <table class="table table-sm">
                    <tr><td><strong>Fecha Nacimiento:</strong></td><td>' . date('d/m/Y', strtotime($usuario['fecha_nacimiento'])) . '</td></tr>
                    <tr><td><strong>Dirección:</strong></td><td>' . htmlspecialchars($usuario['direccion'] ?? 'No especificada') . '</td></tr>
                </table>
            </div>
        </div>';
    }
    
    return $html;
}
?>
