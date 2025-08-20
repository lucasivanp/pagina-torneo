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

// Obtener datos del usuario
$usuario_id = $_SESSION['id'];
$torneo_id = $_GET['id'] ?? null;

if (!$torneo_id) {
    header('Location: index.php?page=torneos-disponibles');
    exit();
}

// Ahora incluir el header (que ya no hará redirects)
require_once 'vista/usuario/layout/header-usuario.php';

// Obtener datos reales del torneo y usuario
require_once 'modelo/modelotorneo.php';
require_once 'modelo/modelousuario.php';
require_once 'modelo/modeloinscripcion.php';

$torneoModel = new Torneo();
$usuarioModel = new Usuario();
$inscripcionModel = new Inscripcion();

// Obtener datos del torneo
$torneo = $torneoModel->obtenerPorId($torneo_id);
if (!$torneo) {
    header('Location: index.php?page=torneos-disponibles');
    exit();
}

// Verificar si el usuario ya está inscrito
$ya_inscrito = $inscripcionModel->verificarInscripcion($usuario_id, $torneo_id);

// Obtener datos del usuario
$usuario = $usuarioModel->obtenerUsuarioPorId($usuario_id);

// Mostrar mensajes de sesión si existen
$mensaje = $_SESSION['success'] ?? $_SESSION['error'] ?? '';
$tipo_mensaje = isset($_SESSION['success']) ? 'success' : (isset($_SESSION['error']) ? 'danger' : '');
unset($_SESSION['success'], $_SESSION['error']);
?>

<!-- Inscribirse al Torneo -->
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Inscribirse al Torneo</h1>
            <a href="<?php echo urlsite; ?>?page=torneos-disponibles" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Volver a Torneos
            </a>
        </div>
    </div>
</div>

<?php if ($mensaje): ?>
<div class="row mb-4">
    <div class="col-md-12">
        <div class="alert alert-<?php echo $tipo_mensaje; ?> alert-dismissible fade show" role="alert">
            <i class="fas fa-<?php echo $tipo_mensaje == 'success' ? 'check-circle' : 'exclamation-triangle'; ?>"></i>
            <?php echo htmlspecialchars($mensaje); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Información del Torneo -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card border-primary shadow">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-trophy"></i> <?php echo htmlspecialchars($torneo['nombre']); ?>
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Fecha:</strong> <span class="text-primary fw-bold"><?php echo date('d/m/Y', strtotime($torneo['fecha_inicio'])); ?></span></p>
                        <p><strong>Categoría:</strong> <span class="badge bg-primary fs-6"><?php echo htmlspecialchars($torneo['categoria']); ?></span></p>
                        <p><strong>Nivel:</strong> <?php echo htmlspecialchars($torneo['nivel'] ?: 'Todos los niveles'); ?></p>
                        <p><strong>Premio:</strong> <span class="text-success fw-bold"><?php echo htmlspecialchars($torneo['premio']); ?></span></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Lugar:</strong> <?php echo htmlspecialchars($torneo['complejo']); ?></p>
                        <p><strong>Canchas:</strong> <?php echo htmlspecialchars($torneo['canchas']); ?></p>
                        <p><strong>Inscripción:</strong> <span class="text-success fw-bold">$<?php echo number_format($torneo['precio_inscripcion'], 2); ?></span></p>
                        <p><strong>Estado:</strong> 
                            <span class="badge bg-<?php echo $torneo['estado'] == 'pendiente' ? 'success' : 'secondary'; ?> fs-6">
                                <?php echo $torneo['estado'] == 'pendiente' ? 'Inscripciones Abiertas' : ucfirst($torneo['estado']); ?>
                            </span>
                        </p>
                    </div>
                </div>
                <?php if (!empty($torneo['descripcion'])): ?>
                <div class="mt-3">
                    <p><strong>Descripción:</strong></p>
                    <p class="text-muted"><?php echo htmlspecialchars($torneo['descripcion']); ?></p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php if ($ya_inscrito): ?>
<!-- Usuario ya inscrito -->
<div class="row">
    <div class="col-md-12">
        <div class="card border-success shadow">
            <div class="card-body text-center py-5">
                <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                <h5 class="text-success">¡Ya estás inscrito!</h5>
                <p class="text-muted">Tu inscripción a este torneo ya ha sido procesada.</p>
                <div class="mt-3">
                    <a href="<?php echo urlsite; ?>?page=mis-inscripciones" class="btn btn-success">
                        <i class="fas fa-clipboard-list"></i> Ver Mis Inscripciones
                    </a>
                    <a href="<?php echo urlsite; ?>?page=torneos-disponibles" class="btn btn-outline-primary">
                        <i class="fas fa-trophy"></i> Ver Otros Torneos
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php elseif ($torneo['estado'] != 'pendiente'): ?>
<!-- Torneo no disponible -->
<div class="row">
    <div class="col-md-12">
        <div class="card border-warning shadow">
            <div class="card-body text-center py-5">
                <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                <h5 class="text-warning">Inscripciones Cerradas</h5>
                <p class="text-muted">Este torneo ya no acepta inscripciones.</p>
                <a href="<?php echo urlsite; ?>?page=torneos-disponibles" class="btn btn-primary">
                    <i class="fas fa-trophy"></i> Ver Torneos Disponibles
                </a>
            </div>
        </div>
    </div>
</div>
<?php else: ?>
<!-- Formulario de Inscripción -->
<div class="row">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">
                    <i class="fas fa-user-plus"></i> Formulario de Inscripción
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="index.php?page=procesar-inscripcion">
                    <input type="hidden" name="torneo_id" value="<?php echo $torneo_id; ?>">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Jugador</label>
                        <input type="text" class="form-control form-control-lg" value="<?php echo htmlspecialchars($usuario['usuario']); ?>" readonly>
                        <div class="form-text">Tú te inscribirás individualmente al torneo</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="observaciones" class="form-label fw-bold">Observaciones</label>
                        <textarea class="form-control form-control-lg" id="observaciones" name="observaciones" rows="3" 
                                  placeholder="Información adicional, preferencias de pareja, etc."></textarea>
                        <div class="form-text">Puedes especificar preferencias para tu futura pareja</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="observaciones" class="form-label fw-bold">Observaciones</label>
                        <textarea class="form-control form-control-lg" id="observaciones" name="observaciones" rows="3" 
                                  placeholder="Información adicional, restricciones alimentarias, etc."></textarea>
                        <div class="form-text">Cualquier información adicional que consideres importante</div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="acepto_terminos" required>
                            <label class="form-check-label fw-bold" for="acepto_terminos">
                                Acepto los términos y condiciones del torneo
                            </label>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="button" class="btn btn-outline-secondary btn-lg me-md-2" onclick="history.back()">
                            <i class="fas fa-times"></i> Cancelar
                        </button>
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-paper-plane"></i> Enviar Inscripción
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <!-- Información Importante -->
        <div class="card border-info shadow mb-4">
            <div class="card-header bg-info text-white">
                <h6 class="card-title mb-0">
                    <i class="fas fa-info-circle"></i> Información Importante
                </h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h6 class="fw-bold text-info">Nuevo Sistema de Inscripción</h6>
                    <p class="small text-muted">Ahora te inscribes individualmente y luego buscas una pareja para formar tu equipo.</p>
                </div>
                <div class="mb-3">
                    <h6 class="fw-bold text-info">Búsqueda de Pareja</h6>
                    <p class="small text-muted">Después de inscribirte, podrás ver otros jugadores disponibles y enviarles solicitudes de pareja.</p>
                </div>
                <div class="mb-3">
                    <h6 class="fw-bold text-info">Confirmación Mutua</h6>
                    <p class="small text-muted">Ambos jugadores deben confirmar para formar la pareja y participar en el torneo.</p>
                </div>
                <div class="mb-3">
                    <h6 class="fw-bold text-info">Flexibilidad</h6>
                    <p class="small text-muted">Puedes elegir con quién jugar según nivel, disponibilidad y preferencias.</p>
                </div>
            </div>
        </div>
        
        <!-- Estadísticas del Torneo -->
        <div class="card border-success shadow">
            <div class="card-header bg-success text-white">
                <h6 class="card-title mb-0">
                    <i class="fas fa-chart-bar"></i> Estadísticas del Torneo
                </h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6 mb-3">
                        <div class="h4 text-success fw-bold"><?php echo $torneo['parejas_inscritas']; ?></div>
                        <small class="text-muted">Inscritos</small>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="h4 text-primary fw-bold"><?php echo $torneo['cantidad_parejas']; ?></div>
                        <small class="text-muted">Cupo Total</small>
                    </div>
                </div>
                <div class="progress mb-3" style="height: 20px;">
                    <div class="progress-bar bg-success" style="width: <?php echo ($torneo['parejas_inscritas'] / $torneo['cantidad_parejas']) * 100; ?>%"></div>
                </div>
                <p class="small text-muted text-center">
                    <?php 
                    $plazas_disponibles = $torneo['cantidad_parejas'] - $torneo['parejas_inscritas'];
                    if ($plazas_disponibles > 0) {
                        echo "Quedan $plazas_disponibles plazas disponibles";
                    } else {
                        echo "Cupo completo - Lista de espera";
                    }
                    ?>
                </p>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<style>
/* Estilos adicionales para la inscripción */
.form-control-lg {
    font-size: 1.1rem;
    padding: 0.75rem 1rem;
}

.form-label {
    font-size: 1rem;
    margin-bottom: 0.5rem;
}

.card {
    border-radius: 15px;
}

.card-header {
    border-radius: 15px 15px 0 0 !important;
}

.progress {
    border-radius: 10px;
}

.badge {
    font-size: 0.9rem;
    padding: 0.5rem 0.75rem;
}
</style>

<?php
require_once 'vista/usuario/layout/footer-usuario.php';
?> 