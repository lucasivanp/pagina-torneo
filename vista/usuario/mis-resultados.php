<?php
// Verificar sesión ANTES de incluir cualquier header
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar que el usuario esté logueado
if (!isset($_SESSION['usuario'])) {
    header('Location: index.php?page=login');
    exit();
}

// Ahora incluir el header
require_once 'vista/usuario/layout/header-usuario.php';

// Obtener resultados reales del usuario
$usuario_id = $_SESSION['id'] ?? null;
if (!$usuario_id) {
    header('Location: index.php?page=login');
    exit();
}

require_once 'modelo/modelousuario.php';
require_once 'modelo/modeloinscripcion.php';

$usuarioModel = new Usuario();
$inscripcionModel = new Inscripcion();

// Obtener estadísticas del usuario
$estadisticas = $usuarioModel->obtenerEstadisticasUsuario($usuario_id);
$inscripciones = $inscripcionModel->obtenerInscripcionesUsuario($usuario_id);

// Calcular estadísticas generales
$total_torneos = count($inscripciones);
$torneos_ganados = 0;
$torneos_finalista = 0;
$torneos_semifinalista = 0;
$total_premios = 0;
$partidos_ganados = 0;
$partidos_perdidos = 0;

// Procesar inscripciones para obtener resultados
foreach ($inscripciones as $inscripcion) {
    if ($inscripcion['torneo_estado'] == 'finalizado') {
        // Aquí se calcularían los resultados basados en la tabla de partidos
        // Por ahora usamos datos de ejemplo de la base de datos
        if (isset($inscripcion['resultado_final'])) {
            switch ($inscripcion['resultado_final']) {
                case '1':
                    $torneos_ganados++;
                    $total_premios += $inscripcion['premio_ganado'] ?? 0;
                    break;
                case '2':
                    $torneos_finalista++;
                    $total_premios += $inscripcion['premio_ganado'] ?? 0;
                    break;
                case '3':
                    $torneos_semifinalista++;
                    $total_premios += $inscripcion['premio_ganado'] ?? 0;
                    break;
            }
        }
    }
}

// Calcular porcentajes
$porcentaje_victorias = $total_torneos > 0 ? round(($torneos_ganados / $total_torneos) * 100) : 0;
$porcentaje_finalista = $total_torneos > 0 ? round(($torneos_finalista / $total_torneos) * 100) : 0;
$porcentaje_semifinalista = $total_torneos > 0 ? round(($torneos_semifinalista / $total_torneos) * 100) : 0;

// Obtener filtros
$filtro_torneo = $_GET['torneo'] ?? '';
$filtro_resultado = $_GET['resultado'] ?? '';
$filtro_fecha = $_GET['fecha'] ?? '';

// Aplicar filtros a las inscripciones
if (!empty($filtro_torneo)) {
    $inscripciones = array_filter($inscripciones, function($inscripcion) use ($filtro_torneo) {
        return stripos($inscripcion['torneo_nombre'], $filtro_torneo) !== false;
    });
}

if (!empty($filtro_resultado)) {
    $inscripciones = array_filter($inscripciones, function($inscripcion) use ($filtro_resultado) {
        return $inscripcion['resultado_final'] == $filtro_resultado;
    });
}

if (!empty($filtro_fecha)) {
    switch ($filtro_fecha) {
        case 'ultimo_mes':
            $fecha_limite = date('Y-m-d', strtotime('-1 month'));
            break;
        case 'ultimo_trimestre':
            $fecha_limite = date('Y-m-d', strtotime('-3 months'));
            break;
        case 'ultimo_ano':
            $fecha_limite = date('Y-m-d', strtotime('-1 year'));
            break;
        default:
            $fecha_limite = null;
    }
    
    if ($fecha_limite) {
        $inscripciones = array_filter($inscripciones, function($inscripcion) use ($fecha_limite) {
            return $inscripcion['fecha_inicio'] >= $fecha_limite;
        });
    }
}
?>

<!-- Mis Resultados -->
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Mis Resultados</h1>
            <a href="<?php echo urlsite; ?>?page=usuario-dashboard" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Volver al Dashboard
            </a>
        </div>
    </div>
</div>

<!-- Estadísticas Generales -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Torneos
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_torneos; ?></div>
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
                            Victorias
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $torneos_ganados; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-medal fa-2x text-gray-300"></i>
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
                            Finalista
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $torneos_finalista; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-award fa-2x text-gray-300"></i>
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
                        <div class="h5 mb-0 font-weight-bold text-gray-800">$<?php echo number_format($total_premios, 0); ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Gráficos de Rendimiento -->
<div class="row mb-4">
    <div class="col-md-6 mb-4">
        <div class="card shadow">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">
                    <i class="fas fa-chart-pie"></i> Distribución de Resultados
                </h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-4">
                        <div class="mb-3">
                            <div class="h4 text-success"><?php echo $porcentaje_victorias; ?>%</div>
                            <small class="text-muted">Victorias</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="mb-3">
                            <div class="h4 text-info"><?php echo $porcentaje_finalista; ?>%</div>
                            <small class="text-muted">Finalista</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="mb-3">
                            <div class="h4 text-warning"><?php echo $porcentaje_semifinalista; ?>%</div>
                            <small class="text-muted">Semifinalista</small>
                        </div>
                    </div>
                </div>
                <div class="progress mb-3" style="height: 25px;">
                    <div class="progress-bar bg-success" style="width: <?php echo $porcentaje_victorias; ?>%"></div>
                    <div class="progress-bar bg-info" style="width: <?php echo $porcentaje_finalista; ?>%"></div>
                    <div class="progress-bar bg-warning" style="width: <?php echo $porcentaje_semifinalista; ?>%"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card shadow">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">
                    <i class="fas fa-chart-line"></i> Rendimiento por Categoría
                </h5>
            </div>
            <div class="card-body">
                <?php
                $categorias = [];
                foreach ($inscripciones as $inscripcion) {
                    $categoria = $inscripcion['categoria'] ?? 'Sin categoría';
                    if (!isset($categorias[$categoria])) {
                        $categorias[$categoria] = ['total' => 0, 'ganados' => 0];
                    }
                    $categorias[$categoria]['total']++;
                    if (isset($inscripcion['resultado_final']) && $inscripcion['resultado_final'] == '1') {
                        $categorias[$categoria]['ganados']++;
                    }
                }
                ?>
                <?php foreach ($categorias as $categoria => $stats): ?>
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="fw-bold"><?php echo htmlspecialchars($categoria); ?></span>
                        <span class="text-muted"><?php echo $stats['ganados']; ?>/<?php echo $stats['total']; ?></span>
                    </div>
                    <div class="progress" style="height: 20px;">
                        <div class="progress-bar bg-success" style="width: <?php echo $stats['total'] > 0 ? ($stats['ganados'] / $stats['total']) * 100 : 0; ?>%"></div>
                    </div>
                </div>
                <?php endforeach; ?>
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
                <form class="row g-3" method="GET">
                    <input type="hidden" name="page" value="mis-resultados">
                    <div class="col-md-3">
                        <label for="filtro_torneo" class="form-label fw-bold">Buscar Torneo</label>
                        <input type="text" class="form-control" id="filtro_torneo" name="torneo" 
                               placeholder="Nombre del torneo" value="<?php echo htmlspecialchars($filtro_torneo); ?>">
                    </div>
                    <div class="col-md-3">
                        <label for="filtro_resultado" class="form-label fw-bold">Resultado</label>
                        <select class="form-select" id="filtro_resultado" name="resultado">
                            <option value="">Todos los resultados</option>
                            <option value="1" <?php echo $filtro_resultado == '1' ? 'selected' : ''; ?>>🥇 Ganador</option>
                            <option value="2" <?php echo $filtro_resultado == '2' ? 'selected' : ''; ?>>🥈 Finalista</option>
                            <option value="3" <?php echo $filtro_resultado == '3' ? 'selected' : ''; ?>>🥉 Semifinalista</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="filtro_fecha" class="form-label fw-bold">Período</label>
                        <select class="form-select" id="filtro_fecha" name="fecha">
                            <option value="">Todos los períodos</option>
                            <option value="ultimo_mes" <?php echo $filtro_fecha == 'ultimo_mes' ? 'selected' : ''; ?>>Último mes</option>
                            <option value="ultimo_trimestre" <?php echo $filtro_fecha == 'ultimo_trimestre' ? 'selected' : ''; ?>>Último trimestre</option>
                            <option value="ultimo_ano" <?php echo $filtro_fecha == 'ultimo_ano' ? 'selected' : ''; ?>>Último año</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i> Filtrar
                            </button>
                            <a href="<?php echo urlsite; ?>?page=mis-resultados" class="btn btn-outline-secondary">
                                <i class="fas fa-refresh"></i> Limpiar
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Historial de Torneos -->
<?php if (!empty($inscripciones)): ?>
<div class="row">
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">
                    <i class="fas fa-history"></i> Historial de Torneos
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th class="fw-bold">Torneo</th>
                                <th class="fw-bold">Fecha</th>
                                <th class="fw-bold">Categoría</th>
                                <th class="fw-bold">Resultado</th>
                                <th class="fw-bold">Premio</th>
                                <th class="fw-bold">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($inscripciones as $inscripcion): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($inscripcion['torneo_nombre']); ?></strong>
                                    <br>
                                    <small class="text-muted"><?php echo htmlspecialchars($inscripcion['complejo'] ?? 'N/A'); ?></small>
                                </td>
                                <td>
                                    <?php echo date('d/m/Y', strtotime($inscripcion['fecha_inicio'])); ?>
                                    <br>
                                    <small class="text-muted"><?php echo date('H:i', strtotime($inscripcion['hora_inicio'] ?? '00:00:00')); ?></small>
                                </td>
                                <td>
                                    <span class="badge bg-primary fs-6"><?php echo htmlspecialchars($inscripcion['categoria']); ?></span>
                                    <br>
                                    <small class="text-muted"><?php echo htmlspecialchars($inscripcion['nivel'] ?? 'Todos los niveles'); ?></small>
                                </td>
                                <td>
                                    <?php if (isset($inscripcion['resultado_final'])): ?>
                                        <?php
                                        $resultado = $inscripcion['resultado_final'];
                                        $badge_class = '';
                                        $texto = '';
                                        switch ($resultado) {
                                            case '1':
                                                $badge_class = 'bg-success';
                                                $texto = '🥇 Ganador';
                                                break;
                                            case '2':
                                                $badge_class = 'bg-info';
                                                $texto = '🥈 Finalista';
                                                break;
                                            case '3':
                                                $badge_class = 'bg-warning';
                                                $texto = '🥉 Semifinalista';
                                                break;
                                            default:
                                                $badge_class = 'bg-secondary';
                                                $texto = 'Participante';
                                        }
                                        ?>
                                        <span class="badge <?php echo $badge_class; ?> fs-6"><?php echo $texto; ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary fs-6">En curso</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (isset($inscripcion['premio_ganado']) && $inscripcion['premio_ganado'] > 0): ?>
                                        <span class="text-success fw-bold">$<?php echo number_format($inscripcion['premio_ganado'], 0); ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="<?php echo urlsite; ?>?page=ver-torneo&id=<?php echo $inscripcion['torneo_id']; ?>" 
                                           class="btn btn-outline-info btn-sm">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <?php if (isset($inscripcion['resultado_final']) && $inscripcion['resultado_final'] <= 3): ?>
                                        <a href="<?php echo urlsite; ?>?page=descargar-certificado&id=<?php echo $inscripcion['id']; ?>" 
                                           class="btn btn-outline-success btn-sm">
                                            <i class="fas fa-download"></i>
                                        </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php else: ?>
<div class="row">
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-body text-center py-5">
                <i class="fas fa-trophy fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No hay resultados disponibles</h5>
                <p class="text-muted">
                    <?php if (!empty($filtro_torneo) || !empty($filtro_resultado) || !empty($filtro_fecha)): ?>
                        No se encontraron resultados con los filtros seleccionados.
                    <?php else: ?>
                        Aún no tienes resultados de torneos. ¡Participa en torneos para ver tus logros!
                    <?php endif; ?>
                </p>
                <a href="<?php echo urlsite; ?>?page=torneos-disponibles" class="btn btn-primary">
                    <i class="fas fa-trophy"></i> Ver Torneos Disponibles
                </a>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Logros y Medallas -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">
                    <i class="fas fa-medal"></i> Logros y Medallas
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <?php if ($torneos_ganados > 0): ?>
                    <div class="col-md-4 mb-3">
                        <div class="card border-warning text-center">
                            <div class="card-body">
                                <i class="fas fa-medal fa-3x text-warning mb-2"></i>
                                <h6 class="fw-bold">Campeón</h6>
                                <p class="text-muted">Has ganado <?php echo $torneos_ganados; ?> torneo(s)</p>
                                <span class="badge bg-warning fs-6">🥇 Oro</span>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($torneos_finalista > 0): ?>
                    <div class="col-md-4 mb-3">
                        <div class="card border-secondary text-center">
                            <div class="card-body">
                                <i class="fas fa-medal fa-3x text-secondary mb-2"></i>
                                <h6 class="fw-bold">Finalista</h6>
                                <p class="text-muted">Has sido finalista en <?php echo $torneos_finalista; ?> torneo(s)</p>
                                <span class="badge bg-secondary fs-6">🥈 Plata</span>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($torneos_semifinalista > 0): ?>
                    <div class="col-md-4 mb-3">
                        <div class="card border-warning text-center">
                            <div class="card-body">
                                <i class="fas fa-medal fa-3x text-warning mb-2"></i>
                                <h6 class="fw-bold">Semifinalista</h6>
                                <p class="text-muted">Has llegado a semifinales en <?php echo $torneos_semifinalista; ?> torneo(s)</p>
                                <span class="badge bg-warning fs-6">🥉 Bronce</span>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($total_torneos >= 5): ?>
                    <div class="col-md-4 mb-3">
                        <div class="card border-info text-center">
                            <div class="card-body">
                                <i class="fas fa-star fa-3x text-info mb-2"></i>
                                <h6 class="fw-bold">Participante Activo</h6>
                                <p class="text-muted">Has participado en <?php echo $total_torneos; ?> torneos</p>
                                <span class="badge bg-info fs-6">⭐ Estrella</span>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($total_premios >= 10000): ?>
                    <div class="col-md-4 mb-3">
                        <div class="card border-success text-center">
                            <div class="card-body">
                                <i class="fas fa-dollar-sign fa-3x text-success mb-2"></i>
                                <h6 class="fw-bold">Ganador de Premios</h6>
                                <p class="text-muted">Has ganado $<?php echo number_format($total_premios, 0); ?> en premios</p>
                                <span class="badge bg-success fs-6">💰 Rico</span>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (empty($torneos_ganados) && empty($torneos_finalista) && empty($torneos_semifinalista)): ?>
                    <div class="col-md-12">
                        <div class="text-center py-4">
                            <i class="fas fa-trophy fa-3x text-muted mb-3"></i>
                            <h6 class="text-muted">Aún no tienes logros</h6>
                            <p class="text-muted">Participa en torneos para desbloquear logros y medallas</p>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Estilos adicionales para los resultados */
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

.progress {
    border-radius: 10px;
}

.table th {
    font-weight: 600;
    color: #495057;
}

.btn-group .btn {
    margin-right: 2px;
}
</style>

<?php
require_once 'vista/usuario/layout/footer-usuario.php';
?> 