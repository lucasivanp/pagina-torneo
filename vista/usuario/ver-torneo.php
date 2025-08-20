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

// Obtener ID del torneo
$torneo_id = $_GET['id'] ?? null;
if (!$torneo_id) {
    header('Location: index.php?page=torneos-disponibles');
    exit();
}

// Ahora incluir el header
require_once 'vista/usuario/layout/header-usuario.php';

// Obtener datos del torneo
require_once 'modelo/modelotorneo.php';
require_once 'modelo/modeloinscripcion.php';

$torneoModel = new Torneo();
$inscripcionModel = new Inscripcion();

$torneo = $torneoModel->obtenerPorId($torneo_id);
if (!$torneo) {
    header('Location: index.php?page=torneos-disponibles');
    exit();
}

// Verificar si el usuario ya está inscrito
$usuario_id = $_SESSION['id'];
$ya_inscrito = $inscripcionModel->verificarInscripcion($usuario_id, $torneo_id);
$ya_inscrito = (bool) $ya_inscrito; // Asegurar que sea booleano

// Obtener inscripciones del torneo
$inscripciones = $inscripcionModel->obtenerInscripcionesTorneo($torneo_id);
?>

<!-- Detalles del Torneo -->
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">
                <i class="fas fa-trophy"></i> <?php echo htmlspecialchars($torneo['nombre'] ?? 'Torneo sin nombre'); ?>
            </h1>
            <div>
                <a href="<?php echo urlsite; ?>?page=torneos-disponibles" class="btn btn-outline-secondary me-2">
                    <i class="fas fa-arrow-left"></i> Volver a Torneos
                </a>
                <?php if (($torneo['estado'] ?? 'pendiente') == 'en_curso' || ($torneo['estado'] ?? 'pendiente') == 'finalizado'): ?>
                <a href="<?php echo urlsite; ?>?page=ver-llaves&id=<?php echo $torneo_id; ?>" class="btn btn-outline-success">
                    <i class="fas fa-sitemap"></i> Ver Llaves
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Información Principal del Torneo -->
<div class="row mb-4">
    <div class="col-md-8">
        <div class="card border-primary shadow">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-info-circle"></i> Información del Torneo
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Fecha de Inicio:</strong> <span class="text-primary fw-bold"><?php echo !empty($torneo['fecha_inicio']) ? date('d/m/Y', strtotime($torneo['fecha_inicio'])) : 'No especificada'; ?></span></p>
                        <p><strong>Fecha de Fin:</strong> <span class="text-primary fw-bold"><?php echo !empty($torneo['fecha_fin']) ? date('d/m/Y', strtotime($torneo['fecha_fin'])) : 'No especificada'; ?></span></p>
                        <p><strong>Categoría:</strong> <span class="badge bg-primary fs-6"><?php echo htmlspecialchars($torneo['categoria'] ?? 'No especificada'); ?></span></p>
                        <p><strong>Nivel:</strong> <span class="badge bg-secondary fs-6"><?php echo htmlspecialchars($torneo['nivel'] ?? 'No especificado'); ?></span></p>
                        <?php if (!empty($torneo['complejo'])): ?>
                        <p><strong>Complejo:</strong> <span class="text-primary fw-bold"><?php echo htmlspecialchars($torneo['complejo']); ?></span></p>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Estado:</strong> 
                            <span class="badge bg-<?php echo ($torneo['estado'] ?? 'pendiente') == 'en_curso' ? 'warning' : (($torneo['estado'] ?? 'pendiente') == 'finalizado' ? 'success' : 'info'); ?> fs-6">
                                <?php echo ucfirst($torneo['estado'] ?? 'pendiente'); ?>
                            </span>
                        </p>
                        <p><strong>Parejas Inscritas:</strong> <span class="text-success fw-bold"><?php echo $torneo['parejas_inscritas'] ?? 0; ?>/<?php echo $torneo['cantidad_parejas'] ?? 0; ?></span></p>
                        <p><strong>Premio:</strong> <span class="text-warning fw-bold"><?php echo htmlspecialchars($torneo['premio'] ?? 'No especificado'); ?></span></p>
                        <p><strong>Precio de Inscripción:</strong> <span class="text-info fw-bold"><?php echo ($torneo['precio_inscripcion'] ?? 0) > 0 ? '$' . number_format($torneo['precio_inscripcion'], 2) : 'Gratis'; ?></span></p>
                        <?php if (!empty($torneo['canchas'])): ?>
                        <p><strong>Canchas:</strong> <span class="text-success fw-bold"><?php echo htmlspecialchars($torneo['canchas']); ?></span></p>
                        <?php endif; ?>
                    </div>
                </div>
                
                <?php if (!empty($torneo['descripcion'])): ?>
                <hr>
                <div class="mt-3">
                    <h6 class="fw-bold">Descripción:</h6>
                    <p class="text-muted"><?php echo nl2br(htmlspecialchars($torneo['descripcion'])); ?></p>
                </div>
                <?php else: ?>
                <hr>
                <div class="mt-3">
                    <h6 class="fw-bold">Descripción:</h6>
                    <p class="text-muted">No hay descripción disponible para este torneo.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <!-- Estado de Inscripción -->
        <div class="card border-<?php echo $ya_inscrito ? 'success' : 'info'; ?> shadow mb-3">
            <div class="card-header bg-<?php echo $ya_inscrito ? 'success' : 'info'; ?> text-white">
                <h6 class="card-title mb-0">
                    <i class="fas fa-<?php echo $ya_inscrito ? 'check-circle' : 'info-circle'; ?>"></i> 
                    Estado de Inscripción
                </h6>
            </div>
            <div class="card-body text-center">
                <?php if ($ya_inscrito): ?>
                    <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                    <h6 class="text-success">¡Ya estás inscrito!</h6>
                    <p class="small text-muted">Tu equipo está registrado en este torneo</p>
                    <a href="<?php echo urlsite; ?>?page=mis-inscripciones" class="btn btn-outline-success btn-sm">
                        <i class="fas fa-eye"></i> Ver Mis Inscripciones
                    </a>
                <?php else: ?>
                    <?php if (($torneo['estado'] ?? 'pendiente') == 'pendiente' && ($torneo['parejas_inscritas'] ?? 0) < ($torneo['cantidad_parejas'] ?? 0)): ?>
                        <i class="fas fa-user-plus fa-3x text-info mb-3"></i>
                        <h6 class="text-info">Cupos Disponibles</h6>
                        <p class="small text-muted"><?php echo max(0, ($torneo['cantidad_parejas'] ?? 0) - ($torneo['parejas_inscritas'] ?? 0)); ?> cupos restantes</p>
                        <a href="<?php echo urlsite; ?>?page=inscribir-torneo&id=<?php echo $torneo_id; ?>" class="btn btn-primary">
                            <i class="fas fa-sign-in-alt"></i> Inscribirse
                        </a>
                    <?php elseif (($torneo['estado'] ?? 'pendiente') == 'pendiente'): ?>
                        <i class="fas fa-times-circle fa-3x text-warning mb-3"></i>
                        <h6 class="text-warning">Cupo Completo</h6>
                        <p class="small text-muted">No hay más cupos disponibles</p>
                        <button class="btn btn-secondary btn-sm" disabled>
                            <i class="fas fa-ban"></i> Sin Cupos
                        </button>
                    <?php else: ?>
                        <i class="fas fa-clock fa-3x text-secondary mb-3"></i>
                        <h6 class="text-secondary">Torneo <?php echo ucfirst($torneo['estado'] ?? 'pendiente'); ?></h6>
                        <p class="small text-muted">Las inscripciones han finalizado</p>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Progreso del Torneo -->
        <div class="card border-secondary shadow">
            <div class="card-header bg-secondary text-white">
                <h6 class="card-title mb-0">
                    <i class="fas fa-chart-line"></i> Progreso
                </h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="d-flex justify-content-between">
                        <small>Inscripciones</small>
                        <small><?php echo $torneo['parejas_inscritas'] ?? 0; ?>/<?php echo $torneo['cantidad_parejas'] ?? 0; ?></small>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-success" role="progressbar" 
                             style="width: <?php echo ($torneo['cantidad_parejas'] ?? 0) > 0 ? (($torneo['parejas_inscritas'] ?? 0) / ($torneo['cantidad_parejas'] ?? 0)) * 100 : 0; ?>%"></div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <div class="d-flex justify-content-between">
                        <small>Estado</small>
                        <small><?php echo ucfirst($torneo['estado'] ?? 'pendiente'); ?></small>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <?php 
                        $progreso = 0;
                        switch ($torneo['estado'] ?? 'pendiente') {
                            case 'pendiente': $progreso = 25; break;
                            case 'en_curso': $progreso = 75; break;
                            case 'finalizado': $progreso = 100; break;
                        }
                        ?>
                        <div class="progress-bar bg-<?php echo ($torneo['estado'] ?? 'pendiente') == 'finalizado' ? 'success' : 'warning'; ?>" 
                             role="progressbar" style="width: <?php echo $progreso; ?>%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Parejas Inscritas -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-header bg-success text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-users"></i> Parejas Inscritas (<?php echo count($inscripciones); ?>)
                </h5>
            </div>
            <div class="card-body">
                <?php if (empty($inscripciones)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                        <h6 class="text-muted">No hay parejas inscritas aún</h6>
                        <p class="text-muted">Sé el primero en inscribirse</p>
                    </div>
                <?php else: ?>
                    <div class="row">
                        <?php foreach ($inscripciones as $inscripcion): ?>
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card border-success h-100">
                                <div class="card-body">
                                    <h6 class="card-title text-success">
                                        <i class="fas fa-user-friends"></i> 
                                        <?php echo htmlspecialchars($inscripcion['nombre_equipo'] ?? 'Sin Nombre'); ?>
                                    </h6>
                                    <p class="card-text small">
                                        <strong>Jugador 1:</strong> <?php echo htmlspecialchars($inscripcion['jugador1_nombre'] ?? 'N/A'); ?><br>
                                        <strong>Jugador 2:</strong> <?php echo htmlspecialchars($inscripcion['jugador2_nombre'] ?? 'N/A'); ?>
                                    </p>
                                    <small class="text-muted">
                                        <i class="fas fa-calendar"></i> 
                                        <?php echo date('d/m/Y', strtotime($inscripcion['fecha_inscripcion'])); ?>
                                    </small>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Reglas del Torneo -->
<div class="row">
    <div class="col-md-12">
        <div class="card border-info shadow">
            <div class="card-header bg-info text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-book"></i> Reglas del Pádel
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <h6 class="fw-bold text-info">Formato de Juego</h6>
                        <ul class="small text-muted">
                            <li>Dobles (2 vs 2)</li>
                            <li>Mejor de 3 sets</li>
                            <li>Sets a 6 juegos</li>
                            <li>Ventaja de 2 para ganar</li>
                        </ul>
                    </div>
                    <div class="col-md-4">
                        <h6 class="fw-bold text-info">Sistema de Puntuación</h6>
                        <ul class="small text-muted">
                            <li>Juegos: 15, 30, 40, ventaja</li>
                            <li>Tie-break a 7 puntos</li>
                            <li>Ventaja de 2 en tie-break</li>
                            <li>Deuce en 40-40</li>
                        </ul>
                    </div>
                    <div class="col-md-4">
                        <h6 class="fw-bold text-info">Reglas Especiales</h6>
                        <ul class="small text-muted">
                            <li>Pelota puede rebotar en paredes</li>
                            <li>Un solo rebote en el suelo</li>
                            <li>Servicio cruzado obligatorio</li>
                            <li>Cambio de lado en sets impares</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require_once 'vista/usuario/layout/footer-usuario.php';
?>
