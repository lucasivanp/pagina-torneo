<?php require_once 'vista/admin/layout/header-admin.php'; ?>

<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-12">
            <!-- Título -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1><i class="fas fa-cog"></i> Configuración del Sistema</h1>
                <button type="submit" form="formConfiguracion" class="btn btn-success">
                    <i class="fas fa-save"></i> Guardar Cambios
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

            <!-- Formulario de configuración -->
            <form id="formConfiguracion" method="POST" action="index.php?page=admin-configuracion-guardar">
                <div class="row">
                    <!-- Configuración General -->
                    <div class="col-md-6">
                        <div class="card mb-4">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0"><i class="fas fa-globe"></i> Configuración General</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="nombre_sitio" class="form-label">Nombre del Sitio</label>
                                    <input type="text" class="form-control" id="nombre_sitio" name="nombre_sitio" 
                                           value="Sistema de Torneos" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="descripcion_sitio" class="form-label">Descripción del Sitio</label>
                                    <textarea class="form-control" id="descripcion_sitio" name="descripcion_sitio" 
                                              rows="3">Sistema de gestión de torneos deportivos</textarea>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="email_contacto" class="form-label">Email de Contacto</label>
                                    <input type="email" class="form-control" id="email_contacto" name="email_contacto" 
                                           value="admin@torneos.com" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="telefono_contacto" class="form-label">Teléfono de Contacto</label>
                                    <input type="text" class="form-control" id="telefono_contacto" name="telefono_contacto" 
                                           value="+54 11 1234-5678">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Configuración de Torneos -->
                    <div class="col-md-6">
                        <div class="card mb-4">
                            <div class="card-header bg-success text-white">
                                <h5 class="mb-0"><i class="fas fa-trophy"></i> Configuración de Torneos</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="max_parejas_torneo" class="form-label">Máximo de Parejas por Torneo</label>
                                    <input type="number" class="form-control" id="max_parejas_torneo" name="max_parejas_torneo" 
                                           value="64" min="2" max="128">
                                </div>
                                
                                <div class="mb-3">
                                    <label for="dias_anticipacion_inscripcion" class="form-label">Días de Anticipación para Inscripción</label>
                                    <input type="number" class="form-control" id="dias_anticipacion_inscripcion" 
                                           name="dias_anticipacion_inscripcion" value="7" min="1" max="30">
                                </div>
                                
                                <div class="mb-3">
                                    <label for="precio_inscripcion_default" class="form-label">Precio de Inscripción por Defecto</label>
                                    <div class="input-group">
                                        <span class="input-group-text">$</span>
                                        <input type="number" class="form-control" id="precio_inscripcion_default" 
                                               name="precio_inscripcion_default" value="50.00" min="0" step="0.01">
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="categorias_disponibles" class="form-label">Categorías Disponibles</label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="cat_masculino" name="categorias[]" value="Masculino" checked>
                                        <label class="form-check-label" for="cat_masculino">Masculino</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="cat_femenino" name="categorias[]" value="Femenino" checked>
                                        <label class="form-check-label" for="cat_femenino">Femenino</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="cat_mixto" name="categorias[]" value="Mixto" checked>
                                        <label class="form-check-label" for="cat_mixto">Mixto</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Configuración de Notificaciones -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="card mb-4">
                            <div class="card-header bg-info text-white">
                                <h5 class="mb-0"><i class="fas fa-bell"></i> Configuración de Notificaciones</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="notificar_inscripciones" class="form-label">Notificar Nuevas Inscripciones</label>
                                    <select class="form-select" id="notificar_inscripciones" name="notificar_inscripciones">
                                        <option value="si">Sí</option>
                                        <option value="no">No</option>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="notificar_recordatorios" class="form-label">Enviar Recordatorios de Torneos</label>
                                    <select class="form-select" id="notificar_recordatorios" name="notificar_recordatorios">
                                        <option value="si">Sí</option>
                                        <option value="no">No</option>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="dias_recordatorio" class="form-label">Días de Anticipación para Recordatorios</label>
                                    <input type="number" class="form-control" id="dias_recordatorio" name="dias_recordatorio" 
                                           value="1" min="1" max="7">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Configuración de Seguridad -->
                    <div class="col-md-6">
                        <div class="card mb-4">
                            <div class="card-header bg-warning text-dark">
                                <h5 class="mb-0"><i class="fas fa-shield-alt"></i> Configuración de Seguridad</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="sesion_timeout" class="form-label">Tiempo de Sesión (minutos)</label>
                                    <input type="number" class="form-control" id="sesion_timeout" name="sesion_timeout" 
                                           value="30" min="15" max="120">
                                </div>
                                
                                <div class="mb-3">
                                    <label for="max_intentos_login" class="form-label">Máximo Intentos de Login</label>
                                    <input type="number" class="form-control" id="max_intentos_login" name="max_intentos_login" 
                                           value="3" min="1" max="10">
                                </div>
                                
                                <div class="mb-3">
                                    <label for="bloquear_cuenta_temporal" class="form-label">Bloquear Cuenta Temporalmente</label>
                                    <select class="form-select" id="bloquear_cuenta_temporal" name="bloquear_cuenta_temporal">
                                        <option value="si">Sí</option>
                                        <option value="no">No</option>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="tiempo_bloqueo" class="form-label">Tiempo de Bloqueo (minutos)</label>
                                    <input type="number" class="form-control" id="tiempo_bloqueo" name="tiempo_bloqueo" 
                                           value="15" min="5" max="60">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Configuración de Mantenimiento -->
                <div class="row">
                    <div class="col-12">
                        <div class="card mb-4">
                            <div class="card-header bg-secondary text-white">
                                <h5 class="mb-0"><i class="fas fa-tools"></i> Configuración de Mantenimiento</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="modo_mantenimiento" class="form-label">Modo de Mantenimiento</label>
                                            <select class="form-select" id="modo_mantenimiento" name="modo_mantenimiento">
                                                <option value="no">No</option>
                                                <option value="si">Sí</option>
                                            </select>
                                            <small class="form-text text-muted">Activa el modo mantenimiento para realizar actualizaciones</small>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="mensaje_mantenimiento" class="form-label">Mensaje de Mantenimiento</label>
                                            <textarea class="form-control" id="mensaje_mantenimiento" name="mensaje_mantenimiento" 
                                                      rows="3">El sitio está en mantenimiento. Volveremos pronto.</textarea>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="limpiar_logs" class="form-label">Limpiar Logs Antiguos</label>
                                            <select class="form-select" id="limpiar_logs" name="limpiar_logs">
                                                <option value="no">No</option>
                                                <option value="si">Sí</option>
                                            </select>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="dias_retener_logs" class="form-label">Días para Retener Logs</label>
                                            <input type="number" class="form-control" id="dias_retener_logs" name="dias_retener_logs" 
                                                   value="30" min="7" max="365">
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="backup_automatico" class="form-label">Backup Automático</label>
                                            <select class="form-select" id="backup_automatico" name="backup_automatico">
                                                <option value="diario">Diario</option>
                                                <option value="semanal">Semanal</option>
                                                <option value="mensual">Mensual</option>
                                                <option value="no">No</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Función para validar formulario antes de enviar
document.getElementById('formConfiguracion').addEventListener('submit', function(e) {
    if (!confirm('¿Está seguro que desea guardar los cambios de configuración?')) {
        e.preventDefault();
    }
});

// Función para resetear configuración
function resetearConfiguracion() {
    if (confirm('¿Está seguro que desea resetear toda la configuración a los valores por defecto?')) {
        // Aquí se implementaría la lógica para resetear
        alert('Función de reseteo en desarrollo');
    }
}
</script>

<?php require_once 'vista/admin/layout/footer-admin.php'; ?>
