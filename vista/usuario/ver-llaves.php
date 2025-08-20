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

// Obtener datos del torneo y las llaves
require_once 'modelo/modelotorneo.php';
require_once 'modelo/modelofase.php';

$torneoModel = new Torneo();
$faseModel = new Fase();

$torneo = $torneoModel->obtenerPorId($torneo_id);
if (!$torneo) {
    header('Location: index.php?page=torneos-disponibles');
    exit();
}

$cuadro = $faseModel->obtenerCuadroTorneo($torneo_id);
$estadisticas = $faseModel->obtenerEstadisticasTorneo($torneo_id);
?>

<!-- Llaves del Torneo -->
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">
                <i class="fas fa-sitemap"></i> Llaves del Torneo: <?php echo htmlspecialchars($torneo['nombre']); ?>
            </h1>
            <div>
                <a href="<?php echo urlsite; ?>?page=torneos-disponibles" class="btn btn-outline-secondary me-2">
                    <i class="fas fa-arrow-left"></i> Volver a Torneos
                </a>
                <a href="<?php echo urlsite; ?>?page=ver-torneo&id=<?php echo $torneo_id; ?>" class="btn btn-outline-info">
                    <i class="fas fa-eye"></i> Ver Torneo
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Información del Torneo -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card border-primary shadow">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-info-circle"></i> Información del Torneo
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <p><strong>Fecha:</strong> <span class="text-primary fw-bold"><?php echo date('d/m/Y', strtotime($torneo['fecha_inicio'])); ?></span></p>
                        <p><strong>Categoría:</strong> <span class="badge bg-primary fs-6"><?php echo htmlspecialchars($torneo['categoria']); ?></span></p>
                    </div>
                    <div class="col-md-3">
                        <p><strong>Formato:</strong> <?php echo htmlspecialchars($torneo['formato'] ?? 'Eliminación Directa'); ?></p>
                        <p><strong>Estado:</strong> 
                            <span class="badge bg-<?php echo $torneo['estado'] == 'en_curso' ? 'warning' : ($torneo['estado'] == 'finalizado' ? 'success' : 'info'); ?> fs-6">
                                <?php echo ucfirst($torneo['estado']); ?>
                            </span>
                        </p>
                    </div>
                    <div class="col-md-3">
                        <p><strong>Parejas Inscritas:</strong> <span class="text-success fw-bold"><?php echo $torneo['parejas_inscritas']; ?>/<?php echo $torneo['cantidad_parejas']; ?></span></p>
                        <p><strong>Premio:</strong> <span class="text-warning fw-bold"><?php echo htmlspecialchars($torneo['premio']); ?></span></p>
                    </div>
                    <div class="col-md-3">
                        <p><strong>Total Partidos:</strong> <span class="text-info fw-bold"><?php echo $estadisticas['total_partidos'] ?? 0; ?></span></p>
                        <p><strong>Partidos Finalizados:</strong> <span class="text-success fw-bold"><?php echo $estadisticas['partidos_finalizados'] ?? 0; ?></span></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if (empty($cuadro)): ?>
<!-- No hay llaves generadas -->
<div class="row">
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-body text-center py-5">
                <i class="fas fa-sitemap fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No hay llaves generadas</h5>
                <p class="text-muted">
                    <?php if ($torneo['estado'] == 'pendiente'): ?>
                        Las llaves se generarán automáticamente cuando se complete el cupo del torneo.
                    <?php elseif ($torneo['estado'] == 'en_curso'): ?>
                        Las llaves están siendo generadas. Intenta más tarde.
                    <?php else: ?>
                        Este torneo no tiene llaves configuradas.
                    <?php endif; ?>
                </p>
            </div>
        </div>
    </div>
</div>
<?php else: ?>
<!-- Llaves del Torneo -->
<?php foreach ($cuadro as $nombre_fase => $rondas): ?>
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-header bg-success text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-trophy"></i> <?php echo htmlspecialchars($nombre_fase); ?>
                </h5>
            </div>
            <div class="card-body">
                <div class="tournament-bracket">
                    <?php 
                    $max_rondas = max(array_keys($rondas));
                    $rondas_ordenadas = [];
                    for ($i = 1; $i <= $max_rondas; $i++) {
                        if (isset($rondas[$i])) {
                            $rondas_ordenadas[$i] = $rondas[$i];
                        }
                    }
                    ?>
                    
                    <div class="row">
                        <?php foreach ($rondas_ordenadas as $numero_ronda => $partidos_ronda): ?>
                        <div class="col-md-<?php echo 12 / count($rondas_ordenadas); ?>">
                            <div class="round">
                                <h6 class="text-center mb-3 text-primary fw-bold">
                                    <?php 
                                    switch ($numero_ronda) {
                                        case 1:
                                            echo 'Primera Ronda';
                                            break;
                                        case 2:
                                            echo 'Segunda Ronda';
                                            break;
                                        case 3:
                                            echo 'Cuartos de Final';
                                            break;
                                        case 4:
                                            echo 'Semifinales';
                                            break;
                                        case 5:
                                            echo 'Final';
                                            break;
                                        default:
                                            echo "Ronda $numero_ronda";
                                    }
                                    ?>
                                </h6>
                                
                                <?php foreach ($partidos_ronda as $partido): ?>
                                <div class="match mb-3">
                                    <div class="card border-<?php echo $partido['estado'] == 'finalizado' ? 'success' : ($partido['estado'] == 'en_curso' ? 'warning' : 'secondary'); ?>">
                                        <div class="card-header py-2">
                                            <small class="text-muted">Partido #<?php echo $partido['numero_partido']; ?></small>
                                            <span class="badge bg-<?php echo $partido['estado'] == 'finalizado' ? 'success' : ($partido['estado'] == 'en_curso' ? 'warning' : 'secondary'); ?> float-end">
                                                <?php echo ucfirst($partido['estado']); ?>
                                            </span>
                                        </div>
                                        <div class="card-body p-2">
                                            <!-- Pareja 1 -->
                                            <div class="team <?php echo isset($partido['resultado_pareja1']) && $partido['resultado_pareja1'] > $partido['resultado_pareja2'] ? 'winner' : ''; ?>">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <strong><?php echo htmlspecialchars($partido['pareja1_nombre']); ?></strong>
                                                        <br>
                                                        <small class="text-muted">
                                                            <?php echo htmlspecialchars($partido['jugador1_pareja1']); ?> & 
                                                            <?php echo htmlspecialchars($partido['jugador2_pareja1']); ?>
                                                        </small>
                                                    </div>
                                                    <?php if (isset($partido['resultado_pareja1'])): ?>
                                                    <div class="score">
                                                        <span class="badge bg-primary fs-6"><?php echo $partido['resultado_pareja1']; ?></span>
                                                    </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            
                                            <hr class="my-2">
                                            
                                            <!-- Pareja 2 -->
                                            <div class="team <?php echo isset($partido['resultado_pareja2']) && $partido['resultado_pareja2'] > $partido['resultado_pareja1'] ? 'winner' : ''; ?>">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <strong><?php echo htmlspecialchars($partido['pareja2_nombre']); ?></strong>
                                                        <br>
                                                        <small class="text-muted">
                                                            <?php echo htmlspecialchars($partido['jugador1_pareja2']); ?> & 
                                                            <?php echo htmlspecialchars($partido['jugador2_pareja2']); ?>
                                                        </small>
                                                    </div>
                                                    <?php if (isset($partido['resultado_pareja2'])): ?>
                                                    <div class="score">
                                                        <span class="badge bg-primary fs-6"><?php echo $partido['resultado_pareja2']; ?></span>
                                                    </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            
                                            <?php if ($partido['estado'] == 'finalizado'): ?>
                                            <div class="mt-2 text-center">
                                                <small class="text-success">
                                                    <i class="fas fa-trophy"></i> 
                                                    <?php 
                                                    if ($partido['resultado_pareja1'] > $partido['resultado_pareja2']) {
                                                        echo htmlspecialchars($partido['pareja1_nombre']) . ' avanza';
                                                    } else {
                                                        echo htmlspecialchars($partido['pareja2_nombre']) . ' avanza';
                                                    }
                                                    ?>
                                                </small>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>

<!-- Información de Puntuación del Pádel -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card border-info shadow">
            <div class="card-header bg-info text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-info-circle"></i> Sistema de Puntuación del Pádel
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <h6 class="fw-bold text-info">Sets</h6>
                        <p class="small text-muted">Cada partido se juega al mejor de 3 sets. Un set se gana al llegar a 6 juegos con ventaja de 2.</p>
                    </div>
                    <div class="col-md-4">
                        <h6 class="fw-bold text-info">Juegos</h6>
                        <p class="small text-muted">Los juegos se cuentan: 15, 30, 40, ventaja, juego. Se necesita ventaja de 2 para ganar.</p>
                    </div>
                    <div class="col-md-4">
                        <h6 class="fw-bold text-info">Tie-break</h6>
                        <p class="small text-muted">Si un set llega a 6-6, se juega tie-break a 7 puntos con ventaja de 2.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<style>
/* Estilos para las llaves del torneo */
.tournament-bracket {
    overflow-x: auto;
}

.round {
    min-height: 200px;
}

.match {
    position: relative;
}

.match:not(:last-child)::after {
    content: '';
    position: absolute;
    right: -15px;
    top: 50%;
    width: 15px;
    height: 2px;
    background-color: #dee2e6;
}

.team {
    padding: 8px;
    border-radius: 5px;
    transition: all 0.3s;
}

.team.winner {
    background-color: #d4edda;
    border-left: 3px solid #28a745;
}

.team:hover {
    background-color: #f8f9fa;
}

.score {
    min-width: 40px;
    text-align: center;
}

.card {
    transition: all 0.3s;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

/* Responsive */
@media (max-width: 768px) {
    .tournament-bracket {
        font-size: 0.9rem;
    }
    
    .round {
        margin-bottom: 2rem;
    }
    
    .match::after {
        display: none;
    }
}
</style>

<?php
require_once 'vista/usuario/layout/footer-usuario.php';
?>
