<?php require_once 'vista/admin/layout/header-admin.php'; ?>

<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-12">
            <!-- Título y botón crear -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1><i class="fas fa-trophy"></i> Gestión de Torneos</h1>
                <a href="index.php?page=admin-torneos-crear" class="btn btn-success">
                    <i class="fas fa-plus"></i> Crear Nuevo Torneo
                </a>
            </div>

            <!-- Mensajes de sesión -->
            <?php if (isset($_SESSION['mensaje'])): ?>
                <div class="alert alert-<?php echo $_SESSION['tipo_mensaje'] ?? 'info'; ?> alert-dismissible fade show" role="alert">
                    <?php 
                    echo $_SESSION['mensaje'];
                    unset($_SESSION['mensaje']);
                    unset($_SESSION['tipo_mensaje']);
                    ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Estadísticas rápidas -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card text-center border-primary">
                        <div class="card-body">
                            <h3 class="text-primary"><?php echo $estadisticas['total_torneos']; ?></h3>
                            <p class="text-muted">Total Torneos</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center border-success">
                        <div class="card-body">
                            <h3 class="text-success"><?php echo $estadisticas['torneos_pendientes'] ?? 0; ?></h3>
                            <p class="text-muted">Torneos Pendientes</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center border-info">
                        <div class="card-body">
                            <h3 class="text-info"><?php echo $estadisticas['torneos_en_curso'] ?? 0; ?></h3>
                            <p class="text-muted">En Curso</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center border-warning">
                        <div class="card-body">
                            <h3 class="text-warning"><?php echo $estadisticas['total_cupos_disponibles'] ?? 0; ?></h3>
                            <p class="text-muted">Cupos Disponibles</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filtros -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" action="index.php" class="row g-3">
                        <input type="hidden" name="page" value="admin-torneos">
                        
                        <div class="col-md-3">
                            <label for="estado" class="form-label">Estado</label>
                            <select name="estado" id="estado" class="form-select">
                                <option value="">Todos</option>
                                <option value="pendiente" <?php echo ($_GET['estado'] ?? '') == 'pendiente' ? 'selected' : ''; ?>>Pendiente</option>
                                <option value="en_curso" <?php echo ($_GET['estado'] ?? '') == 'en_curso' ? 'selected' : ''; ?>>En Curso</option>
                                <option value="finalizado" <?php echo ($_GET['estado'] ?? '') == 'finalizado' ? 'selected' : ''; ?>>Finalizado</option>
                            </select>
                        </div>
                        
                        <div class="col-md-3">
                            <label for="categoria" class="form-label">Categoría</label>
                            <select name="categoria" id="categoria" class="form-select">
                                <option value="">Todas</option>
                                <option value="Masculino" <?php echo ($_GET['categoria'] ?? '') == 'Masculino' ? 'selected' : ''; ?>>Masculino</option>
                                <option value="Femenino" <?php echo ($_GET['categoria'] ?? '') == 'Femenino' ? 'selected' : ''; ?>>Femenino</option>
                                <option value="Mixto" <?php echo ($_GET['categoria'] ?? '') == 'Mixto' ? 'selected' : ''; ?>>Mixto</option>
                            </select>
                        </div>
                        
                        <div class="col-md-3">
                            <label class="form-label">&nbsp;</label>
                            <button type="submit" class="btn btn-primary d-block w-100">
                                <i class="fas fa-search"></i> Filtrar
                            </button>
                        </div>
                        
                        <div class="col-md-3">
                            <label class="form-label">&nbsp;</label>
                            <a href="index.php?page=admin-torneos" class="btn btn-secondary d-block w-100">
                                <i class="fas fa-times"></i> Limpiar
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Tabla de torneos -->
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Fecha</th>
                                    <th>Complejo</th>
                                    <th>Categoría</th>
                                    <th>Parejas</th>
                                    <th>Inscripciones</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($torneos)): ?>
                                    <tr>
                                        <td colspan="9" class="text-center">No hay torneos registrados</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($torneos as $torneo): ?>
                                        <tr>
                                            <td><?php echo $torneo['id']; ?></td>
                                            <td>
                                                <strong><?php echo htmlspecialchars($torneo['nombre']); ?></strong>
                                                <br>
                                                <small class="text-muted">
                                                    <?php echo htmlspecialchars(substr($torneo['descripcion'] ?? '', 0, 50)); ?>...
                                                </small>
                                            </td>
                                            <td>
                                                <?php echo date('d/m/Y', strtotime($torneo['fecha_inicio'])); ?>
                                                <br>
                                                <small><?php echo $torneo['hora_inicio']; ?></small>
                                            </td>
                                            <td>
                                                <?php echo htmlspecialchars($torneo['complejo'] ?? ''); ?>
                                                <br>
                                                <small class="text-muted"><?php echo htmlspecialchars($torneo['canchas'] ?? ''); ?></small>
                                            </td>
                                            <td>
                                                <?php
                                                $categorias = [
                                                    'Masculino' => '<span class="badge bg-info">Masculino</span>',
                                                    'Femenino' => '<span class="badge bg-pink">Femenino</span>',
                                                    'Mixto' => '<span class="badge bg-success">Mixto</span>'
                                                ];
                                                echo $categorias[$torneo['categoria']] ?? $torneo['categoria'];
                                                ?>
                                                <br>
                                                <small><?php echo ucfirst($torneo['nivel']); ?></small>
                                            </td>
                                            <td>
                                                <?php 
                                                $cantidad_parejas = $torneo['cantidad_parejas'] ?? 0;
                                                echo $cantidad_parejas;
                                                ?>
                                            </td>
                                            <td>
                                                <?php 
                                                $inscritos = $torneo['parejas_inscritas'] ?? 0;
                                                $maximo = $torneo['cantidad_parejas'] ?? 0;
                                                $porcentaje = $maximo > 0 ? 
                                                    round(($inscritos / $maximo) * 100) : 0;
                                                
                                                $color = 'success';
                                                if ($porcentaje >= 75) $color = 'danger';
                                                elseif ($porcentaje >= 50) $color = 'warning';
                                                ?>
                                                <div class="progress" style="height: 20px;">
                                                    <div class="progress-bar bg-<?php echo $color; ?>" 
                                                         role="progressbar" 
                                                         style="width: <?php echo $porcentaje; ?>%">
                                                        <?php echo $inscritos . '/' . $maximo; ?>
                                                    </div>
                                                </div>
                                                <small><?php echo $porcentaje; ?>% ocupado</small>
                                            </td>
                                            <td>
                                                <?php
                                                $estados = [
                                                    'pendiente' => '<span class="badge bg-warning">Pendiente</span>',
                                                    'en_curso' => '<span class="badge bg-info">En Curso</span>',
                                                    'finalizado' => '<span class="badge bg-success">Finalizado</span>'
                                                ];
                                                echo $estados[$torneo['estado']] ?? $torneo['estado'];
                                                ?>
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="index.php?page=admin-torneos-ver&id=<?php echo $torneo['id']; ?>" 
                                                       class="btn btn-sm btn-info" title="Ver detalles">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="index.php?page=admin-torneos-editar&id=<?php echo $torneo['id']; ?>" 
                                                       class="btn btn-sm btn-warning" title="Editar">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <button type="button" 
                                                            class="btn btn-sm btn-danger" 
                                                            onclick="confirmarEliminar(<?php echo $torneo['id']; ?>, '<?php echo htmlspecialchars($torneo['nombre']); ?>')"
                                                            title="Eliminar">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de confirmación para eliminar -->
<div class="modal fade" id="modalEliminar" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmar Eliminación</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>¿Está seguro que desea eliminar el torneo <strong id="nombreTorneo"></strong>?</p>
                <p class="text-warning">
                    <i class="fas fa-exclamation-triangle"></i> 
                    Si hay inscripciones activas, el torneo se marcará como cancelado en lugar de eliminarse.
                </p>
            </div>
            <div class="modal-footer">
                <form method="POST" action="index.php?page=admin-torneos-eliminar">
                    <input type="hidden" name="id" id="torneoId">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger">Eliminar</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function confirmarEliminar(id, nombre) {
    document.getElementById('torneoId').value = id;
    document.getElementById('nombreTorneo').textContent = nombre;
    new bootstrap.Modal(document.getElementById('modalEliminar')).show();
}
</script>

<style>
.bg-pink {
    background-color: #e91e63 !important;
}
</style>

<?php require_once 'vista/admin/layout/footer-admin.php'; ?>
