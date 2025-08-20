<?php
// Verificar sesión ANTES de incluir cualquier header
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar que el usuario esté logueado
if (!isset($_SESSION['usuario']) || !isset($_SESSION['id'])) {
    header('Location: index.php?page=login');
    exit();
}

// Obtener parámetros
$torneo_id = $_GET['id'] ?? null;
$filtro_nivel = $_GET['nivel'] ?? '';
$filtro_categoria = $_GET['categoria'] ?? '';

if (!$torneo_id) {
    header('Location: index.php?page=torneos-disponibles');
    exit();
}

require_once 'modelo/modeloinscripcion.php';
require_once 'modelo/modelotorneo.php';
require_once 'modelo/modelousuario.php';

$inscripcionModel = new Inscripcion();
$torneoModel = new Torneo();
$usuarioModel = new Usuario();

// Obtener información del torneo
$torneo = $torneoModel->obtenerPorId($torneo_id);
if (!$torneo) {
    header('Location: index.php?page=torneos-disponibles');
    exit();
}

// Obtener usuarios disponibles para formar pareja
$usuarios_disponibles = $inscripcionModel->obtenerUsuariosDisponiblesParaPareja($torneo_id, $_SESSION['id'], $filtro_nivel, $filtro_categoria);

// Obtener solicitudes pendientes del usuario
$solicitudes_pendientes = $inscripcionModel->obtenerSolicitudesPendientes($_SESSION['id'], $torneo_id);

// Obtener solicitudes recibidas
$solicitudes_recibidas = $inscripcionModel->obtenerSolicitudesRecibidas($_SESSION['id'], $torneo_id);

require_once 'vista/usuario/layout/header-usuario.php';
?>

<!-- Buscar Pareja -->
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Buscar Pareja - <?php echo htmlspecialchars($torneo['nombre']); ?></h1>
            <a href="<?php echo urlsite; ?>?page=mis-inscripciones" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Volver a Mis Inscripciones
            </a>
        </div>
    </div>
</div>

<!-- Información del Torneo -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-trophy"></i> Información del Torneo
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Fecha:</strong> <?php echo date('d/m/Y', strtotime($torneo['fecha_inicio'])); ?></p>
                        <p><strong>Categoría:</strong> <?php echo htmlspecialchars($torneo['categoria']); ?></p>
                        <p><strong>Nivel:</strong> <?php echo htmlspecialchars($torneo['nivel']); ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Estado:</strong> 
                            <span class="badge bg-<?php echo $torneo['estado'] == 'pendiente' ? 'warning' : 'info'; ?>">
                                <?php echo ucfirst($torneo['estado']); ?>
                            </span>
                        </p>
                        <p><strong>Cupo:</strong> <?php echo $torneo['parejas_inscritas']; ?>/<?php echo $torneo['cantidad_parejas']; ?> parejas</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Solicitudes Pendientes -->
<?php if (!empty($solicitudes_pendientes)): ?>
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-header bg-warning">
                <h5 class="card-title mb-0">
                    <i class="fas fa-clock"></i> Solicitudes Enviadas
                </h5>
            </div>
            <div class="card-body">
                <?php foreach ($solicitudes_pendientes as $solicitud): ?>
                                    <div class="d-flex justify-content-between align-items-center p-3 border rounded mb-2">
                        <div>
                            <strong><?php echo htmlspecialchars($solicitud['usuario_destino']); ?></strong>
                            <small class="text-muted">Enviada: <?php echo date('d/m/Y H:i', strtotime($solicitud['fecha_solicitud'])); ?></small>
                        </div>
                        <span class="badge bg-warning">Pendiente de respuesta</span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Solicitudes Recibidas -->
<?php if (!empty($solicitudes_recibidas)): ?>
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-header bg-info text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-inbox"></i> Solicitudes Recibidas
                </h5>
            </div>
            <div class="card-body">
                <?php foreach ($solicitudes_recibidas as $solicitud): ?>
                                    <div class="d-flex justify-content-between align-items-center p-3 border rounded mb-2">
                        <div>
                            <strong><?php echo htmlspecialchars($solicitud['usuario_origen_nombre'] ?? 'Usuario'); ?></strong>
                            <small class="text-muted">Recibida: <?php echo date('d/m/Y H:i', strtotime($solicitud['fecha_solicitud'])); ?></small>
                            <?php if (!empty($solicitud['mensaje'])): ?>
                            <div class="mt-2">
                                <small class="text-muted">Mensaje: "<?php echo htmlspecialchars($solicitud['mensaje']); ?>"</small>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div>
                            <button class="btn btn-success btn-sm me-2" onclick="aceptarSolicitud(<?php echo $solicitud['id']; ?>)">
                                <i class="fas fa-check"></i> Aceptar
                            </button>
                            <button class="btn btn-danger btn-sm" onclick="rechazarSolicitud(<?php echo $solicitud['id']; ?>)">
                                <i class="fas fa-times"></i> Rechazar
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Filtros de Búsqueda -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">
                    <i class="fas fa-filter"></i> Filtros de Búsqueda
                </h5>
            </div>
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <input type="hidden" name="page" value="buscar-pareja">
                    <input type="hidden" name="id" value="<?php echo $torneo_id; ?>">
                    
                    <div class="col-md-4">
                        <label for="filtro_nivel" class="form-label">Nivel</label>
                        <select class="form-select" id="filtro_nivel" name="nivel">
                            <option value="">Todos los niveles</option>
                            <option value="8va" <?php echo $filtro_nivel == '8va' ? 'selected' : ''; ?>>8va</option>
                            <option value="7ma" <?php echo $filtro_nivel == '7ma' ? 'selected' : ''; ?>>7ma</option>
                            <option value="6ta" <?php echo $filtro_nivel == '6ta' ? 'selected' : ''; ?>>6ta</option>
                            <option value="5ta" <?php echo $filtro_nivel == '5ta' ? 'selected' : ''; ?>>5ta</option>
                            <option value="4ta" <?php echo $filtro_nivel == '4ta' ? 'selected' : ''; ?>>4ta</option>
                            <option value="3ra" <?php echo $filtro_nivel == '3ra' ? 'selected' : ''; ?>>3ra</option>
                            <option value="2da" <?php echo $filtro_nivel == '2da' ? 'selected' : ''; ?>>2da</option>
                        </select>
                    </div>
                    
                    <div class="col-md-4">
                        <label for="filtro_categoria" class="form-label">Categoría</label>
                        <select class="form-select" id="filtro_categoria" name="categoria">
                            <option value="">Todas las categorías</option>
                            <option value="Masculino" <?php echo $filtro_categoria == 'Masculino' ? 'selected' : ''; ?>>Masculino</option>
                            <option value="Femenino" <?php echo $filtro_categoria == 'Femenino' ? 'selected' : ''; ?>>Femenino</option>
                            <option value="Mixto" <?php echo $filtro_categoria == 'Mixto' ? 'selected' : ''; ?>>Mixto</option>
                        </select>
                    </div>
                    
                    <div class="col-md-4">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i> Filtrar
                            </button>
                            <a href="<?php echo urlsite; ?>?page=buscar-pareja&id=<?php echo $torneo_id; ?>" class="btn btn-outline-secondary">
                                <i class="fas fa-refresh"></i> Limpiar
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Lista de Usuarios Disponibles -->
<div class="row">
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-header bg-success text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-users"></i> Jugadores Disponibles para Pareja
                </h5>
            </div>
            <div class="card-body">
                <?php if (!empty($usuarios_disponibles)): ?>
                    <?php foreach ($usuarios_disponibles as $usuario): ?>
                    <div class="d-flex justify-content-between align-items-center p-3 border rounded mb-3">
                        <div class="flex-grow-1">
                            <div class="d-flex align-items-center">
                                <div class="avatar-placeholder me-3">
                                    <i class="fas fa-user fa-2x text-muted"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1"><?php echo htmlspecialchars($usuario['usuario']); ?></h6>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <small class="text-muted">Email: <?php echo htmlspecialchars($usuario['email']); ?></small>
                                        </div>
                                        <div class="col-md-4">
                                            <small class="text-muted">Inscrito: <?php echo date('d/m/Y', strtotime($usuario['fecha_inscripcion'])); ?></small>
                                        </div>
                                        <div class="col-md-4">
                                            <?php if (!empty($usuario['observaciones'])): ?>
                                            <small class="text-muted">Observaciones: "<?php echo htmlspecialchars($usuario['observaciones']); ?>"</small>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="ms-3">
                            <button class="btn btn-primary btn-sm" onclick="enviarSolicitudPareja(<?php echo $usuario['id']; ?>, '<?php echo htmlspecialchars($usuario['usuario']); ?>')">
                                <i class="fas fa-user-plus"></i> Solicitar Pareja
                            </button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center py-4">
                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No hay jugadores disponibles</h5>
                        <p class="text-muted">
                            <?php if (!empty($filtro_nivel) || !empty($filtro_categoria)): ?>
                                No se encontraron jugadores con los filtros seleccionados.
                            <?php else: ?>
                                No hay otros jugadores inscritos individualmente en este torneo.
                            <?php endif; ?>
                        </p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal para enviar solicitud -->
<div class="modal fade" id="modalSolicitud" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Solicitar Pareja</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>¿Quieres enviar una solicitud de pareja a <strong id="nombreJugador"></strong>?</p>
                <div class="mb-3">
                    <label for="mensajeSolicitud" class="form-label">Mensaje (opcional)</label>
                    <textarea class="form-control" id="mensajeSolicitud" rows="3" 
                              placeholder="Escribe un mensaje personalizado..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="confirmarSolicitud()">Enviar Solicitud</button>
            </div>
        </div>
    </div>
</div>

<script>
let usuarioSeleccionado = null;

function enviarSolicitudPareja(usuarioId, nombreUsuario) {
    // VALIDACIÓN FRONTEND: Prevenir que un usuario se envíe solicitud a sí mismo
    const usuarioActualId = <?php echo $_SESSION['id'] ?? 0; ?>;
    
    if (usuarioId == usuarioActualId) {
        alert('No puedes enviarte una solicitud de pareja a ti mismo');
        return;
    }
    
    usuarioSeleccionado = usuarioId;
    document.getElementById('nombreJugador').textContent = nombreUsuario;
    document.getElementById('mensajeSolicitud').value = '';
    
    const modal = new bootstrap.Modal(document.getElementById('modalSolicitud'));
    modal.show();
}

function confirmarSolicitud() {
    if (!usuarioSeleccionado) return;
    
    // VALIDACIÓN ADICIONAL: Doble verificación de seguridad
    const usuarioActualId = <?php echo $_SESSION['id'] ?? 0; ?>;
    if (usuarioSeleccionado == usuarioActualId) {
        alert('Error de seguridad: No puedes enviarte una solicitud a ti mismo');
        return;
    }
    
    const mensaje = document.getElementById('mensajeSolicitud').value;
    
    console.log('🚀 Enviando solicitud...');
    console.log('Usuario destino ID:', usuarioSeleccionado);
    console.log('Torneo ID:', <?php echo $torneo_id; ?>);
    console.log('Mensaje:', mensaje);
    
    // Enviar solicitud via AJAX
    const formData = new FormData();
    formData.append('action', 'enviar');
    formData.append('usuario_destino_id', usuarioSeleccionado);
    formData.append('torneo_id', <?php echo $torneo_id; ?>);
    formData.append('mensaje', mensaje);
    
    console.log('📤 FormData creado:', formData);
    
    fetch('index.php?page=solicitud-pareja', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        console.log('📥 Response recibida:', response);
        console.log('Status:', response.status);
        console.log('Headers:', response.headers);
        return response.json();
    })
    .then(data => {
        console.log('📊 Data recibida:', data);
        if (data.success) {
            alert('Solicitud enviada correctamente');
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('❌ Error en fetch:', error);
        alert('Error al enviar la solicitud: ' + error.message);
    });
    
    // Cerrar modal
    const modal = bootstrap.Modal.getInstance(document.getElementById('modalSolicitud'));
    modal.hide();
}

function aceptarSolicitud(solicitudId) {
    if (confirm('¿Aceptar la solicitud de pareja?')) {
        procesarSolicitud(solicitudId, 'aceptar');
    }
}

function rechazarSolicitud(solicitudId) {
    if (confirm('¿Rechazar la solicitud de pareja?')) {
        procesarSolicitud(solicitudId, 'rechazar');
    }
}

function procesarSolicitud(solicitudId, accion) {
    const formData = new FormData();
    formData.append('action', accion);
    formData.append('solicitud_id', solicitudId);
    
    fetch('index.php?page=solicitud-pareja', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(accion === 'aceptar' ? '¡Pareja formada exitosamente!' : 'Solicitud rechazada');
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        alert('Error al procesar la solicitud');
        console.error('Error:', error);
    });
}
</script>

<style>
.avatar-placeholder {
    width: 50px;
    height: 50px;
    background-color: #f8f9fa;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid #dee2e6;
}
</style>

<?php
require_once 'vista/usuario/layout/footer-usuario.php';
?>
