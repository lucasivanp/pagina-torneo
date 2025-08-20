<?php
// Sistema de notificaciones para solicitudes de pareja
if (isset($_SESSION['id'])) {
    require_once 'modelo/modeloinscripcion.php';
    $inscripcionModel = new Inscripcion();
    
    // Obtener solicitudes recibidas pendientes
    $solicitudes_recibidas = $inscripcionModel->obtenerSolicitudesRecibidas($_SESSION['id'], null);
    $total_solicitudes = count($solicitudes_recibidas);
    
    // Obtener la solicitud más reciente para mostrar en el modal
    $solicitud_reciente = null;
    if ($total_solicitudes > 0) {
        $solicitud_reciente = $solicitudes_recibidas[0]; // La más reciente
    }
}
?>

<!-- Sistema de Notificaciones Mejorado -->
<?php if (isset($total_solicitudes) && $total_solicitudes > 0): ?>
<!-- Notificación flotante en la esquina superior derecha -->
<div class="notificaciones-container" id="notificacionesContainer">
    <div class="alert alert-info alert-dismissible fade show" role="alert">
        <div class="d-flex align-items-center">
            <i class="fas fa-bell fa-lg me-3 text-info"></i>
            <div class="flex-grow-1">
                <strong>¡Tienes <?php echo $total_solicitudes; ?> solicitud<?php echo $total_solicitudes > 1 ? 'es' : ''; ?> de pareja pendiente<?php echo $total_solicitudes > 1 ? 's' : ''; ?>!</strong>
                <br>
                <small>Alguien quiere formar pareja contigo. Haz clic para ver los detalles.</small>
            </div>
            <div class="ms-3">
                <button type="button" class="btn btn-info btn-sm" onclick="mostrarModalSolicitudes()">
                    <i class="fas fa-eye"></i> Ver
                </button>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Notificación de Solicitudes -->
<div class="modal fade" id="modalSolicitudes" tabindex="-1" aria-labelledby="modalSolicitudesLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title" id="modalSolicitudesLabel">
                    <i class="fas fa-bell me-2"></i>
                    Solicitudes de Pareja Pendientes
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-4">
                    <i class="fas fa-user-friends fa-3x text-info mb-3"></i>
                    <h6 class="text-info">¡Tienes <?php echo $total_solicitudes; ?> solicitud<?php echo $total_solicitudes > 1 ? 'es' : ''; ?> de pareja!</h6>
                    <p class="text-muted">Otros jugadores quieren formar equipo contigo</p>
                </div>
                
                <div class="solicitudes-list">
                    <?php foreach ($solicitudes_recibidas as $solicitud): ?>
                    <div class="card mb-3 border-info">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <h6 class="card-title text-info">
                                        <i class="fas fa-user-plus me-2"></i>
                                        Solicitud de Pareja
                                    </h6>
                                    <p class="card-text mb-1">
                                        <strong>De:</strong> 
                                        <span class="text-primary"><?php echo htmlspecialchars($solicitud['usuario_origen_nombre'] ?? 'Usuario'); ?></span>
                                        <br>
                                        <strong>Torneo:</strong> 
                                        <span class="text-secondary"><?php echo htmlspecialchars($solicitud['torneo_nombre'] ?? 'Torneo'); ?></span>
                                    </p>
                                    <?php if (!empty($solicitud['mensaje'])): ?>
                                    <p class="card-text mb-2">
                                        <strong>Mensaje:</strong> 
                                        <em>"<?php echo htmlspecialchars($solicitud['mensaje']); ?>"</em>
                                    </p>
                                    <?php endif; ?>
                                    <small class="text-muted">
                                        <i class="fas fa-calendar me-1"></i>
                                        <?php echo date('d/m/Y H:i', strtotime($solicitud['fecha_solicitud'])); ?>
                                    </small>
                                </div>
                                <div class="col-md-4 text-end">
                                    <div class="btn-group-vertical w-100">
                                        <button class="btn btn-success btn-sm mb-2" onclick="aceptarSolicitud(<?php echo $solicitud['id']; ?>)">
                                            <i class="fas fa-check me-1"></i> Aceptar
                                        </button>
                                        <button class="btn btn-danger btn-sm" onclick="rechazarSolicitud(<?php echo $solicitud['id']; ?>)">
                                            <i class="fas fa-times me-1"></i> Rechazar
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="modal-footer">
                <a href="<?php echo urlsite; ?>?page=mis-parejas" class="btn btn-info">
                    <i class="fas fa-list me-1"></i> Ver Todas las Solicitudes
                </a>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<!-- Estilos mejorados para las notificaciones -->
<style>
.notificaciones-container {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 9999;
    max-width: 500px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    border-radius: 12px;
    animation: slideInRight 0.5s ease-out;
}

.notificaciones-container .alert {
    margin-bottom: 0;
    border: none;
    border-radius: 12px;
    background: linear-gradient(135deg, #17a2b8 0%, #20c997 100%);
    color: white;
}

.notificaciones-container .btn-close {
    padding: 0.5rem;
    margin: 0;
    filter: invert(1);
}

.solicitudes-list .card {
    transition: all 0.3s ease;
    border-left: 4px solid #17a2b8;
}

.solicitudes-list .card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

@keyframes slideInRight {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

.notificaciones-container .alert {
    animation: pulse 2s infinite;
}

@media (max-width: 768px) {
    .notificaciones-container {
        top: 10px;
        right: 10px;
        left: 10px;
        max-width: none;
    }
    
    .modal-dialog {
        margin: 10px;
    }
}
</style>

<!-- Scripts mejorados para las notificaciones -->
<script>
// Mostrar modal de solicitudes
function mostrarModalSolicitudes() {
    const modal = new bootstrap.Modal(document.getElementById('modalSolicitudes'));
    modal.show();
}

// Aceptar solicitud de pareja
function aceptarSolicitud(solicitudId) {
    if (confirm('¿Aceptar la solicitud de pareja?')) {
        fetch('index.php?page=solicitud-pareja', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'accion=aceptar&solicitud_id=' + solicitudId
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Recargar la página para actualizar las notificaciones
                location.reload();
            } else {
                alert('Error al aceptar la solicitud: ' + (data.message || 'Error desconocido'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error al procesar la solicitud');
        });
    }
}

// Rechazar solicitud de pareja
function rechazarSolicitud(solicitudId) {
    if (confirm('¿Rechazar la solicitud de pareja?')) {
        fetch('index.php?page=solicitud-pareja', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'accion=rechazar&solicitud_id=' + solicitudId
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Recargar la página para actualizar las notificaciones
                location.reload();
            } else {
                alert('Error al rechazar la solicitud: ' + (data.message || 'Error desconocido'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error al procesar la solicitud');
        });
    }
}

// Auto-ocultar notificaciones después de 15 segundos
setTimeout(function() {
    const container = document.getElementById('notificacionesContainer');
    if (container) {
        container.style.opacity = '0';
        container.style.transform = 'translateX(100%)';
        container.style.transition = 'all 0.5s ease-out';
        setTimeout(function() {
            container.remove();
        }, 500);
    }
}, 15000);

// Permitir cerrar manualmente
document.addEventListener('DOMContentLoaded', function() {
    const closeButtons = document.querySelectorAll('.btn-close');
    closeButtons.forEach(button => {
        button.addEventListener('click', function() {
            const alert = this.closest('.notificaciones-container');
            if (alert) {
                alert.style.opacity = '0';
                alert.style.transform = 'translateX(100%)';
                alert.style.transition = 'all 0.5s ease-out';
                setTimeout(function() {
                    alert.remove();
                }, 500);
            }
        });
    });
    
    // Mostrar modal automáticamente después de 3 segundos si hay solicitudes
    <?php if ($total_solicitudes > 0): ?>
    setTimeout(function() {
        mostrarModalSolicitudes();
    }, 3000);
    <?php endif; ?>
});

// Reproducir sonido de notificación (opcional)
function reproducirSonidoNotificacion() {
    // Crear un audio context para generar un beep
    const audioContext = new (window.AudioContext || window.webkitAudioContext)();
    const oscillator = audioContext.createOscillator();
    const gainNode = audioContext.createGain();
    
    oscillator.connect(gainNode);
    gainNode.connect(audioContext.destination);
    
    oscillator.frequency.value = 800;
    oscillator.type = 'sine';
    
    gainNode.gain.setValueAtTime(0.1, audioContext.currentTime);
    gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.5);
    
    oscillator.start(audioContext.currentTime);
    oscillator.stop(audioContext.currentTime + 0.5);
}

// Reproducir sonido cuando se muestra la notificación
<?php if ($total_solicitudes > 0): ?>
setTimeout(function() {
    reproducirSonidoNotificacion();
}, 1000);
<?php endif; ?>
</script>
<?php endif; ?>
