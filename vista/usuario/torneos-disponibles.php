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

// Obtener torneos reales de la base de datos
require_once 'modelo/modelotorneo.php';
$torneoModel = new Torneo();

// Obtener filtros de la URL
$filtro_categoria = $_GET['categoria'] ?? '';
$filtro_fecha = $_GET['fecha'] ?? '';
$filtro_premio = $_GET['premio'] ?? '';

// Construir filtros para la consulta
$filtros = [];
if (!empty($filtro_categoria)) {
    $filtros['categoria'] = $filtro_categoria;
}
if (!empty($filtro_fecha)) {
    switch ($filtro_fecha) {
        case 'proximos':
            $filtros['fecha_desde'] = date('Y-m-d');
            break;
        case 'mes':
            $filtros['fecha_desde'] = date('Y-m-01');
            break;
        case 'trimestre':
            $filtros['fecha_desde'] = date('Y-m-01', strtotime('-3 months'));
            break;
    }
}

// Obtener torneos disponibles (excluyendo los que el usuario ya está inscrito)
$torneos = $torneoModel->obtenerTorneosDisponibles($_SESSION['id'], $filtros);

// Filtrar por premio mínimo si se especifica
if (!empty($filtro_premio)) {
    $torneos = array_filter($torneos, function($torneo) use ($filtro_premio) {
        $premio_numerico = preg_replace('/[^0-9]/', '', $torneo['premio']);
        return intval($premio_numerico) >= intval($filtro_premio);
    });
}
?>

<!-- Torneos Disponibles -->
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Torneos Disponibles</h1>
            <a href="<?php echo urlsite; ?>?page=usuario-dashboard" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Volver al Dashboard
            </a>
        </div>
    </div>
</div>

<!-- Filtros -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">
                    <i class="fas fa-filter"></i> Filtros de Búsqueda
                </h5>
            </div>
            <div class="card-body">
                <form class="row g-3" method="GET">
                    <input type="hidden" name="page" value="torneos-disponibles">
                    <div class="col-md-3">
                        <label for="filtro_categoria" class="form-label fw-bold">Categoría</label>
                        <select class="form-select" id="filtro_categoria" name="categoria">
                            <option value="">Todas las categorías</option>
                            <option value="Masculino" <?php echo $filtro_categoria == 'Masculino' ? 'selected' : ''; ?>>Masculino</option>
                            <option value="Femenino" <?php echo $filtro_categoria == 'Femenino' ? 'selected' : ''; ?>>Femenino</option>
                            <option value="Mixto" <?php echo $filtro_categoria == 'Mixto' ? 'selected' : ''; ?>>Mixto</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="filtro_fecha" class="form-label fw-bold">Fecha</label>
                        <select class="form-select" id="filtro_fecha" name="fecha">
                            <option value="">Todas las fechas</option>
                            <option value="proximos" <?php echo $filtro_fecha == 'proximos' ? 'selected' : ''; ?>>Próximos 30 días</option>
                            <option value="mes" <?php echo $filtro_fecha == 'mes' ? 'selected' : ''; ?>>Este mes</option>
                            <option value="trimestre" <?php echo $filtro_fecha == 'trimestre' ? 'selected' : ''; ?>>Este trimestre</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="filtro_premio" class="form-label fw-bold">Premio Mínimo</label>
                        <select class="form-select" id="filtro_premio" name="premio">
                            <option value="">Cualquier premio</option>
                            <option value="1000" <?php echo $filtro_premio == '1000' ? 'selected' : ''; ?>>$1,000+</option>
                            <option value="5000" <?php echo $filtro_premio == '5000' ? 'selected' : ''; ?>>$5,000+</option>
                            <option value="10000" <?php echo $filtro_premio == '10000' ? 'selected' : ''; ?>>$10,000+</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">&nbsp;</label>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search"></i> Filtrar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Lista de Torneos -->
<?php if (!empty($torneos)): ?>
<div class="row">
    <div class="col-md-12">
        <div class="row">
            <?php foreach ($torneos as $torneo): ?>
            <div class="col-md-6 mb-4">
                <div class="card h-100 border-primary shadow">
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
                                <p><strong>Premio:</strong> <span class="text-success fw-bold"><?php echo htmlspecialchars($torneo['premio']); ?></span></p>
                                <p><strong>Lugar:</strong> <?php echo htmlspecialchars($torneo['complejo']); ?></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Inscritos:</strong> <span class="badge bg-info fs-6"><?php echo $torneo['parejas_inscritas']; ?>/<?php echo $torneo['cantidad_parejas']; ?></span></p>
                                <p><strong>Nivel:</strong> <?php echo htmlspecialchars($torneo['nivel'] ?: 'Todos los niveles'); ?></p>
                                <p><strong>Formato:</strong> <?php echo htmlspecialchars($torneo['formato'] ?? 'Eliminación directa'); ?></p>
                                <p><strong>Inscripción:</strong> <span class="text-success fw-bold">$<?php echo number_format($torneo['precio_inscripcion'], 2); ?></span></p>
                            </div>
                        </div>
                        <div class="mt-3">
                            <?php if ($torneo['estado'] == 'pendiente'): ?>
                                <span class="badge bg-success fs-6">Inscripciones Abiertas</span>
                                <?php if (($torneo['cantidad_parejas'] - $torneo['parejas_inscritas']) <= 4): ?>
                                    <span class="badge bg-warning fs-6">Pocas Plazas</span>
                                <?php else: ?>
                                    <span class="badge bg-info fs-6">Plazas Disponibles</span>
                                <?php endif; ?>
                            <?php elseif ($torneo['estado'] == 'en_curso'): ?>
                                <span class="badge bg-warning fs-6">En Curso</span>
                            <?php else: ?>
                                <span class="badge bg-secondary fs-6">Finalizado</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="card-footer bg-light">
                        <div class="d-flex justify-content-between">
                            <?php if ($torneo['estado'] == 'pendiente'): ?>
                                <a href="<?php echo urlsite; ?>?page=inscribir-torneo&id=<?php echo $torneo['id']; ?>" class="btn btn-primary">
                                    <i class="fas fa-sign-in-alt"></i> Inscribirse
                                </a>
                            <?php else: ?>
                                <button class="btn btn-secondary" disabled>
                                    <i class="fas fa-clock"></i> <?php echo ucfirst($torneo['estado']); ?>
                                </button>
                            <?php endif; ?>
                            <div>
                                <a href="<?php echo urlsite; ?>?page=ver-torneo&id=<?php echo $torneo['id']; ?>" class="btn btn-outline-info btn-sm me-2">
                                    <i class="fas fa-eye"></i> Ver Detalles
                                </a>
                                <?php if ($torneo['estado'] == 'en_curso' || $torneo['estado'] == 'finalizado'): ?>
                                <a href="<?php echo urlsite; ?>?page=ver-llaves&id=<?php echo $torneo['id']; ?>" class="btn btn-outline-success btn-sm">
                                    <i class="fas fa-sitemap"></i> Ver Llaves
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php else: ?>
<div class="row">
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-body text-center py-5">
                <i class="fas fa-trophy fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No hay torneos disponibles</h5>
                <p class="text-muted">No se encontraron torneos con los filtros seleccionados.</p>
                <a href="<?php echo urlsite; ?>?page=torneos-disponibles" class="btn btn-primary">
                    <i class="fas fa-refresh"></i> Limpiar Filtros
                </a>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Información Adicional -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">
                    <i class="fas fa-info-circle"></i> Información Importante
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="text-center">
                            <i class="fas fa-users fa-2x text-primary mb-2"></i>
                            <h6 class="fw-bold">Formato de Equipos</h6>
                            <p class="small text-muted">Los torneos son de dobles (2 jugadores por equipo). Necesitas un compañero para participar.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center">
                            <i class="fas fa-calendar-check fa-2x text-success mb-2"></i>
                            <h6 class="fw-bold">Fechas de Inscripción</h6>
                            <p class="small text-muted">Las inscripciones se cierran cuando se complete el cupo o el torneo comience.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center">
                            <i class="fas fa-trophy fa-2x text-warning mb-2"></i>
                            <h6 class="fw-bold">Premios Garantizados</h6>
                            <p class="small text-muted">Todos los torneos garantizan premios para los primeros lugares.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require_once 'vista/usuario/layout/footer-usuario.php';
?> 