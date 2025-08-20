<?php
require_once 'vista/admin/layout/header-admin.php';

// Obtener inscripciones
require_once 'modelo/modeloinscripcion.php';
require_once 'modelo/modelotorneo.php';

$inscripcionModel = new Inscripcion();
$torneoModel = new Torneo();

// Filtros
$filtro_torneo = $_GET['torneo_id'] ?? '';
$filtro_estado = $_GET['estado'] ?? '';
$filtro_buscar = $_GET['buscar'] ?? '';

// Obtener torneos para el filtro
$torneos = $torneoModel->obtenerTodos();

// Obtener inscripciones con filtros
$inscripciones = $inscripcionModel->obtenerInscripcionesAdmin($filtro_torneo, $filtro_estado, $filtro_buscar);
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-clipboard-list"></i> Gestión de Inscripciones</h2>
                <div>
                    <a href="index.php?page=admin" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Volver al Panel
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0"><i class="fas fa-filter"></i> Filtros</h5>
                </div>
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <input type="hidden" name="page" value="admin-inscripciones">
                        
                        <div class="col-md-3">
                            <label for="filtro_torneo" class="form-label">Torneo</label>
                            <select class="form-select" id="filtro_torneo" name="torneo_id">
                                <option value="">Todos los torneos</option>
                                <?php foreach ($torneos as $torneo): ?>
                                    <option value="<?php echo $torneo['id']; ?>" 
                                            <?php echo $filtro_torneo == $torneo['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($torneo['nombre']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-3">
                            <label for="filtro_estado" class="form-label">Estado</label>
                            <select class="form-select" id="filtro_estado" name="estado">
                                <option value="">Todos los estados</option>
                                <option value="pendiente" <?php echo $filtro_estado == 'pendiente' ? 'selected' : ''; ?>>Pendiente</option>
                                <option value="confirmada" <?php echo $filtro_estado == 'confirmada' ? 'selected' : ''; ?>>Confirmada</option>
                                <option value="cancelada" <?php echo $filtro_estado == 'cancelada' ? 'selected' : ''; ?>>Cancelada</option>
                            </select>
                        </div>
                        
                        <div class="col-md-4">
                            <label for="filtro_buscar" class="form-label">Buscar Usuario</label>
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
                            <h4 class="mb-0"><?php echo count(array_filter($inscripciones, function($i) { return $i['estado'] == 'pendiente'; })); ?></h4>
                            <small>Pendientes</small>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-clock fa-2x"></i>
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
                            <h4 class="mb-0"><?php echo count(array_filter($inscripciones, function($i) { return $i['estado'] == 'confirmada'; })); ?></h4>
                            <small>Confirmadas</small>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-check-circle fa-2x"></i>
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
                            <h4 class="mb-0"><?php echo count(array_filter($inscripciones, function($i) { return $i['estado'] == 'cancelada'; })); ?></h4>
                            <small>Canceladas</small>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-times-circle fa-2x"></i>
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
                            <h4 class="mb-0"><?php echo count($inscripciones); ?></h4>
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

    <!-- Tabla de Inscripciones -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-list"></i> Lista de Inscripciones
                        <span class="badge bg-secondary ms-2"><?php echo count($inscripciones); ?></span>
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (empty($inscripciones)): ?>
                        <div class="text-center py-4">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No se encontraron inscripciones</h5>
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
                                        <th>Torneo</th>
                                        <th>Fecha Inscripción</th>
                                        <th>Estado</th>
                                        <th>Observaciones</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($inscripciones as $inscripcion): ?>
                                        <tr>
                                            <td><?php echo $inscripcion['id']; ?></td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <?php if (!empty($inscripcion['foto_perfil'])): ?>
                                                        <img src="<?php echo htmlspecialchars($inscripcion['foto_perfil']); ?>" 
                                                             class="rounded-circle me-2" width="32" height="32" alt="Foto">
                                                    <?php else: ?>
                                                        <div class="bg-secondary rounded-circle me-2 d-flex align-items-center justify-content-center" 
                                                             style="width: 32px; height: 32px;">
                                                            <i class="fas fa-user text-white"></i>
                                                        </div>
                                                    <?php endif; ?>
                                                    <strong><?php echo htmlspecialchars($inscripcion['usuario']); ?></strong>
                                                </div>
                                            </td>
                                            <td><?php echo htmlspecialchars($inscripcion['email']); ?></td>
                                            <td>
                                                <span class="badge bg-primary">
                                                    <?php echo htmlspecialchars($inscripcion['nombre_torneo']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo date('d/m/Y H:i', strtotime($inscripcion['fecha_inscripcion'])); ?></td>
                                            <td>
                                                <?php
                                                $estado_class = [
                                                    'pendiente' => 'bg-warning',
                                                    'confirmada' => 'bg-success',
                                                    'cancelada' => 'bg-danger'
                                                ];
                                                $estado_text = [
                                                    'pendiente' => 'Pendiente',
                                                    'confirmada' => 'Confirmada',
                                                    'cancelada' => 'Cancelada'
                                                ];
                                                ?>
                                                <span class="badge <?php echo $estado_class[$inscripcion['estado']] ?? 'bg-secondary'; ?>">
                                                    <?php echo $estado_text[$inscripcion['estado']] ?? ucfirst($inscripcion['estado']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if (!empty($inscripcion['observaciones'])): ?>
                                                    <span class="text-muted" title="<?php echo htmlspecialchars($inscripcion['observaciones']); ?>">
                                                        <?php echo strlen($inscripcion['observaciones']) > 30 ? 
                                                              substr($inscripcion['observaciones'], 0, 30) . '...' : 
                                                              htmlspecialchars($inscripcion['observaciones']); ?>
                                                    </span>
                                                <?php else: ?>
                                                    <span class="text-muted">Sin observaciones</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <?php if ($inscripcion['estado'] == 'pendiente'): ?>
                                                        <button type="button" class="btn btn-sm btn-success" 
                                                                onclick="cambiarEstado(<?php echo $inscripcion['id']; ?>, 'confirmada')"
                                                                title="Confirmar inscripción">
                                                            <i class="fas fa-check"></i>
                                                        </button>
                                                        <button type="button" class="btn btn-sm btn-danger" 
                                                                onclick="cambiarEstado(<?php echo $inscripcion['id']; ?>, 'cancelada')"
                                                                title="Cancelar inscripción">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                    <?php elseif ($inscripcion['estado'] == 'confirmada'): ?>
                                                        <button type="button" class="btn btn-sm btn-warning" 
                                                                onclick="cambiarEstado(<?php echo $inscripcion['id']; ?>, 'pendiente')"
                                                                title="Marcar como pendiente">
                                                            <i class="fas fa-clock"></i>
                                                        </button>
                                                    <?php elseif ($inscripcion['estado'] == 'cancelada'): ?>
                                                        <button type="button" class="btn btn-sm btn-success" 
                                                                onclick="cambiarEstado(<?php echo $inscripcion['id']; ?>, 'pendiente')"
                                                                title="Reactivar inscripción">
                                                            <i class="fas fa-undo"></i>
                                                        </button>
                                                    <?php endif; ?>
                                                    
                                                    <button type="button" class="btn btn-sm btn-info" 
                                                            onclick="verDetalles(<?php echo $inscripcion['id']; ?>)"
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

<!-- Modal para ver detalles -->
<div class="modal fade" id="modalDetalles" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detalles de la Inscripción</h5>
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
function cambiarEstado(inscripcionId, nuevoEstado) {
    if (confirm(`¿Estás seguro de cambiar el estado a "${nuevoEstado}"?`)) {
        fetch('controlador/admin_inscripcion_controller.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `accion=cambiar_estado&inscripcion_id=${inscripcionId}&nuevo_estado=${nuevoEstado}`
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

function verDetalles(inscripcionId) {
    fetch('controlador/admin_inscripcion_controller.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `accion=obtener_detalles&inscripcion_id=${inscripcionId}`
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
</script>

<?php require_once 'vista/admin/layout/footer-admin.php'; ?>
