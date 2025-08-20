<?php 
require_once 'vista/admin/layout/header-admin.php'; 
$datos = $_SESSION['datos_form'] ?? [];
$errores = $_SESSION['errores'] ?? [];
unset($_SESSION['datos_form'], $_SESSION['errores']);
?>

<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-12">
            <!-- Título -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1><i class="fas fa-plus-circle"></i> Crear Nuevo Torneo</h1>
                <a href="index.php?page=admin-torneos" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Volver
                </a>
            </div>

            <!-- Errores generales -->
            <?php if (!empty($errores)): ?>
                <div class="alert alert-danger">
                    <strong>Por favor corrija los siguientes errores:</strong>
                    <ul class="mb-0">
                        <?php foreach ($errores as $error): ?>
                            <li><?php echo $error; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <!-- Formulario -->
            <form method="POST" action="index.php?page=admin-torneos-guardar" enctype="multipart/form-data">
                <div class="row">
                    <!-- Información básica -->
                    <div class="col-md-8">
                        <div class="card mb-4">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0"><i class="fas fa-info-circle"></i> Información Básica</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <label for="nombre" class="form-label">Nombre del Torneo *</label>
                                        <input type="text" 
                                               class="form-control <?php echo isset($errores['nombre']) ? 'is-invalid' : ''; ?>" 
                                               id="nombre" 
                                               name="nombre" 
                                               value="<?php echo htmlspecialchars($datos['nombre'] ?? ''); ?>" 
                                               required>
                                        <?php if (isset($errores['nombre'])): ?>
                                            <div class="invalid-feedback"><?php echo $errores['nombre']; ?></div>
                                        <?php endif; ?>
                                    </div>

                                    <div class="col-md-12 mb-3">
                                        <label for="descripcion" class="form-label">Descripción</label>
                                        <textarea class="form-control" 
                                                  id="descripcion" 
                                                  name="descripcion" 
                                                  rows="3"><?php echo htmlspecialchars($datos['descripcion'] ?? ''); ?></textarea>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="fecha_inicio" class="form-label">Fecha de Inicio del Torneo *</label>
                                        <input type="date" 
                                               class="form-control <?php echo isset($errores['fecha_inicio']) ? 'is-invalid' : ''; ?>" 
                                               id="fecha_inicio" 
                                               name="fecha_inicio" 
                                               value="<?php echo $datos['fecha_inicio'] ?? ''; ?>" 
                                               min="<?php echo date('Y-m-d'); ?>"
                                               onchange="actualizarFechas()"
                                               required>
                                        <?php if (isset($errores['fecha_inicio'])): ?>
                                            <div class="invalid-feedback"><?php echo $errores['fecha_inicio']; ?></div>
                                        <?php endif; ?>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="fecha_fin" class="form-label">Fecha de Fin del Torneo *</label>
                                        <input type="date" 
                                               class="form-control <?php echo isset($errores['fecha_fin']) ? 'is-invalid' : ''; ?>" 
                                               id="fecha_fin" 
                                               name="fecha_fin" 
                                               value="<?php echo $datos['fecha_fin'] ?? ''; ?>" 
                                               min="<?php echo date('Y-m-d'); ?>"
                                               required>
                                        <?php if (isset($errores['fecha_fin'])): ?>
                                            <div class="invalid-feedback"><?php echo $errores['fecha_fin']; ?></div>
                                        <?php endif; ?>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="hora_inicio" class="form-label">Hora de Inicio</label>
                                        <input type="time" 
                                               class="form-control" 
                                               id="hora_inicio" 
                                               name="hora_inicio" 
                                               value="<?php echo $datos['hora_inicio'] ?? '09:00'; ?>">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="fecha_limite_inscripcion" class="form-label">Fecha Límite de Inscripción</label>
                                        <input type="date" 
                                               class="form-control <?php echo isset($errores['fecha_limite_inscripcion']) ? 'is-invalid' : ''; ?>" 
                                               id="fecha_limite_inscripcion" 
                                               name="fecha_limite_inscripcion" 
                                               value="<?php echo $datos['fecha_limite_inscripcion'] ?? ''; ?>" 
                                               min="<?php echo date('Y-m-d'); ?>">
                                        <?php if (isset($errores['fecha_limite_inscripcion'])): ?>
                                            <div class="invalid-feedback"><?php echo $errores['fecha_limite_inscripcion']; ?></div>
                                        <?php endif; ?>
                                        <small class="form-text text-muted">Se calcula automáticamente (3 días antes del inicio)</small>
                                    </div>

                                    <div class="col-md-12 mb-3">
                                        <div class="alert alert-info">
                                            <strong>Duración del Torneo:</strong> 
                                            <span id="duracionTorneo">-</span> días
                                            <br>
                                            <small>Desde <span id="fechaInicioMostrar">-</span> hasta <span id="fechaFinMostrar">-</span></small>
                                        </div>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="estado" class="form-label">Estado</label>
                                        <select class="form-select" id="estado" name="estado">
                                            <option value="borrador" <?php echo ($datos['estado'] ?? '') == 'borrador' ? 'selected' : ''; ?>>Borrador</option>
                                            <option value="activo" <?php echo ($datos['estado'] ?? '') == 'activo' ? 'selected' : ''; ?>>Activo</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Ubicación y Canchas -->
                        <div class="card mb-4">
                            <div class="card-header bg-success text-white">
                                <h5 class="mb-0"><i class="fas fa-map-marker-alt"></i> Ubicación y Canchas</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="complejo" class="form-label">Nombre del Complejo *</label>
                                        <input type="text" 
                                               class="form-control <?php echo isset($errores['complejo']) ? 'is-invalid' : ''; ?>" 
                                               id="complejo" 
                                               name="complejo" 
                                               value="<?php echo htmlspecialchars($datos['complejo'] ?? ''); ?>" 
                                               placeholder="Ej: Club Deportivo Central"
                                               required>
                                        <?php if (isset($errores['complejo'])): ?>
                                            <div class="invalid-feedback"><?php echo $errores['complejo']; ?></div>
                                        <?php endif; ?>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="lugar" class="form-label">Dirección</label>
                                        <input type="text" 
                                               class="form-control" 
                                               id="lugar" 
                                               name="lugar" 
                                               value="<?php echo htmlspecialchars($datos['lugar'] ?? ''); ?>" 
                                               placeholder="Ej: Av. San Martín 1500">
                                    </div>

                                    <div class="col-md-12 mb-3">
                                        <label for="canchas" class="form-label">Canchas Disponibles *</label>
                                        <input type="text" 
                                               class="form-control <?php echo isset($errores['canchas']) ? 'is-invalid' : ''; ?>" 
                                               id="canchas" 
                                               name="canchas" 
                                               value="<?php echo htmlspecialchars($datos['canchas'] ?? ''); ?>" 
                                               placeholder="Ej: Cancha 1, Cancha 2, Cancha 3"
                                               required>
                                        <small class="form-text text-muted">Separe las canchas con comas</small>
                                        <?php if (isset($errores['canchas'])): ?>
                                            <div class="invalid-feedback"><?php echo $errores['canchas']; ?></div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Reglamento y Términos -->
                        <div class="card mb-4">
                            <div class="card-header bg-info text-white">
                                <h5 class="mb-0"><i class="fas fa-file-alt"></i> Reglamento y Términos</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="reglamento" class="form-label">Reglamento</label>
                                    <textarea class="form-control" 
                                              id="reglamento" 
                                              name="reglamento" 
                                              rows="4"><?php echo htmlspecialchars($datos['reglamento'] ?? ''); ?></textarea>
                                </div>

                                <div class="mb-3">
                                    <label for="terminos_condiciones" class="form-label">Términos y Condiciones</label>
                                    <textarea class="form-control" 
                                              id="terminos_condiciones" 
                                              name="terminos_condiciones" 
                                              rows="4"><?php echo htmlspecialchars($datos['terminos_condiciones'] ?? ''); ?></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Panel lateral -->
                    <div class="col-md-4">
                        <!-- Configuración del Torneo -->
                        <div class="card mb-4">
                            <div class="card-header bg-warning text-dark">
                                <h5 class="mb-0"><i class="fas fa-cog"></i> Configuración</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="categoria" class="form-label">Categoría *</label>
                                    <select class="form-select" id="categoria" name="categoria" required onchange="actualizarCupos()">
                                        <option value="">Seleccione...</option>
                                        <option value="Masculino" <?php echo ($datos['categoria'] ?? '') == 'Masculino' ? 'selected' : ''; ?>>Masculino</option>
                                        <option value="Femenino" <?php echo ($datos['categoria'] ?? '') == 'Femenino' ? 'selected' : ''; ?>>Femenino</option>
                                        <option value="Mixto" <?php echo ($datos['categoria'] ?? '') == 'Mixto' ? 'selected' : ''; ?>>Mixto</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="nivel" class="form-label">Nivel *</label>
                                    <select class="form-select" id="nivel" name="nivel" required>
                                        <option value="">Seleccione...</option>
                                        <option value="8va" <?php echo ($datos['nivel'] ?? '') == '8va' ? 'selected' : ''; ?>>8va (Principiante)</option>
                                        <option value="7ma" <?php echo ($datos['nivel'] ?? '') == '7ma' ? 'selected' : ''; ?>>7ma (Básico)</option>
                                        <option value="6ta" <?php echo ($datos['nivel'] ?? '') == '6ta' ? 'selected' : ''; ?>>6ta (Intermedio Bajo)</option>
                                        <option value="5ta" <?php echo ($datos['nivel'] ?? '') == '5ta' ? 'selected' : ''; ?>>5ta (Intermedio)</option>
                                        <option value="4ta" <?php echo ($datos['nivel'] ?? '') == '4ta' ? 'selected' : ''; ?>>4ta (Intermedio Alto)</option>
                                        <option value="3ra" <?php echo ($datos['nivel'] ?? '') == '3ra' ? 'selected' : ''; ?>>3ra (Avanzado)</option>
                                        <option value="2da" <?php echo ($datos['nivel'] ?? '') == '2da' ? 'selected' : ''; ?>>2da (Experto)</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="formato" class="form-label">Formato *</label>
                                    <select class="form-select" id="formato" name="formato" required>
                                        <option value="">Seleccione...</option>
                                        <option value="eliminacion_directa" <?php echo ($datos['formato'] ?? '') == 'eliminacion_directa' ? 'selected' : ''; ?>>Eliminación Directa</option>
                                        <option value="grupos" <?php echo ($datos['formato'] ?? '') == 'grupos' ? 'selected' : ''; ?>>Grupos</option>
                                        <option value="liga" <?php echo ($datos['formato'] ?? '') == 'liga' ? 'selected' : ''; ?>>Liga</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="cantidad_parejas" class="form-label">
                                        <span id="labelCantidad">Cantidad de Parejas</span> *
                                    </label>
                                    <input type="number" 
                                           class="form-control <?php echo isset($errores['cantidad_parejas']) ? 'is-invalid' : ''; ?>" 
                                           id="cantidad_parejas" 
                                           name="cantidad_parejas" 
                                           value="<?php echo $datos['cantidad_parejas'] ?? '8'; ?>" 
                                           min="2" 
                                           max="64"
                                           onchange="actualizarCupos()"
                                           required>
                                    <small class="form-text text-muted" id="helpCantidad">
                                        Se calcularán automáticamente los cupos totales
                                    </small>
                                    <?php if (isset($errores['cantidad_parejas'])): ?>
                                        <div class="invalid-feedback"><?php echo $errores['cantidad_parejas']; ?></div>
                                    <?php endif; ?>
                                </div>

                                <div class="alert alert-info" id="infoCupos">
                                    <strong>Cupos totales:</strong> <span id="cuposTotales">-</span> jugadores
                                </div>
                            </div>
                        </div>

                        <!-- Precios y Premios -->
                        <div class="card mb-4">
                            <div class="card-header bg-success text-white">
                                <h5 class="mb-0"><i class="fas fa-dollar-sign"></i> Precios y Premios</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="precio_inscripcion" class="form-label">Precio de Inscripción</label>
                                    <div class="input-group">
                                        <span class="input-group-text">$</span>
                                        <input type="number" 
                                               class="form-control" 
                                               id="precio_inscripcion" 
                                               name="precio_inscripcion" 
                                               value="<?php echo $datos['precio_inscripcion'] ?? '0'; ?>" 
                                               min="0" 
                                               step="0.01">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="premio" class="form-label">Premio</label>
                                    <input type="text" 
                                           class="form-control" 
                                           id="premio" 
                                           name="premio" 
                                           value="<?php echo htmlspecialchars($datos['premio'] ?? ''); ?>" 
                                           placeholder="Ej: $10,000 + Trofeos">
                                </div>
                            </div>
                        </div>

                        <!-- Botones de acción -->
                        <div class="card">
                            <div class="card-body">
                                <button type="submit" class="btn btn-success w-100 mb-2">
                                    <i class="fas fa-save"></i> Guardar Torneo
                                </button>
                                <a href="index.php?page=admin-torneos" class="btn btn-secondary w-100">
                                    <i class="fas fa-times"></i> Cancelar
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function actualizarCupos() {
    const categoria = document.getElementById('categoria').value;
    const cantidad = parseInt(document.getElementById('cantidad_parejas').value) || 0;
    const labelCantidad = document.getElementById('labelCantidad');
    const helpCantidad = document.getElementById('helpCantidad');
    const cuposTotales = document.getElementById('cuposTotales');
    
    // Todas las categorías en pádel son por parejas (dobles)
    labelCantidad.textContent = 'Cantidad de Parejas';
    helpCantidad.textContent = 'Se calcularán automáticamente los cupos totales (2 jugadores por pareja)';
    cuposTotales.textContent = cantidad * 2;
}

// Función para actualizar fechas automáticamente
function actualizarFechas() {
    const fechaInicio = document.getElementById('fecha_inicio').value;
    const fechaFin = document.getElementById('fecha_fin');
    const fechaLimite = document.getElementById('fecha_limite_inscripcion');
    
    if (fechaInicio) {
        try {
            // Calcular fecha de fin (3 días después del inicio)
            const fechaInicioObj = new Date(fechaInicio);
            const fechaFinObj = new Date(fechaInicioObj);
            fechaFinObj.setDate(fechaInicioObj.getDate() + 3);
            
            // Formatear fecha de fin
            const fechaFinFormateada = fechaFinObj.toISOString().split('T')[0];
            fechaFin.value = fechaFinFormateada;
            fechaFin.min = fechaInicio;
            
            // Calcular fecha límite de inscripción (3 días antes del inicio)
            const fechaLimiteObj = new Date(fechaInicioObj);
            fechaLimiteObj.setDate(fechaInicioObj.getDate() - 3);
            
            // Verificar que la fecha límite no sea anterior a hoy
            const hoy = new Date();
            if (fechaLimiteObj < hoy) {
                fechaLimiteObj.setDate(hoy.getDate());
            }
            
            // Formatear fecha límite
            const fechaLimiteFormateada = fechaLimiteObj.toISOString().split('T')[0];
            fechaLimite.value = fechaLimiteFormateada;
            fechaLimite.max = fechaInicio;
            fechaLimite.min = new Date().toISOString().split('T')[0];
            
            // Actualizar información de duración
            actualizarDuracion();
            
            console.log('Fechas actualizadas:', {
                inicio: fechaInicio,
                fin: fechaFinFormateada,
                limite: fechaLimiteFormateada
            });
            
        } catch (error) {
            console.error('Error al actualizar fechas:', error);
        }
    }
}

// Función para mostrar la duración del torneo
function actualizarDuracion() {
    const fechaInicio = document.getElementById('fecha_inicio').value;
    const fechaFin = document.getElementById('fecha_fin').value;
    
    if (fechaInicio && fechaFin) {
        const fechaInicioObj = new Date(fechaInicio);
        const fechaFinObj = new Date(fechaFin);
        
        // Calcular diferencia en días
        const diferenciaTiempo = fechaFinObj.getTime() - fechaInicioObj.getTime();
        const diferenciaDias = Math.ceil(diferenciaTiempo / (1000 * 3600 * 24)) + 1;
        
        // Formatear fechas para mostrar
        const opciones = { year: 'numeric', month: 'long', day: 'numeric' };
        const fechaInicioFormateada = fechaInicioObj.toLocaleDateString('es-ES', opciones);
        const fechaFinFormateada = fechaFinObj.toLocaleDateString('es-ES', opciones);
        
        // Actualizar elementos en la página
        document.getElementById('duracionTorneo').textContent = diferenciaDias;
        document.getElementById('fechaInicioMostrar').textContent = fechaInicioFormateada;
        document.getElementById('fechaFinMostrar').textContent = fechaFinFormateada;
    }
}

// Validar que la fecha de fin sea posterior a la de inicio
document.getElementById('fecha_fin').addEventListener('change', function() {
    const fechaInicio = document.getElementById('fecha_inicio').value;
    const fechaFin = this.value;
    
    if (fechaInicio && fechaFin && fechaFin <= fechaInicio) {
        alert('La fecha de fin debe ser posterior a la fecha de inicio');
        this.value = '';
    }
});

// Validar que la fecha límite sea anterior al inicio
document.getElementById('fecha_limite_inscripcion').addEventListener('change', function() {
    const fechaInicio = document.getElementById('fecha_inicio').value;
    const fechaLimite = this.value;
    
    if (fechaInicio && fechaLimite && fechaLimite >= fechaInicio) {
        alert('La fecha límite de inscripción debe ser anterior al inicio del torneo');
        this.value = '';
    }
});

// Inicializar
actualizarCupos();
</script>

<?php require_once 'vista/admin/layout/footer-admin.php'; ?>
