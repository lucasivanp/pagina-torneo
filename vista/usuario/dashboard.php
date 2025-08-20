<?php
// Verificar sesión de forma simple
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar que el usuario esté logueado
if (!isset($_SESSION['usuario']) || !isset($_SESSION['id'])) {
    header('Location: index.php?page=login');
    exit();
}

// Ahora incluir el header
require_once 'vista/usuario/layout/header-usuario.php';

// Obtener estadísticas reales del usuario
require_once 'modelo/modelousuario.php';
require_once 'modelo/modelotorneo.php';
require_once 'modelo/modeloinscripcion.php';

$usuarioModel = new Usuario();
$torneoModel = new Torneo();
$inscripcionModel = new Inscripcion();

// Obtener datos del usuario
$usuario_id = $_SESSION['id'];
$usuario = $usuarioModel->obtenerUsuarioPorId($usuario_id);
$estadisticas = $usuarioModel->obtenerEstadisticasUsuario($usuario_id);

// Obtener torneos disponibles
$torneos_disponibles = $torneoModel->obtenerTodos(['estado' => 'pendiente']);

// Obtener inscripciones del usuario
$inscripciones_usuario = $inscripcionModel->obtenerInscripcionesUsuario($usuario_id);

// Calcular estadísticas
$total_torneos_inscrito = count($inscripciones_usuario);
$torneos_completados = 0;
$torneos_proximos = 0;
$premios_ganados = 0;

foreach ($inscripciones_usuario as $inscripcion) {
    if ($inscripcion['torneo_estado'] == 'finalizado') {
        $torneos_completados++;
        $premios_ganados += $inscripcion['premio_ganado'] ?? 0;
    } elseif ($inscripcion['torneo_estado'] == 'pendiente') {
        $torneos_proximos++;
    }
}
?>

<!-- Dashboard del Usuario -->
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Bienvenido, <?php echo htmlspecialchars($usuario['usuario'] ?? 'Usuario'); ?></h1>
            <div class="text-muted">
                <i class="fas fa-calendar-alt"></i> <?php echo date('d/m/Y'); ?>
            </div>
        </div>
    </div>
</div>

<!-- Tarjetas de Resumen -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Torneos Activos
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo count($torneos_disponibles); ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-trophy fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Mis Inscripciones
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_torneos_inscrito; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Próximo Torneo
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?php 
                            if (!empty($torneos_disponibles)) {
                                $proximo_torneo = $torneos_disponibles[0];
                                echo date('d M', strtotime($proximo_torneo['fecha_inicio']));
                            } else {
                                echo 'N/A';
                            }
                            ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-calendar fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Premios Ganados
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">$<?php echo number_format($premios_ganados, 0); ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-medal fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Acciones Rápidas -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Acciones Rápidas</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <a href="<?php echo urlsite; ?>?page=torneos-disponibles" class="btn btn-primary btn-block w-100">
                            <i class="fas fa-trophy mb-2"></i><br>
                            Ver Torneos
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="<?php echo urlsite; ?>?page=inscribir-torneo" class="btn btn-success btn-block w-100">
                            <i class="fas fa-user-plus mb-2"></i><br>
                            Inscribirse
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="<?php echo urlsite; ?>?page=mis-inscripciones" class="btn btn-info btn-block w-100">
                            <i class="fas fa-clipboard-list mb-2"></i><br>
                            Mis Inscripciones
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="<?php echo urlsite; ?>?page=mi-perfil" class="btn btn-warning btn-block w-100">
                            <i class="fas fa-user-edit mb-2"></i><br>
                            Editar Perfil
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Próximos Torneos -->
<?php if (!empty($torneos_disponibles)): ?>
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Próximos Torneos</h6>
                <a href="<?php echo urlsite; ?>?page=torneos-disponibles" class="btn btn-sm btn-primary">
                    Ver Todos
                </a>
            </div>
            <div class="card-body">
                <div class="row">
                    <?php foreach (array_slice($torneos_disponibles, 0, 3) as $torneo): ?>
                    <div class="col-md-4 mb-3">
                        <div class="card border-primary h-100">
                            <div class="card-header bg-primary text-white">
                                <h6 class="card-title mb-0"><?php echo htmlspecialchars($torneo['nombre']); ?></h6>
                            </div>
                            <div class="card-body">
                                <div class="row mb-2">
                                    <div class="col-6">
                                        <small class="text-muted">Fecha:</small><br>
                                        <strong><?php echo date('d/m/Y', strtotime($torneo['fecha_inicio'])); ?></strong>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted">Categoría:</small><br>
                                        <strong><?php echo htmlspecialchars($torneo['categoria']); ?></strong>
                                    </div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-6">
                                        <small class="text-muted">Premio:</small><br>
                                        <strong class="text-success"><?php echo htmlspecialchars($torneo['premio']); ?></strong>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted">Estado:</small><br>
                                        <span class="badge bg-success">Inscripciones Abiertas</span>
                                    </div>
                                </div>
                                <a href="<?php echo urlsite; ?>?page=inscribir-torneo&id=<?php echo $torneo['id']; ?>" class="btn btn-primary btn-sm w-100">
                                    <i class="fas fa-user-plus"></i> Inscribirse
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Actividad Reciente -->
<?php if (!empty($inscripciones_usuario)): ?>
<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Actividad Reciente</h6>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <?php foreach (array_slice($inscripciones_usuario, 0, 3) as $inscripcion): ?>
                    <div class="timeline-item mb-3">
                        <div class="timeline-marker bg-success"></div>
                        <div class="timeline-content">
                            <h6 class="timeline-title">Inscripción al torneo</h6>
                            <p class="timeline-text"><?php echo htmlspecialchars($inscripcion['torneo_nombre']); ?></p>
                            <small class="text-muted"><?php echo date('d/m/Y H:i', strtotime($inscripcion['fecha_inscripcion'])); ?></small>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Estadísticas</h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6 mb-3">
                        <div class="border-right">
                            <h4 class="text-primary"><?php echo $total_torneos_inscrito; ?></h4>
                            <small class="text-muted">Torneos Inscrito</small>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="border-right">
                            <h4 class="text-success"><?php echo $torneos_completados; ?></h4>
                            <small class="text-muted">Completados</small>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="border-right">
                            <h4 class="text-info"><?php echo $torneos_proximos; ?></h4>
                            <small class="text-muted">Próximos</small>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="border-right">
                            <h4 class="text-warning">$<?php echo number_format($premios_ganados, 0); ?></h4>
                            <small class="text-muted">Premios Ganados</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<style>
/* Estilos adicionales para el dashboard */
.border-left-primary {
    border-left: 0.25rem solid #4e73df !important;
}

.border-left-success {
    border-left: 0.25rem solid #1cc88a !important;
}

.border-left-info {
    border-left: 0.25rem solid #36b9cc !important;
}

.border-left-warning {
    border-left: 0.25rem solid #f6c23e !important;
}

.text-gray-800 {
    color: #5a5c69 !important;
}

.text-gray-300 {
    color: #dddfeb !important;
}

.timeline {
    position: relative;
}

.timeline-item {
    position: relative;
    padding-left: 30px;
}

.timeline-marker {
    position: absolute;
    left: 0;
    top: 0;
    width: 12px;
    height: 12px;
    border-radius: 50%;
}

.timeline-content {
    padding-left: 15px;
}

.timeline-title {
    margin-bottom: 5px;
    font-size: 14px;
}

.timeline-text {
    margin-bottom: 5px;
    font-size: 13px;
    color: #666;
}

.border-right {
    border-right: 1px solid #e3e6f0;
}
</style>

<?php
require_once 'vista/usuario/layout/footer-usuario.php';
?> 