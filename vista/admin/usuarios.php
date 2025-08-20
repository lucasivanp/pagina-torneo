<?php
require_once 'vista/admin/layout/header-admin.php';

// Obtener usuarios
require_once 'modelo/modelousuario.php';
$usuarioModel = new Usuario();

// Filtros
$filtro_rol = $_GET['rol'] ?? '';
$filtro_estado = $_GET['estado'] ?? '';
$filtro_buscar = $_GET['buscar'] ?? '';

// Obtener usuarios con filtros
$usuarios = $usuarioModel->obtenerUsuariosAdmin($filtro_rol, $filtro_estado, $filtro_buscar);

// Mensajes de sesión
if (isset($_SESSION['mensaje'])) {
    $tipo = $_SESSION['tipo_mensaje'] ?? 'info';
    $mensaje = $_SESSION['mensaje'];
    unset($_SESSION['mensaje']);
    unset($_SESSION['tipo_mensaje']);
}
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-users"></i> Gestión de Usuarios</h2>
                <div>
                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalUsuario">
                        <i class="fas fa-user-plus"></i> Nuevo Usuario
                    </button>
                    <a href="index.php?page=admin" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Volver al Panel
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Mensajes -->
    <?php if (isset($mensaje)): ?>
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="alert alert-<?php echo $tipo; ?> alert-dismissible fade show" role="alert">
                    <?php echo htmlspecialchars($mensaje); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Filtros -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0"><i class="fas fa-filter"></i> Filtros</h5>
                </div>
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <input type="hidden" name="page" value="admin-usuarios">
                        
                        <div class="col-md-3">
                            <label for="filtro_rol" class="form-label">Rol</label>
                            <select class="form-select" id="filtro_rol" name="rol">
                                <option value="">Todos los roles</option>
                                <option value="usuario" <?php echo $filtro_rol == 'usuario' ? 'selected' : ''; ?>>Usuario</option>
                                <option value="admin" <?php echo $filtro_rol == 'admin' ? 'selected' : ''; ?>>Administrador</option>
                            </select>
                        </div>
                        
                        <div class="col-md-3">
                            <label for="filtro_estado" class="form-label">Estado</label>
                            <select class="form-select" id="filtro_estado" name="estado">
                                <option value="">Todos</option>
                                <option value="activo" <?php echo $filtro_estado == 'activo' ? 'selected' : ''; ?>>Activo</option>
                                <option value="inactivo" <?php echo $filtro_estado == 'inactivo' ? 'selected' : ''; ?>>Inactivo</option>
                            </select>
                        </div>
                        
                        <div class="col-md-4">
                            <label for="filtro_buscar" class="form-label">Buscar</label>
                            <input type="text" class="form-control" id="filtro_buscar" name="buscar" 
                                   placeholder="Nombre, email o DNI" value="<?php echo htmlspecialchars($filtro_buscar); ?>">
                        </div>
                        
                        <div class="col-md-2">
                            <label class="form-label">&nbsp;</label>
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search"></i> Buscar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0"><?php echo count(array_filter($usuarios, function($u) { return $u['rol'] == 'usuario'; })); ?></h4>
                            <small>Usuarios</small>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-user fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0"><?php echo count(array_filter($usuarios, function($u) { return $u['rol'] == 'admin'; })); ?></h4>
                            <small>Administradores</small>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-user-shield fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0"><?php echo count(array_filter($usuarios, function($u) { return $u['estado'] == 'activo'; })); ?></h4>
                            <small>Activos</small>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-check-circle fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0"><?php echo count($usuarios); ?></h4>
                            <small>Total</small>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla de Usuarios -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-list"></i> Lista de Usuarios
                        <span class="badge bg-secondary ms-2"><?php echo count($usuarios); ?></span>
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (empty($usuarios)): ?>
                        <div class="text-center py-4">
                            <i class="fas fa-users fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No se encontraron usuarios</h5>
                            <p class="text-muted">Intenta ajustar los filtros de búsqueda</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Usuario</th>
                                        <th>Email</th>
                                        <th>DNI</th>
                                        <th>Rol</th>
                                        <th>Estado</th>
                                        <th>Fecha Registro</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($usuarios as $usuario): ?>
                                        <tr>
                                            <td><?php echo $usuario['id']; ?></td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <?php if (!empty($usuario['foto_perfil'])): ?>
                                                        <img src="<?php echo htmlspecialchars($usuario['foto_perfil']); ?>" 
                                                             class="rounded-circle me-2" width="32" height="32" alt="Foto">
                                                    <?php else: ?>
                                                        <div class="bg-secondary rounded-circle me-2 d-flex align-items-center justify-content-center" 
                                                             style="width: 32px; height: 32px;">
                                                            <i class="fas fa-user text-white"></i>
                                                        </div>
                                                    <?php endif; ?>
                                                    <strong><?php echo htmlspecialchars($usuario['usuario']); ?></strong>
                                                </div>
                                            </td>
                                            <td><?php echo htmlspecialchars($usuario['email']); ?></td>
                                            <td><?php echo htmlspecialchars($usuario['dni'] ?? 'No especificado'); ?></td>
                                            <td>
                                                <span class="badge <?php echo $usuario['rol'] == 'admin' ? 'bg-danger' : 'bg-primary'; ?>">
                                                    <?php echo ucfirst($usuario['rol']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge <?php echo $usuario['estado'] == 'activo' ? 'bg-success' : 'bg-warning'; ?>">
                                                    <?php echo ucfirst($usuario['estado']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo date('d/m/Y', strtotime($usuario['fecha_registro'])); ?></td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <button type="button" class="btn btn-sm btn-warning" 
                                                            onclick="editarUsuario(<?php echo htmlspecialchars(json_encode($usuario)); ?>)"
                                                            title="Editar usuario">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    
                                                    <?php if ($usuario['id'] != $_SESSION['id']): ?>
                                                        <button type="button" class="btn btn-sm btn-danger" 
                                                                onclick="eliminarUsuario(<?php echo $usuario['id']; ?>, '<?php echo htmlspecialchars($usuario['usuario']); ?>')"
                                                                title="Eliminar usuario">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    <?php endif; ?>
                                                    
                                                    <button type="button" class="btn btn-sm btn-info" 
                                                            onclick="verDetalles(<?php echo $usuario['id']; ?>)"
                                                            title="Ver detalles">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para Crear/Editar Usuario -->
<div class="modal fade" id="modalUsuario" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="formUsuario" method="POST" action="controlador/admin_usuario_controller.php">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalUsuarioTitle">Nuevo Usuario</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="accion" id="accionUsuario" value="crear">
                    <input type="hidden" name="usuario_id" id="usuario_id">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="usuario" class="form-label">Usuario *</label>
                                <input type="text" class="form-control" id="usuario" name="usuario" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email *</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="dni" class="form-label">DNI</label>
                                <input type="text" class="form-control" id="dni" name="dni">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="telefono" class="form-label">Teléfono</label>
                                <input type="text" class="form-control" id="telefono" name="telefono">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento</label>
                                <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="direccion" class="form-label">Dirección</label>
                                <input type="text" class="form-control" id="direccion" name="direccion">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="rol" class="form-label">Rol *</label>
                                <select class="form-select" id="rol" name="rol" required>
                                    <option value="usuario">Usuario</option>
                                    <option value="admin">Administrador</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="estado" class="form-label">Estado *</label>
                                <select class="form-select" id="estado" name="estado" required>
                                    <option value="activo">Activo</option>
                                    <option value="inactivo">Inactivo</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="password" class="form-label">Contraseña <span id="passwordRequired">*</span></label>
                                <input type="password" class="form-control" id="password" name="password">
                                <small class="form-text text-muted" id="passwordHelp">Deja en blanco para mantener la actual (al editar)</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="confirmar_password" class="form-label">Confirmar Contraseña <span id="confirmarPasswordRequired">*</span></label>
                                <input type="password" class="form-control" id="confirmar_password" name="confirmar_password">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal para ver detalles -->
<div class="modal fade" id="modalDetalles" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detalles del Usuario</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="modalDetallesBody">
                <!-- Contenido dinámico -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<script>
function editarUsuario(usuario) {
    document.getElementById('modalUsuarioTitle').textContent = 'Editar Usuario';
    document.getElementById('accionUsuario').value = 'editar';
    document.getElementById('usuario_id').value = usuario.id;
    
    // Llenar campos
    document.getElementById('usuario').value = usuario.usuario;
    document.getElementById('email').value = usuario.email;
    document.getElementById('dni').value = usuario.dni || '';
    document.getElementById('telefono').value = usuario.telefono || '';
    document.getElementById('fecha_nacimiento').value = usuario.fecha_nacimiento || '';
    document.getElementById('direccion').value = usuario.direccion || '';
    document.getElementById('rol').value = usuario.rol;
    document.getElementById('estado').value = usuario.estado;
    
    // Contraseña opcional al editar
    document.getElementById('passwordRequired').textContent = '';
    document.getElementById('confirmarPasswordRequired').textContent = '';
    document.getElementById('passwordHelp').style.display = 'block';
    
    // Limpiar campos de contraseña
    document.getElementById('password').value = '';
    document.getElementById('confirmar_password').value = '';
    
    new bootstrap.Modal(document.getElementById('modalUsuario')).show();
}

function nuevoUsuario() {
    document.getElementById('modalUsuarioTitle').textContent = 'Nuevo Usuario';
    document.getElementById('accionUsuario').value = 'crear';
    document.getElementById('formUsuario').reset();
    document.getElementById('usuario_id').value = '';
    
    // Contraseña requerida para nuevo usuario
    document.getElementById('passwordRequired').textContent = '*';
    document.getElementById('confirmarPasswordRequired').textContent = '*';
    document.getElementById('passwordHelp').style.display = 'none';
    
    new bootstrap.Modal(document.getElementById('modalUsuario')).show();
}

function eliminarUsuario(usuarioId, nombreUsuario) {
    if (confirm(`¿Estás seguro de eliminar al usuario "${nombreUsuario}"? Esta acción no se puede deshacer.`)) {
        fetch('controlador/admin_usuario_controller.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `accion=eliminar&usuario_id=${usuarioId}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error al procesar la solicitud');
        });
    }
}

function verDetalles(usuarioId) {
    fetch('controlador/admin_usuario_controller.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `accion=obtener_detalles&usuario_id=${usuarioId}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('modalDetallesBody').innerHTML = data.html;
            new bootstrap.Modal(document.getElementById('modalDetalles')).show();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error al obtener los detalles');
    });
}

// Resetear modal al cerrar
document.getElementById('modalUsuario').addEventListener('hidden.bs.modal', function () {
    document.getElementById('formUsuario').reset();
    document.getElementById('usuario_id').value = '';
    document.getElementById('modalUsuarioTitle').textContent = 'Nuevo Usuario';
    document.getElementById('accionUsuario').value = 'crear';
    document.getElementById('passwordRequired').textContent = '*';
    document.getElementById('confirmarPasswordRequired').textContent = '*';
    document.getElementById('passwordHelp').style.display = 'none';
});
</script>

<?php require_once 'vista/admin/layout/footer-admin.php'; ?> 