<?php
/**
 * Ver Cuadro del Torneo - Responsive Tournament Bracket
 * 
 * Implementación moderna usando Flexbox y CSS avanzado para crear
 * brackets de torneo completamente responsivos y profesionales.
 * 
 * Características:
 * - Layout horizontal tradicional (izquierda a derecha)
 * - Líneas de conexión dinámicas entre rondas
 * - Diseño completamente responsivo
 * - Animaciones suaves y efectos visuales
 * - Soporte para diferentes tamaños de torneo
 */

// Verificar sesión ANTES de incluir cualquier header
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar que el usuario esté logueado
if (!isset($_SESSION['usuario']) || !isset($_SESSION['id'])) {
    header('Location: index.php?page=login');
    exit();
}

require_once 'modelo/modeloinscripcion.php';
require_once 'modelo/modelotorneo.php';

$inscripcionModel = new Inscripcion();
$torneoModel = new Torneo();

$usuario_id = $_SESSION['id'];
$pareja_id = isset($_GET['pareja_id']) ? (int)$_GET['pareja_id'] : 0;

if (!$pareja_id) {
    header('Location: index.php?page=mis-parejas');
    exit();
}

// Obtener información del torneo
try {
    $pareja = $torneoModel->obtenerParejaPorId($pareja_id);
    $torneo = $torneoModel->obtenerTorneoPorPareja($pareja_id);
    $total_inscripciones = $torneoModel->obtenerTotalInscripcionesTorneo($torneo['id']);
    $parejas_inscritas = $torneoModel->obtenerParejasInscritasTorneo($torneo['id']);
    $posicion_usuario = $torneoModel->obtenerPosicionParejaEnTorneo($pareja_id, $torneo['id']);
    
    // Obtener la capacidad máxima del torneo
    $capacidad_torneo = isset($torneo['max_participantes']) ? (int)$torneo['max_participantes'] : 16;
} catch (Exception $e) {
    header('Location: index.php?page=mis-parejas');
    exit();
}

require_once 'vista/usuario/layout/header-usuario.php';
?>

<!-- Header del Cuadro del Torneo -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="h3 mb-0">
                    <i class="fas fa-trophy text-warning"></i> 
                    Cuadro del Torneo: <?php echo htmlspecialchars($torneo['nombre']); ?>
                </h1>
                <p class="text-muted mb-0">
                    <i class="fas fa-users"></i> 
                    <?php echo $total_inscripciones; ?> parejas inscritas de <?php echo $capacidad_torneo; ?> cupos disponibles
                </p>
                <p class="text-muted mb-0">
                    <i class="fas fa-trophy"></i> 
                    Torneo de <?php echo $capacidad_torneo; ?> parejas - <?php echo ceil(log($capacidad_torneo, 2)); ?> rondas
                </p>
            </div>
            <div class="text-end">
                <a href="<?php echo urlsite; ?>?page=mis-parejas" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Volver a Mis Parejas
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Información del Torneo -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="alert alert-info">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h6 class="mb-1">
                        <i class="fas fa-map-marker-alt"></i>
                        <strong>Tu pareja está inscrita y confirmada</strong>
                    </h6>
                    <small>
                        Verás tu pareja resaltada en azul y los <?php echo $capacidad_torneo; ?> cuadros del torneo (<?php echo ($capacidad_torneo - count($parejas_inscritas)); ?> disponibles)
                    </small>
                </div>
                <div class="col-md-4 text-end">
                    <div class="progress" style="height: 25px;">
                        <div class="progress-bar bg-success" role="progressbar" 
                             style="width: <?php echo (count($parejas_inscritas) / $capacidad_torneo * 100); ?>%" 
                             aria-valuenow="<?php echo count($parejas_inscritas); ?>" 
                             aria-valuemin="0" 
                             aria-valuemax="<?php echo $capacidad_torneo; ?>">
                            <?php echo count($parejas_inscritas); ?> / <?php echo $capacidad_torneo; ?> parejas confirmadas
                        </div>
                    </div>
                    <div class="mt-2">
                        <small class="text-muted">
                            <i class="fas fa-clock"></i> 
                            <?php echo ($capacidad_torneo - count($parejas_inscritas)); ?> cupos disponibles
                        </small>
                        <?php if (count($parejas_inscritas) >= $capacidad_torneo): ?>
                            <div class="mt-1">
                                <span class="badge bg-success">
                                    <i class="fas fa-check-circle"></i> Torneo Completo
                                </span>
                            </div>
                        <?php elseif (count($parejas_inscritas) >= $capacidad_torneo * 0.75): ?>
                            <div class="mt-1">
                                <span class="badge bg-warning text-dark">
                                    <i class="fas fa-exclamation-triangle"></i> Casi Completo
                                </span>
                            </div>
                        <?php else: ?>
                            <div class="mt-1">
                                <span class="badge bg-info">
                                    <i class="fas fa-info-circle"></i> Inscripciones Abiertas
                                </span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Información de la Estructura del Torneo -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h6 class="mb-0"><i class="fas fa-sitemap"></i> Estructura del Torneo</h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-3">
                        <div class="border rounded p-3">
                            <h5 class="text-primary"><?php echo $capacidad_torneo; ?></h5>
                            <small class="text-muted">Parejas Máximas</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="border rounded p-3">
                            <h5 class="text-success"><?php echo ceil($capacidad_torneo / 2); ?></h5>
                            <small class="text-muted">Partidos Primera Ronda</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="border rounded p-3">
                            <h5 class="text-warning"><?php echo ceil(ceil($capacidad_torneo / 2) / 2); ?></h5>
                            <small class="text-muted">Partidos Semifinal</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="border rounded p-3">
                            <h5 class="text-danger">1</h5>
                            <small class="text-muted">Partido Final</small>
                        </div>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-12">
                        <div class="alert alert-info mb-0">
                            <i class="fas fa-info-circle"></i>
                            <strong>Formato:</strong> Sistema de eliminación simple. Las parejas se enfrentan en cada ronda y solo las ganadoras avanzan a la siguiente fase hasta llegar a la final.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Leyenda -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-info-circle"></i> Leyenda</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="d-flex align-items-center">
                            <div class="tu-pareja me-2" style="width: 20px; height: 20px; border-radius: 4px;"></div>
                            <small class="text-muted">- Tu pareja</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="d-flex align-items-center">
                            <span class="team-name confirmada me-2">Pareja Confirmada</span>
                            <small class="text-muted">- Otra pareja</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="d-flex align-items-center">
                            <span class="team-name pendiente me-2">Pendiente</span>
                            <small class="text-muted">- Cupo disponible (<?php echo $capacidad_torneo; ?> total)</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="d-flex align-items-center">
                            <div class="partido-futuro me-2" style="width: 20px; height: 20px; border-radius: 4px;"></div>
                            <small class="text-muted">- Partido futuro</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Cuadro del Torneo Responsive -->
<div class="row">
    <div class="col-md-12">
        <div class="tournament-bracket" data-total-matches="<?php echo $capacidad_torneo; ?>">
            <?php
            $partidosPrimeraRonda = ceil($capacidad_torneo / 2);
            $partidosSemifinal = ceil($partidosPrimeraRonda / 2);
            ?>
            
            <!-- Primera Ronda -->
            <div class="bracket-round round-1">
                <h3 class="round-title">Primera Ronda</h3>
                <div class="matches-container">
                    <?php for ($i = 0; $i < $partidosPrimeraRonda; $i++): ?>
                        <?php
                        $pareja1Index = $i * 2;
                        $pareja2Index = $i * 2 + 1;
                        
                        $pareja1 = isset($parejas_inscritas[$pareja1Index]) ? $parejas_inscritas[$pareja1Index] : null;
                        $pareja2 = isset($parejas_inscritas[$pareja2Index]) ? $parejas_inscritas[$pareja2Index] : null;
                        
                        $esParejaUsuario1 = $pareja1 && $pareja1['id'] == $pareja_id;
                        $esParejaUsuario2 = $pareja2 && $pareja2['id'] == $pareja_id;
                        ?>
                        
                        <div class="match <?php echo ($esParejaUsuario1 || $esParejaUsuario2) ? 'user-match' : ''; ?>" data-match="<?php echo $i; ?>">
                            <div class="team <?php echo $esParejaUsuario1 ? 'user-team' : ''; ?>">
                                <span class="team-name <?php echo $pareja1 ? 'confirmed' : 'pending'; ?>">
                                    <?php if ($pareja1): ?>
                                        <?php echo htmlspecialchars($pareja1['nombre_equipo'] ?: 'Pareja ' . ($pareja1Index + 1)); ?>
                                        <br><small><?php echo htmlspecialchars($pareja1['jugador1_nombre'] . ' & ' . $pareja1['jugador2_nombre']); ?></small>
                                    <?php else: ?>
                                        Pareja pendiente<br><small>Esperando oponentes</small>
                                    <?php endif; ?>
                                </span>
                                <span class="score">-</span>
                            </div>
                            <div class="team <?php echo $esParejaUsuario2 ? 'user-team' : ''; ?>">
                                <span class="team-name <?php echo $pareja2 ? 'confirmed' : 'pending'; ?>">
                                    <?php if ($pareja2): ?>
                                        <?php echo htmlspecialchars($pareja2['nombre_equipo'] ?: 'Pareja ' . ($pareja2Index + 1)); ?>
                                        <br><small><?php echo htmlspecialchars($pareja2['jugador1_nombre'] . ' & ' . $pareja2['jugador2_nombre']); ?></small>
                                    <?php else: ?>
                                        Pareja pendiente<br><small>Esperando oponentes</small>
                                    <?php endif; ?>
                                </span>
                                <span class="score">-</span>
                            </div>
                        </div>
                    <?php endfor; ?>
                </div>
            </div>
            
            <!-- Semifinal -->
            <div class="bracket-round round-2">
                <h3 class="round-title">Semifinal</h3>
                <div class="matches-container">
                    <?php for ($i = 0; $i < $partidosSemifinal; $i++): ?>
                        <div class="match future-match" data-match="<?php echo $i; ?>">
                            <div class="team">
                                <span class="team-name pending">
                                    Pareja pendiente<br><small>Esperando oponentes</small>
                                </span>
                                <span class="score">-</span>
                            </div>
                            <div class="team">
                                <span class="team-name pending">
                                    Pareja pendiente<br><small>Esperando oponentes</small>
                                </span>
                                <span class="score">-</span>
                            </div>
                        </div>
                    <?php endfor; ?>
                </div>
            </div>
            
            <!-- Final -->
            <div class="bracket-round round-3">
                <h3 class="round-title">Final</h3>
                <div class="matches-container">
                    <div class="match final-match">
                        <div class="team">
                            <span class="team-name pending">
                                Pareja pendiente<br><small>Esperando oponentes</small>
                            </span>
                            <span class="score">-</span>
                        </div>
                        <div class="team">
                            <span class="team-name pending">
                                Pareja pendiente<br><small>Esperando oponentes</small>
                            </span>
                            <span class="score">-</span>
                        </div>
                    </div>
                </div>
                
                <!-- Campeón -->
                <div class="champion-section">
                    <div class="champion-cup">
                        <i class="fas fa-trophy fa-3x text-warning"></i>
                        <h4 class="mt-3 mb-2">¡Campeones!</h4>
                        <p class="champion-name">Pendiente</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* ===== TOURNAMENT BRACKET - RESPONSIVE FLEXBOX IMPLEMENTATION ===== */

.tournament-bracket {
    display: flex;
    flex-direction: row;
    justify-content: flex-start;
    align-items: flex-start;
    gap: 2rem;
    padding: 2rem;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 1rem;
    border: 2px solid #dee2e6;
    position: relative;
    min-height: 600px;
    overflow-x: auto;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
}

/* ===== BRACKET ROUNDS ===== */

.bracket-round {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 1.5rem;
    min-width: 320px;
    flex-shrink: 0;
    position: relative;
}

.round-1 { order: 1; }
.round-2 { order: 2; }
.round-3 { order: 3; }

.round-title {
    font-weight: 700;
    color: #495057;
    font-size: 1.25rem;
    margin-bottom: 1rem;
    text-align: center;
    background: #ffffff;
    padding: 0.75rem 1.5rem;
    border-radius: 2rem;
    border: 3px solid;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
    position: relative;
    z-index: 2;
}

.round-1 .round-title { border-color: #28a745; }
.round-2 .round-title { border-color: #ffc107; }
.round-3 .round-title { border-color: #dc3545; }

/* ===== MATCHES CONTAINER ===== */

.matches-container {
    display: flex;
    flex-direction: column;
    gap: 1rem;
    align-items: center;
    width: 100%;
    position: relative;
}

/* ===== INDIVIDUAL MATCHES ===== */

.match {
    background: #ffffff;
    border: 3px solid #dee2e6;
    border-radius: 0.75rem;
    padding: 1rem;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
    min-width: 100%;
    max-width: 300px;
    flex-shrink: 0;
    position: relative;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.match:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
}

.match.user-match {
    border-color: #2196f3;
    box-shadow: 0 6px 20px rgba(33, 150, 243, 0.4);
}

.match.future-match {
    background: #f8f9fa;
    border-color: #ced4da;
    opacity: 0.8;
}

.match.final-match {
    border-color: #dc3545;
    box-shadow: 0 6px 20px rgba(220, 53, 69, 0.3);
}

/* ===== TEAM BOXES ===== */

.team {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem 1rem;
    border-bottom: 2px solid #e9ecef;
    background: #ffffff;
    border-radius: 0.5rem;
    margin-bottom: 0.5rem;
    transition: all 0.3s ease;
}

.team:last-child {
    border-bottom: none;
    margin-bottom: 0;
}

.team:hover {
    background: #f8f9fa;
    transform: translateY(-2px);
}

.team.user-team {
    background: #2196f3 !important;
    color: white !important;
    border-radius: 0.5rem;
    padding: 0.75rem 1rem !important;
    margin: -0.75rem -1rem !important;
}

.team.user-team .team-name {
    color: white !important;
    font-weight: 700 !important;
}

.team.user-team .score {
    background: white !important;
    color: #2196f3 !important;
}

/* ===== TEAM NAMES ===== */

.team-name {
    font-size: 0.95rem;
    color: #495057;
    flex: 1;
    line-height: 1.4;
    font-weight: 500;
}

.team-name.pending {
    color: #6c757d;
    font-style: italic;
}

.team-name.confirmed {
    color: #495057;
    font-weight: 600;
}

.team-name small {
    font-size: 0.8rem;
    color: #6c757d;
    display: block;
    margin-top: 0.25rem;
    opacity: 0.8;
}

.team.user-team .team-name small {
    color: rgba(255, 255, 255, 0.9) !important;
}

/* ===== SCORE DISPLAY ===== */

.score {
    background: #007bff;
    color: white;
    padding: 0.5rem 0.75rem;
    border-radius: 0.5rem;
    font-weight: 700;
    min-width: 2.5rem;
    text-align: center;
    font-size: 0.9rem;
    box-shadow: 0 2px 8px rgba(0, 123, 255, 0.3);
}

/* ===== CHAMPION SECTION ===== */

.champion-section {
    text-align: center;
    margin-top: 1.5rem;
    background: #ffffff;
    border: 3px solid #dee2e6;
    border-radius: 1.25rem;
    padding: 1.5rem;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
    width: 100%;
}

.champion-cup {
    background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);
    padding: 2rem;
    border-radius: 1.25rem;
    box-shadow: 0 8px 32px rgba(255, 215, 0, 0.4);
}

.champion-name {
    font-weight: 700;
    color: #856404;
    margin: 0;
    font-size: 1.1rem;
}

/* ===== CONNECTION LINES ===== */

.bracket-round::after {
    content: '';
    position: absolute;
    right: -1rem;
    top: 50%;
    width: 1rem;
    height: 2px;
    background: #6c757d;
    border-radius: 1px;
    z-index: 1;
}

.bracket-round:last-child::after {
    display: none;
}

/* ===== RESPONSIVE DESIGN ===== */

@media (max-width: 1200px) {
    .tournament-bracket {
        gap: 1.5rem;
        padding: 1.5rem;
    }
    
    .bracket-round {
        min-width: 280px;
    }
    
    .match {
        max-width: 260px;
    }
}

@media (max-width: 992px) {
    .tournament-bracket {
        gap: 1rem;
        padding: 1rem;
    }
    
    .bracket-round {
        min-width: 260px;
    }
    
    .match {
        max-width: 240px;
        padding: 0.75rem;
    }
    
    .team {
        padding: 0.5rem 0.75rem;
    }
}

@media (max-width: 768px) {
    .tournament-bracket {
        flex-direction: column;
        gap: 1.5rem;
        padding: 1rem;
        overflow-x: visible;
    }
    
    .bracket-round {
        min-width: 100%;
        gap: 1rem;
    }
    
    .match {
        min-width: 100%;
        max-width: 100%;
        padding: 0.75rem;
    }
    
    .team {
        padding: 0.5rem 0.75rem;
    }
    
    .team-name {
        font-size: 0.9rem;
    }
    
    .team-name small {
        font-size: 0.75rem;
    }
    
    .champion-section {
        padding: 1rem;
    }
    
    .champion-cup {
        padding: 1.5rem;
    }
    
    .round-title {
        font-size: 1.1rem;
        padding: 0.5rem 1rem;
    }
}

@media (max-width: 576px) {
    .tournament-bracket {
        padding: 0.75rem;
        gap: 1rem;
    }
    
    .bracket-round {
        gap: 0.75rem;
    }
    
    .match {
        padding: 0.5rem;
    }
    
    .team {
        padding: 0.5rem;
    }
    
    .team-name {
        font-size: 0.85rem;
    }
    
    .score {
        padding: 0.25rem 0.5rem;
        min-width: 2rem;
        font-size: 0.8rem;
    }
}

/* ===== SCROLLBAR STYLING ===== */

.tournament-bracket::-webkit-scrollbar {
    height: 8px;
}

.tournament-bracket::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 4px;
}

.tournament-bracket::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 4px;
}

.tournament-bracket::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}

/* ===== ANIMATIONS ===== */

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.bracket-round {
    animation: fadeInUp 0.6s ease-out;
}

.round-1 { animation-delay: 0.1s; }
.round-2 { animation-delay: 0.2s; }
.round-3 { animation-delay: 0.3s; }

/* ===== HOVER EFFECTS ===== */

.match:hover .team:not(.user-team) {
    background: #f8f9fa;
}

.team:hover .team-name {
    color: #007bff;
}

.team.user-team:hover .team-name {
    color: white !important;
}

/* ===== FOCUS STATES FOR ACCESSIBILITY ===== */

.match:focus-within {
    outline: 2px solid #007bff;
    outline-offset: 2px;
}

.team:focus-within {
    outline: 2px solid #28a745;
    outline-offset: 1px;
}

/* ===== PRINT STYLES ===== */

@media print {
    .tournament-bracket {
        background: white;
        box-shadow: none;
        border: 1px solid #000;
    }
    
    .match {
        break-inside: avoid;
        box-shadow: none;
        border: 1px solid #000;
    }
    
    .champion-cup {
        background: white;
        border: 1px solid #000;
    }
}
</style>

<?php
require_once 'vista/usuario/layout/footer-usuario.php';
?>
