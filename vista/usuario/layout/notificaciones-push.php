<?php
// Sistema de notificaciones push para invitaciones de pareja
if (isset($_SESSION['id'])) {
    require_once 'modelo/modeloinscripcion.php';
    $inscripcionModel = new Inscripcion();
    
    // Obtener solicitudes recibidas pendientes
    $solicitudes_recibidas = $inscripcionModel->obtenerSolicitudesRecibidas($_SESSION['id'], null);
    $total_solicitudes = count($solicitudes_recibidas);
}
?>

<!-- Sistema de Notificaciones Push -->
<?php if (isset($total_solicitudes) && $total_solicitudes > 0): ?>
<div class="notificacion-push" id="notificacionPush">
    <div class="notificacion-push-content">
        <div class="notificacion-push-icon">
            <i class="fas fa-bell fa-2x text-warning"></i>
        </div>
        <div class="notificacion-push-text">
            <h6 class="mb-1">¡Nueva Invitación de Pareja!</h6>
            <p class="mb-2">Tienes <?php echo $total_solicitudes; ?> solicitud<?php echo $total_solicitudes > 1 ? 'es' : ''; ?> pendiente<?php echo $total_solicitudes > 1 ? 's' : ''; ?> para formar equipo</p>
            <div class="notificacion-push-actions">
                <button class="btn btn-primary btn-sm" onclick="mostrarModalSolicitudes()">
                    <i class="fas fa-eye me-1"></i> Ver Detalles
                </button>
                <button class="btn btn-outline-secondary btn-sm" onclick="ocultarNotificacionPush()">
                    <i class="fas fa-times me-1"></i> Cerrar
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.notificacion-push {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    background: linear-gradient(135deg, #ff6b6b 0%, #ff8e53 100%);
    color: white;
    padding: 15px 20px;
    z-index: 10000;
    box-shadow: 0 4px 20px rgba(0,0,0,0.2);
    animation: slideDown 0.6s ease-out;
    border-bottom: 3px solid #ff4757;
}

.notificacion-push-content {
    display: flex;
    align-items: center;
    max-width: 1200px;
    margin: 0 auto;
}

.notificacion-push-icon {
    margin-right: 20px;
    animation: bounce 2s infinite;
}

.notificacion-push-text {
    flex-grow: 1;
}

.notificacion-push-text h6 {
    margin: 0;
    font-weight: 700;
    font-size: 1.1rem;
}

.notificacion-push-text p {
    margin: 0;
    opacity: 0.9;
    font-size: 0.95rem;
}

.notificacion-push-actions {
    display: flex;
    gap: 10px;
    margin-top: 10px;
}

.notificacion-push-actions .btn {
    border-radius: 20px;
    font-weight: 500;
    padding: 6px 16px;
    font-size: 0.9rem;
}

@keyframes slideDown {
    from {
        transform: translateY(-100%);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

@keyframes bounce {
    0%, 20%, 50%, 80%, 100% {
        transform: translateY(0);
    }
    40% {
        transform: translateY(-10px);
    }
    60% {
        transform: translateY(-5px);
    }
}

/* Responsive */
@media (max-width: 768px) {
    .notificacion-push {
        padding: 12px 15px;
    }
    
    .notificacion-push-content {
        flex-direction: column;
        text-align: center;
    }
    
    .notificacion-push-icon {
        margin-right: 0;
        margin-bottom: 15px;
    }
    
    .notificacion-push-actions {
        justify-content: center;
        flex-wrap: wrap;
    }
}

/* Ajustar el contenido principal para que no se superponga */
.user-content {
    margin-top: 80px;
}

.notificacion-push + .user-content {
    margin-top: 80px;
}
</style>

<script>
// Ocultar notificación push
function ocultarNotificacionPush() {
    const notificacion = document.getElementById('notificacionPush');
    if (notificacion) {
        notificacion.style.transform = 'translateY(-100%)';
        notificacion.style.transition = 'transform 0.5s ease-out';
        setTimeout(function() {
            notificacion.remove();
            // Ajustar el margen del contenido principal
            const userContent = document.querySelector('.user-content');
            if (userContent) {
                userContent.style.marginTop = '0';
            }
        }, 500);
    }
}

// Auto-ocultar después de 20 segundos
setTimeout(function() {
    ocultarNotificacionPush();
}, 20000);

// Reproducir sonido de notificación push
function reproducirSonidoNotificacionPush() {
    try {
        const audioContext = new (window.AudioContext || window.webkitAudioContext)();
        const oscillator = audioContext.createOscillator();
        const gainNode = audioContext.createGain();
        
        oscillator.connect(gainNode);
        gainNode.connect(audioContext.destination);
        
        // Sonido más llamativo para notificaciones push
        oscillator.frequency.value = 1000;
        oscillator.type = 'sine';
        
        gainNode.gain.setValueAtTime(0.2, audioContext.currentTime);
        gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.8);
        
        oscillator.start(audioContext.currentTime);
        oscillator.stop(audioContext.currentTime + 0.8);
    } catch (error) {
        console.log('No se pudo reproducir sonido:', error);
    }
}

// Reproducir sonido cuando se muestra la notificación push
setTimeout(function() {
    reproducirSonidoNotificacionPush();
}, 500);

// Ajustar el margen del contenido principal
document.addEventListener('DOMContentLoaded', function() {
    const userContent = document.querySelector('.user-content');
    if (userContent) {
        userContent.style.marginTop = '80px';
    }
});
</script>
<?php endif; ?>
