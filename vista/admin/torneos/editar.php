<?php 
require_once 'vista/admin/layout/header-admin.php'; 
$datos = $_SESSION['datos_form'] ?? $torneo;
$errores = $_SESSION['errores'] ?? [];
unset($_SESSION['datos_form'], $_SESSION['errores']);
?>

<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-12">
            <!-- Título -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1><i class="fas fa-edit"></i> Editar Torneo</h1>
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
            <form method="POST" action="index.php?page=admin-torneos-actualizar" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?php echo $torneo['id']; ?>">
                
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
                                        <label for="fecha_inicio" class="form-label">Fecha de Inicio *</label>
                                        <input type="date" 
                                               class="form-control <?php echo isset($errores['fecha_inicio']) ? 'is-invalid' : ''; ?>" 
                                               id="fecha_inicio" 
                                               name="fecha_inicio" 
                                               value="<?php echo $datos['fecha_inicio'] ?? ''; ?>" 
                                               required>
                                        <?php if (isset($errores['fecha_inicio'])): ?>
                                            <div class="invalid-feedback"><?php echo $errores['fecha_inicio']; ?></div>
                                        <?php endif; ?>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="hora_inicio" class="form-label">Hora de Inicio</label>
                                        <input type="time" 
                                               class="form-control" 
                                               id="hora_inicio" 
                                               name="hora_inicio" 
                                               value="<?php 
                                               if (isset($datos['hora_inicio']) && !empty($datos['hora_inicio'])) {
                                                   // Extraer solo la hora del datetime
                                                   echo date('H:i', strtotime($datos['hora_inicio']));
                                               } else {
                                                   echo '09:00';
                                               }
                                               ?>">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="fecha_fin" class="form-label">Fecha de Fin *</label>
                                        <input type="date" 
                                               class="form-control <?php echo isset($errores['fecha_fin']) ? 'is-invalid' : ''; ?>" 
                                               id="fecha_fin" 
                                               name="fecha_fin" 
                                               value="<?php echo $datos['fecha_fin'] ?? ''; ?>" 
                                               required>
                                        <?php if (isset($errores['fecha_fin'])): ?>
                                            <div class="invalid-feedback"><?php echo $errores['fecha_fin']; ?></div>
                                        <?php endif; ?>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="estado" class="form-label">Estado</label>
                                        <select class="form-select" id="estado" name="estado">
                                            <option value="pendiente" <?php echo ($datos['estado'] ?? '') == 'pendiente' ? 'selected' : ''; ?>>Pendiente</option>
                                            <option value="en_curso" <?php echo ($datos['estado'] ?? '') == 'en_curso' ? 'selected' : ''; ?>>En Curso</option>
                                            <option value="finalizado" <?php echo ($datos['estado'] ?? '') == 'finalizado' ? 'selected' : ''; ?>>Finalizado</option>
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
                                               value="<?php echo htmlspecialchars($datos['complejo'] ?? $datos['lugar'] ?? ''); ?>" 
                                               placeholder="Ej: Club Deportivo Central"
                                               required>
                                        <?php if (isset($errores['complejo'])): ?>
                                            <div class="invalid-feedback"><?php echo $errores['complejo']; ?></div>
                                        <?php endif; ?>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="direccion" class="form-label">Dirección</label>
                                        <input type="text" 
                                               class="form-control" 
                                               id="direccion" 
                                               name="direccion" 
                                               value="<?php echo htmlspecialchars($datos['direccion'] ?? ''); ?>" 
                                               placeholder="Ej: Av. San Martín 1500">
                                    </div>

                                    <div class="col-md-12 mb-3">
                                        <label for="canchas" class="form-label">Canchas Disponibles *</label>
                                        <input type="text" 
                                               class="form-control <?php echo isset($errores['canchas']) ? 'is-invalid' : ''; ?>" 
                                               id="canchas" 
                                               name="canchas" 
                                               value="<?php echo htmlspecialchars($datos['canchas'] ?? 'Cancha Principal'); ?>" 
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


                    </div>

                    <!-- Panel lateral -->
                    <div class="col-md-4">
                        <!-- Información del torneo -->
                        <div class="card mb-4 bg-light">
                            <div class="card-body">
                                <h6 class="text-muted">Información del Torneo</h6>
                                <hr>
                                <p><strong>ID:</strong> #<?php echo $torneo['id']; ?></p>
                                <p><strong>Creado:</strong> <?php echo date('d/m/Y H:i', strtotime($torneo['fecha_creacion'])); ?></p>
                                <?php if ($torneo['creado_por_nombre']): ?>
                                    <p><strong>Creado por:</strong> <?php echo htmlspecialchars($torneo['creado_por_nombre']); ?></p>
                                <?php endif; ?>
                                <?php if ($torneo['fecha_modificacion']): ?>
                                    <p><strong>Última modificación:</strong> <?php echo date('d/m/Y H:i', strtotime($torneo['fecha_modificacion'])); ?></p>
                                <?php endif; ?>
                                <hr>
                                <?php 
                                $inscritos = $torneo['parejas_inscritas'] ?? 0;
                                $maximo = $torneo['cantidad_parejas'] ?? 0;
                                ?>
                                <p><strong>Inscripciones:</strong> <?php echo $inscritos; ?> / <?php echo $maximo; ?></p>
                                <?php if ($inscritos > 0): ?>
                                    <div class="alert alert-warning">
                                        <i class="fas fa-exclamation-triangle"></i> 
                                        Este torneo tiene <?php echo $inscritos; ?> inscripciones activas
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Configuración del Torneo -->
                        <div class="card mb-4">
                            <div class="card-header bg-warning text-dark">
                                <h5 class="mb-0"><i class="fas fa-cog"></i> Configuración</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="categoria" class="form-label">Categoría *</label>
                                                                            <select class="form-select" id="categoria" name="categoria" required>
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
                                            <option value="8va" <?php echo ($datos['nivel'] ?? '') == '8va' ? 'selected' : ''; ?>>8va</option>
                                            <option value="7ma" <?php echo ($datos['nivel'] ?? '') == '7ma' ? 'selected' : ''; ?>>7ma</option>
                                            <option value="6ta" <?php echo ($datos['nivel'] ?? '') == '6ta' ? 'selected' : ''; ?>>6ta</option>
                                            <option value="5ta" <?php echo ($datos['nivel'] ?? '') == '5ta' ? 'selected' : ''; ?>>5ta</option>
                                            <option value="4ta" <?php echo ($datos['nivel'] ?? '') == '4ta' ? 'selected' : ''; ?>>4ta</option>
                                            <option value="3ra" <?php echo ($datos['nivel'] ?? '') == '3ra' ? 'selected' : ''; ?>>3ra</option>
                                            <option value="2da" <?php echo ($datos['nivel'] ?? '') == '2da' ? 'selected' : ''; ?>>2da</option>
                                        </select>
                                </div>



                                <div class="mb-3">
                                    <label for="cantidad_parejas" class="form-label">
                                        <span id="labelCantidad">Cantidad de Parejas</span> *
                                    </label>
                                    <?php 
                                    $cantidad_parejas = $datos['cantidad_parejas'] ?? 8;
                                    ?>
                                    <input type="number" 
                                           class="form-control <?php echo isset($errores['cantidad_parejas']) ? 'is-invalid' : ''; ?>" 
                                           id="cantidad_parejas" 
                                           name="cantidad_parejas" 
                                           value="<?php echo $cantidad_parejas; ?>" 
                                           min="2" 
                                           max="64"

                                           required>
                                    <small class="form-text text-muted" id="helpCantidad">
                                        Número de parejas que pueden participar en el torneo
                                    </small>
                                    <?php if (isset($errores['cantidad_parejas'])): ?>
                                        <div class="invalid-feedback"><?php echo $errores['cantidad_parejas']; ?></div>
                                    <?php endif; ?>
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
                                    <i class="fas fa-save"></i> Actualizar Torneo
                                </button>
                                <a href="index.php?page=admin-torneos-ver&id=<?php echo $torneo['id']; ?>" class="btn btn-info w-100 mb-2">
                                    <i class="fas fa-eye"></i> Ver Detalles
                                </a>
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



<?php require_once 'vista/admin/layout/footer-admin.php'; ?>
