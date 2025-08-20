<?php require_once 'vista/admin/layout/header-admin.php'; ?>

<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-12">
            <!-- Título y botón crear -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1><i class="fas fa-table-tennis"></i> Gestión de Canchas</h1>
                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalCrearCancha">
                    <i class="fas fa-plus"></i> Agregar Cancha
                </button>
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
                            <h3 class="text-primary">0</h3>
                            <p class="text-muted">Total Canchas</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center border-success">
                        <div class="card-body">
                            <h3 class="text-success">0</h3>
                            <p class="text-muted">Disponibles</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center border-info">
                        <div class="card-body">
                            <h3 class="text-info">0</h3>
                            <p class="text-muted">En Mantenimiento</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center border-warning">
                        <div class="card-body">
                            <h3 class="text-warning">0</h3>
                            <p class="text-muted">Ocupadas</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabla de canchas -->
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Complejo</th>
                                    <th>Tipo</th>
                                    <th>Superficie</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="7" class="text-center">No hay canchas registradas</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para crear cancha -->
<div class="modal fade" id="modalCrearCancha" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Agregar Nueva Cancha</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="index.php?page=admin-canchas-guardar">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre de la Cancha *</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" required 
                               placeholder="Ej: Cancha 1, Cancha Central">
                    </div>
                    
                    <div class="mb-3">
                        <label for="complejo" class="form-label">Complejo *</label>
                        <input type="text" class="form-control" id="complejo" name="complejo" required 
                               placeholder="Ej: Club Deportivo Central">
                    </div>
                    
                    <div class="mb-3">
                        <label for="tipo" class="form-label">Tipo de Cancha *</label>
                        <select class="form-select" id="tipo" name="tipo" required>
                            <option value="">Seleccione...</option>
                            <option value="padel">Pádel</option>
                            <option value="tenis">Tenis</option>
                            <option value="futbol">Fútbol</option>
                            <option value="basquet">Básquet</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="superficie" class="form-label">Superficie *</label>
                        <select class="form-select" id="superficie" name="superficie" required>
                            <option value="">Seleccione...</option>
                            <option value="cemento">Cemento</option>
                            <option value="sintetico">Sintético</option>
                            <option value="tierra">Tierra</option>
                            <option value="cesped">Césped</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="estado" class="form-label">Estado *</label>
                        <select class="form-select" id="estado" name="estado" required>
                            <option value="">Seleccione...</option>
                            <option value="disponible">Disponible</option>
                            <option value="mantenimiento">En Mantenimiento</option>
                            <option value="ocupada">Ocupada</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="3" 
                                  placeholder="Características adicionales de la cancha"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success">Guardar Cancha</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal para editar cancha -->
<div class="modal fade" id="modalEditarCancha" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Editar Cancha</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="index.php?page=admin-canchas-actualizar">
                <input type="hidden" name="id" id="edit_id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_nombre" class="form-label">Nombre de la Cancha *</label>
                        <input type="text" class="form-control" id="edit_nombre" name="nombre" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_complejo" class="form-label">Complejo *</label>
                        <input type="text" class="form-control" id="edit_complejo" name="complejo" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_tipo" class="form-label">Tipo de Cancha *</label>
                        <select class="form-select" id="edit_tipo" name="tipo" required>
                            <option value="padel">Pádel</option>
                            <option value="tenis">Tenis</option>
                            <option value="futbol">Fútbol</option>
                            <option value="basquet">Básquet</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_superficie" class="form-label">Superficie *</label>
                        <select class="form-select" id="edit_superficie" name="superficie" required>
                            <option value="cemento">Cemento</option>
                            <option value="sintetico">Sintético</option>
                            <option value="tierra">Tierra</option>
                            <option value="cesped">Césped</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_estado" class="form-label">Estado *</label>
                        <select class="form-select" id="edit_estado" name="estado" required>
                            <option value="disponible">Disponible</option>
                            <option value="mantenimiento">En Mantenimiento</option>
                            <option value="ocupada">Ocupada</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_descripcion" class="form-label">Descripción</label>
                        <textarea class="form-control" id="edit_descripcion" name="descripcion" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-warning">Actualizar Cancha</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal de confirmación para eliminar -->
<div class="modal fade" id="modalEliminarCancha" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmar Eliminación</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>¿Está seguro que desea eliminar la cancha <strong id="nombreCancha"></strong>?</p>
                <p class="text-warning">
                    <i class="fas fa-exclamation-triangle"></i> 
                    Esta acción no se puede deshacer.
                </p>
            </div>
            <div class="modal-footer">
                <form method="POST" action="index.php?page=admin-canchas-eliminar">
                    <input type="hidden" name="id" id="canchaId">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger">Eliminar</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function editarCancha(id, nombre, complejo, tipo, superficie, estado, descripcion) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_nombre').value = nombre;
    document.getElementById('edit_complejo').value = complejo;
    document.getElementById('edit_tipo').value = tipo;
    document.getElementById('edit_superficie').value = superficie;
    document.getElementById('edit_estado').value = estado;
    document.getElementById('edit_descripcion').value = descripcion;
    
    new bootstrap.Modal(document.getElementById('modalEditarCancha')).show();
}

function confirmarEliminar(id, nombre) {
    document.getElementById('canchaId').value = id;
    document.getElementById('nombreCancha').textContent = nombre;
    new bootstrap.Modal(document.getElementById('modalEliminarCancha')).show();
}
</script>

<?php require_once 'vista/admin/layout/footer-admin.php'; ?>
