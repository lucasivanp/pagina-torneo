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

// Ahora incluir el header (que ya no hará redirects)
require_once 'vista/usuario/layout/header-usuario.php';

// Obtener inscripciones reales del usuario
$usuario_id = $_SESSION['id'];
require_once 'modelo/modeloinscripcion.php';
require_once 'modelo/modelotorneo.php';

$inscripcionModel = new Inscripcion();
$torneoModel = new Torneo();

// Obtener inscripciones individuales del usuario
$inscripciones = $inscripcionModel->obtenerInscripcionesIndividualesUsuario($usuario_id);

// Calcular estadísticas
$total_inscripciones = count($inscripciones);
$inscripciones_pendientes = 0;
$inscripciones_confirmadas = 0;
$inscripciones_canceladas = 0;

foreach ($inscripciones as $inscripcion) {
    switch ($inscripcion['estado']) {
        case 'pendiente':
            $inscripciones_pendientes++;
            break;
        case 'confirmado':
            $inscripciones_confirmadas++;
            break;
        case 'cancelado':
            $inscripciones_canceladas++;
            break;
    }
}

// Obtener filtros
$filtro_estado = $_GET['estado'] ?? '';
$filtro_torneo = $_GET['torneo'] ?? '';

// Aplicar filtros
if (!empty($filtro_estado)) {
    $inscripciones = array_filter($inscripciones, function($inscripcion) use ($filtro_estado) {
        return $inscripcion['estado'] == $filtro_estado;
    });
}

if (!empty($filtro_torneo)) {
    $inscripciones = array_filter($inscripciones, function($inscripcion) use ($filtro_torneo) {
        return stripos($inscripcion['torneo_nombre'], $filtro_torneo) !== false;
    });
}
?>

<!-- Mis Inscripciones -->
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Mis Inscripciones</h1>
            <a href="<?php echo urlsite; ?>?page=usuario-dashboard" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Volver al Dashboard
            </a>
        </div>
    </div>
</div>

<!-- Resumen de Participación -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Inscripciones
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_inscripciones; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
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
                            Pendientes
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $inscripciones_pendientes; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-clock fa-2x text-gray-300"></i>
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
                            Confirmadas
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $inscripciones_confirmadas; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-danger shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                            Canceladas
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $inscripciones_canceladas; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-times-circle fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filtros -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">
                    <i class="fas fa-filter"></i> Filtros
                </h5>
            </div>
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <input type="hidden" name="page" value="mis-inscripciones">
                    
                    <div class="col-md-4">
                        <label for="filtro_estado" class="form-label">Estado</label>
                        <select class="form-select" id="filtro_estado" name="estado">
                            <option value="">Todos los estados</option>
                            <option value="pendiente" <?php echo $filtro_estado == 'pendiente' ? 'selected' : ''; ?>>Pendiente</option>
                            <option value="confirmado" <?php echo $filtro_estado == 'confirmado' ? 'selected' : ''; ?>>Confirmado</option>
                            <option value="cancelado" <?php echo $filtro_estado == 'cancelado' ? 'selected' : ''; ?>>Cancelado</option>
                        </select>
                    </div>
                    
                    <div class="col-md-4">
                        <label for="filtro_torneo" class="form-label">Torneo</label>
                        <input type="text" class="form-control" id="filtro_torneo" name="torneo" 
                               value="<?php echo htmlspecialchars($filtro_torneo); ?>" 
                               placeholder="Buscar por nombre del torneo">
                    </div>
                    
                    <div class="col-md-4">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i> Filtrar
                            </button>
                            <a href="<?php echo urlsite; ?>?page=mis-inscripciones" class="btn btn-outline-secondary">
                                <i class="fas fa-refresh"></i> Limpiar
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Lista de Inscripciones -->
<div class="row">
    <div class="col-md-12">
        <?php if (!empty($inscripciones)): ?>
            <?php foreach ($inscripciones as $inscripcion): ?>
                <div class="card shadow mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-trophy text-warning"></i>
                            <?php echo htmlspecialchars($inscripcion['torneo_nombre']); ?>
                        </h5>
                        <span class="badge bg-<?php 
                            echo $inscripcion['estado'] == 'pendiente' ? 'warning' : 
                                ($inscripcion['estado'] == 'confirmado' ? 'success' : 'danger'); 
                        ?> fs-6">
                            <?php echo ucfirst($inscripcion['estado']); ?>
                        </span>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Fecha del Torneo:</strong> <?php echo date('d/m/Y', strtotime($inscripcion['fecha_inicio'])); ?></p>
                                <p><strong>Categoría:</strong> <?php echo htmlspecialchars($inscripcion['categoria']); ?></p>
                                <p><strong>Nivel:</strong> <?php echo htmlspecialchars($inscripcion['nivel']); ?></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Estado del Torneo:</strong> 
                                    <span class="badge bg-<?php 
                                        echo $inscripcion['torneo_estado'] == 'pendiente' ? 'warning' : 
                                            ($inscripcion['torneo_estado'] == 'en_curso' ? 'info' : 'success'); 
                                    ?>">
                                        <?php echo ucfirst($inscripcion['torneo_estado']); ?>
                                    </span>
                                </p>
                                <p><strong>Fecha de Inscripción:</strong> <?php echo date('d/m/Y', strtotime($inscripcion['fecha_inscripcion'])); ?></p>
                                <?php if (!empty($inscripcion['observaciones'])): ?>
                                    <p><strong>Observaciones:</strong> <?php echo htmlspecialchars($inscripcion['observaciones']); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <?php if ($inscripcion['estado'] == 'pendiente'): ?>
                                    <span class="text-muted">
                                        <i class="fas fa-info-circle"></i> 
                                        Esperando confirmación. Busca una pareja para completar tu equipo.
                                    </span>
                                <?php elseif ($inscripcion['estado'] == 'confirmado'): ?>
                                    <span class="text-success">
                                        <i class="fas fa-check-circle"></i> 
                                        Pareja confirmada. ¡Listo para jugar!
                                    </span>
                                <?php else: ?>
                                    <span class="text-danger">
                                        <i class="fas fa-times-circle"></i> 
                                        Inscripción cancelada.
                                    </span>
                                <?php endif; ?>
                            </div>
                            <div class="btn-group">
                                <?php if ($inscripcion['estado'] == 'pendiente'): ?>
                                    <a href="<?php echo urlsite; ?>?page=buscar-pareja&id=<?php echo $inscripcion['torneo_id']; ?>" 
                                       class="btn btn-primary btn-sm">
                                        <i class="fas fa-user-plus"></i> Buscar Pareja
                                    </a>
                                    <button class="btn btn-danger btn-sm" onclick="cancelarInscripcion(<?php echo $inscripcion['id']; ?>)">
                                        <i class="fas fa-times"></i> Cancelar
                                    </button>
                                <?php endif; ?>
                                
                                <?php if ($inscripcion['torneo_estado'] == 'en_curso' || $inscripcion['torneo_estado'] == 'finalizado'): ?>
                                    <a href="<?php echo urlsite; ?>?page=ver-llaves&id=<?php echo $inscripcion['torneo_id']; ?>" 
                                       class="btn btn-info btn-sm">
                                        <i class="fas fa-sitemap"></i> Ver Llaves
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="card shadow">
                <div class="card-body text-center py-5">
                    <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No tienes inscripciones</h5>
                    <p class="text-muted">Aún no te has inscrito en ningún torneo.</p>
                    <a href="<?php echo urlsite; ?>?page=torneos-disponibles" class="btn btn-primary">
                        <i class="fas fa-trophy"></i> Ver Torneos Disponibles
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
function cancelarInscripcion(inscripcionId) {
    if (confirm('¿Estás seguro de que quieres cancelar esta inscripción?')) {
        // Aquí puedes implementar la lógica para cancelar la inscripción
        alert('Función de cancelación en desarrollo');
    }
}
</script>

<?php
require_once 'vista/usuario/layout/footer-usuario.php';
?> 