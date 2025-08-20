<?php require_once 'vista/admin/layout/header-admin.php'; ?>

<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-12">
            <!-- Encabezado -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1><i class="fas fa-eye"></i> Ver Torneo: <?php echo htmlspecialchars($torneo['nombre']); ?></h1>
                <div>
                    <a href="index.php?page=admin-torneos-editar&id=<?php echo $torneo['id']; ?>" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Editar
                    </a>
                    <a href="index.php?page=admin-torneos" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Volver
                    </a>
                </div>
            </div>

            <!-- Información del Torneo -->
            <div class="row">
                <div class="col-md-8">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5><i class="fas fa-info-circle"></i> Información del Torneo</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6>Detalles Básicos</h6>
                                    <table class="table table-borderless">
                                        <tr>
                                            <td><strong>ID:</strong></td>
                                            <td><?php echo $torneo['id']; ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Nombre:</strong></td>
                                            <td><?php echo htmlspecialchars($torneo['nombre']); ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Descripción:</strong></td>
                                            <td><?php echo htmlspecialchars($torneo['descripcion'] ?? 'Sin descripción'); ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Estado:</strong></td>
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
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <h6>Fechas y Horarios</h6>
                                    <table class="table table-borderless">
                                        <tr>
                                            <td><strong>Fecha Inicio:</strong></td>
                                            <td><?php echo date('d/m/Y', strtotime($torneo['fecha_inicio'])); ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Fecha Fin:</strong></td>
                                            <td><?php echo date('d/m/Y', strtotime($torneo['fecha_fin'])); ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Hora Inicio:</strong></td>
                                            <td><?php echo $torneo['hora_inicio']; ?></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            
                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <h6>Ubicación</h6>
                                    <table class="table table-borderless">
                                        <tr>
                                            <td><strong>Complejo:</strong></td>
                                            <td><?php echo htmlspecialchars($torneo['complejo'] ?? 'No especificado'); ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Canchas:</strong></td>
                                            <td><?php echo htmlspecialchars($torneo['canchas'] ?? 'No especificadas'); ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Dirección:</strong></td>
                                            <td><?php echo htmlspecialchars($torneo['direccion'] ?? 'No especificada'); ?></td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <h6>Configuración</h6>
                                    <table class="table table-borderless">
                                        <tr>
                                            <td><strong>Categoría:</strong></td>
                                            <td>
                                                <?php
                                                $categorias = [
                                                    'Masculino' => '<span class="badge bg-info">Masculino</span>',
                                                    'Femenino' => '<span class="badge bg-pink">Femenino</span>',
                                                    'Mixto' => '<span class="badge bg-success">Mixto</span>'
                                                ];
                                                echo $categorias[$torneo['categoria']] ?? $torneo['categoria'];
                                                ?>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Nivel:</strong></td>
                                            <td><?php echo ucfirst($torneo['nivel'] ?? 'No especificado'); ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Cantidad Parejas:</strong></td>
                                            <td><?php echo $torneo['cantidad_parejas'] ?? 0; ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Parejas Inscritas:</strong></td>
                                            <td><?php echo $torneo['parejas_inscritas'] ?? 0; ?></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            
                            <div class="row mt-3">
                                <div class="col-12">
                                    <h6>Información Adicional</h6>
                                    <table class="table table-borderless">
                                        <tr>
                                            <td><strong>Premio:</strong></td>
                                            <td><?php echo htmlspecialchars($torneo['premio'] ?? 'No especificado'); ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Precio Inscripción:</strong></td>
                                            <td>$<?php echo number_format($torneo['precio_inscripcion'] ?? 0, 2); ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Creado por:</strong></td>
                                            <td><?php echo htmlspecialchars($torneo['creado_por_nombre'] ?? 'Usuario'); ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Fecha Creación:</strong></td>
                                            <td><?php echo date('d/m/Y H:i', strtotime($torneo['fecha_creacion'])); ?></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <!-- Estadísticas Rápidas -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5><i class="fas fa-chart-pie"></i> Estadísticas</h5>
                        </div>
                        <div class="card-body">
                            <div class="text-center mb-3">
                                <h3 class="text-primary"><?php echo $torneo['cantidad_parejas'] ?? 0; ?></h3>
                                <p class="text-muted">Total Parejas</p>
                            </div>
                            <div class="text-center mb-3">
                                <h3 class="text-success"><?php echo $torneo['parejas_inscritas'] ?? 0; ?></h3>
                                <p class="text-muted">Parejas Inscritas</p>
                            </div>
                            <div class="text-center mb-3">
                                <?php 
                                $maximo = $torneo['cantidad_parejas'] ?? 0;
                                $inscritos = $torneo['parejas_inscritas'] ?? 0;
                                $porcentaje = $maximo > 0 ? round(($inscritos / $maximo) * 100) : 0;
                                ?>
                                <h3 class="text-info"><?php echo $porcentaje; ?>%</h3>
                                <p class="text-muted">Ocupación</p>
                            </div>
                            <div class="progress mb-3">
                                <div class="progress-bar" role="progressbar" style="width: <?php echo $porcentaje; ?>%">
                                    <?php echo $inscritos . '/' . $maximo; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Acciones Rápidas -->
                    <div class="card">
                        <div class="card-header">
                            <h5><i class="fas fa-tools"></i> Acciones</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="index.php?page=admin-torneos-exportar&id=<?php echo $torneo['id']; ?>" class="btn btn-outline-primary">
                                    <i class="fas fa-download"></i> Exportar Inscripciones
                                </a>
                                <button type="button" class="btn btn-outline-danger" onclick="confirmarEliminar(<?php echo $torneo['id']; ?>, '<?php echo htmlspecialchars($torneo['nombre']); ?>')">
                                    <i class="fas fa-trash"></i> Eliminar Torneo
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Lista de Inscripciones -->
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-users"></i> Inscripciones (<?php echo count($inscripciones); ?>)</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($inscripciones)): ?>
                        <div class="text-center py-4">
                            <i class="fas fa-users fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No hay inscripciones registradas para este torneo</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Usuario</th>
                                        <th>Email</th>
                                        <th>Fecha Inscripción</th>
                                        <th>Estado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($inscripciones as $inscripcion): ?>
                                        <tr>
                                            <td><?php echo $inscripcion['id']; ?></td>
                                            <td>
                                                <strong><?php echo htmlspecialchars($inscripcion['username'] ?? 'Usuario'); ?></strong>
                                            </td>
                                            <td><?php echo htmlspecialchars($inscripcion['usuario_email'] ?? 'N/A'); ?></td>
                                            <td>
                                                <?php 
                                                if (isset($inscripcion['fecha_inscripcion'])) {
                                                    echo date('d/m/Y H:i', strtotime($inscripcion['fecha_inscripcion']));
                                                } else {
                                                    echo 'N/A';
                                                }
                                                ?>
                                            </td>
                                            <td>
                                                <span class="badge bg-success">Activa</span>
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
                    Si hay inscripciones activas, el torneo se marcará como finalizado en lugar de eliminarse.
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
