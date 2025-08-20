<?php
/**
 * Perfil del Usuario
 * 
 * Página para que los usuarios puedan editar su información personal,
 * cambiar contraseña, subir foto de perfil y ver sus estadísticas.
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

require_once 'vista/usuario/layout/header-usuario.php';
?>

<!-- Header del Perfil -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="h3 mb-0">
                    <i class="fas fa-user-circle text-primary"></i> 
                    Mi Perfil
                </h1>
                <p class="text-muted mb-0">
                    <i class="fas fa-edit"></i> 
                    Edita tu información personal y mantén tu perfil actualizado
                </p>
            </div>
            <div class="text-end">
                <a href="<?php echo urlsite; ?>?page=usuario-dashboard" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Volver al Dashboard
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Mensajes de éxito y error -->
<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle"></i>
        <strong>¡Éxito!</strong> Tu perfil ha sido actualizado correctamente.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (isset($_GET['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle"></i>
        <strong>Error:</strong> No se pudo actualizar tu perfil. Por favor, intenta nuevamente.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-user-edit"></i> Editar Información Personal
                    </h5>
                </div>
                <div class="card-body">
                    <form action="<?php echo urlsite; ?>?page=actualizar-perfil" method="post" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="usuario">Usuario:</label>
                                    <input type="text" class="form-control" id="usuario" name="usuario" 
                                           value="<?php echo $_SESSION['usuario'] ?? ''; ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="email">Correo Electrónico:</label>
                                    <input type="email" class="form-control" id="email" name="email" 
                                           value="<?php echo $_SESSION['email'] ?? ''; ?>" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="fecha_nacimiento">Fecha de Nacimiento:</label>
                                    <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento" 
                                           value="<?php echo $_SESSION['fecha_nacimiento'] ?? ''; ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="dni">DNI:</label>
                                    <input type="text" class="form-control" id="dni" name="dni" 
                                           value="<?php echo $_SESSION['dni'] ?? ''; ?>" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="nueva_password">Nueva Contraseña (opcional):</label>
                                    <input type="password" class="form-control" id="nueva_password" name="nueva_password">
                                    <small class="form-text text-muted">Deja en blanco si no quieres cambiar la contraseña</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="confirmar_password">Confirmar Nueva Contraseña:</label>
                                    <input type="password" class="form-control" id="confirmar_password" name="confirmar_password">
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label for="foto_perfil">Foto de Perfil:</label>
                            <input type="file" class="form-control" id="foto_perfil" name="foto_perfil" accept="image/*">
                            <small class="form-text text-muted">Formatos permitidos: JPG, PNG, GIF. Máximo 2MB</small>
                        </div>

                        <div class="form-group mb-3">
                            <label for="telefono">Teléfono (opcional):</label>
                            <input type="tel" class="form-control" id="telefono" name="telefono" 
                                   value="<?php echo $_SESSION['telefono'] ?? ''; ?>">
                        </div>

                        <div class="form-group mb-3">
                            <label for="direccion">Dirección (opcional):</label>
                            <textarea class="form-control" id="direccion" name="direccion" rows="3"><?php echo $_SESSION['direccion'] ?? ''; ?></textarea>
                        </div>

                        <div class="text-center">
                            <button type="submit" class="btn btn-primary btn-lg" id="btnGuardar">
                                <i class="fas fa-save"></i> Guardar Cambios
                            </button>
                            <a href="<?php echo urlsite; ?>?page=usuario-dashboard" class="btn btn-secondary btn-lg ms-2">
                                <i class="fas fa-arrow-left"></i> Volver al Dashboard
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Sección de Estadísticas -->
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-bar"></i> Mis Estadísticas de Torneos
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 text-center">
                            <div class="stat-card">
                                <div class="stat-icon bg-primary text-white">
                                    <i class="fas fa-trophy fa-2x"></i>
                                </div>
                                <h4 class="text-primary mt-2">5</h4>
                                <p class="text-muted mb-0">Torneos Jugados</p>
                            </div>
                        </div>
                        <div class="col-md-3 text-center">
                            <div class="stat-card">
                                <div class="stat-icon bg-success text-white">
                                    <i class="fas fa-medal fa-2x"></i>
                                </div>
                                <h4 class="text-success mt-2">3</h4>
                                <p class="text-muted mb-0">Victorias</p>
                            </div>
                        </div>
                        <div class="col-md-3 text-center">
                            <div class="stat-card">
                                <div class="stat-icon bg-warning text-white">
                                    <i class="fas fa-award fa-2x"></i>
                                </div>
                                <h4 class="text-warning mt-2">2</h4>
                                <p class="text-muted mb-0">Segundos Lugares</p>
                            </div>
                        </div>
                        <div class="col-md-3 text-center">
                            <div class="stat-card">
                                <div class="stat-icon bg-info text-white">
                                    <i class="fas fa-star fa-2x"></i>
                                </div>
                                <h4 class="text-info mt-2">8.5</h4>
                                <p class="text-muted mb-0">Puntuación Promedio</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Estilos para las tarjetas de estadísticas */
.stat-card {
    padding: 1rem;
    border-radius: 0.5rem;
    transition: all 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}

.stat-icon {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
}

.stat-card h4 {
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.stat-card p {
    font-size: 0.9rem;
    font-weight: 500;
}

/* Responsive para móviles */
@media (max-width: 768px) {
    .stat-card {
        margin-bottom: 1rem;
    }
    
    .stat-icon {
        width: 60px;
        height: 60px;
    }
    
    .stat-icon i {
        font-size: 1.5rem !important;
    }
}
</style>

<?php
require_once 'vista/usuario/layout/footer-usuario.php';
?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    const btnGuardar = document.getElementById('btnGuardar');
    
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Validar contraseñas
        const nuevaPassword = document.getElementById('nueva_password').value;
        const confirmarPassword = document.getElementById('confirmar_password').value;
        
        if (nuevaPassword || confirmarPassword) {
            if (!nuevaPassword) {
                alert('Si vas a cambiar la contraseña, debes completar ambos campos de contraseña.');
                return;
            }
            
            if (!confirmarPassword) {
                alert('Debes confirmar la nueva contraseña.');
                return;
            }
            
            if (nuevaPassword !== confirmarPassword) {
                alert('Las contraseñas no coinciden.');
                return;
            }
            
            if (nuevaPassword.length < 6) {
                alert('La contraseña debe tener al menos 6 caracteres.');
                return;
            }
        }
        
        // Si todo está bien, enviar el formulario
        btnGuardar.disabled = true;
        btnGuardar.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Guardando...';
        form.submit();
    });
    
    // Habilitar/deshabilitar confirmación de contraseña
    const nuevaPasswordInput = document.getElementById('nueva_password');
    const confirmarPasswordInput = document.getElementById('confirmar_password');
    
    nuevaPasswordInput.addEventListener('input', function() {
        if (this.value) {
            confirmarPasswordInput.required = true;
        } else {
            confirmarPasswordInput.required = false;
            confirmarPasswordInput.value = '';
        }
    });
});
</script> 