/**
 * Sistema de Notificaciones en Tiempo Real
 * Este archivo maneja las notificaciones automáticas para invitaciones de pareja
 */

class NotificacionesTiempoReal {
    constructor() {
        this.intervalo = null;
        this.ultimaNotificacion = null;
        this.inicializar();
    }

    inicializar() {
        // Verificar notificaciones cada 30 segundos
        this.intervalo = setInterval(() => {
            this.verificarNuevasNotificaciones();
        }, 30000);

        // Verificar inmediatamente al cargar la página
        this.verificarNuevasNotificaciones();
    }

    async verificarNuevasNotificaciones() {
        try {
            const response = await fetch('index.php?page=verificar-notificaciones', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    accion: 'verificar',
                    timestamp: this.ultimaNotificacion || Date.now()
                })
            });

            if (response.ok) {
                const data = await response.json();
                if (data.success && data.nuevas_notificaciones > 0) {
                    this.mostrarNotificacionNueva(data);
                    this.ultimaNotificacion = Date.now();
                }
            }
        } catch (error) {
            console.log('Error al verificar notificaciones:', error);
        }
    }

    mostrarNotificacionNueva(data) {
        // Crear notificación toast
        const toast = this.crearToast(data);
        document.body.appendChild(toast);

        // Mostrar toast
        const bsToast = new bootstrap.Toast(toast);
        bsToast.show();

        // Reproducir sonido
        this.reproducirSonidoNotificacion();

        // Eliminar toast después de que se oculte
        toast.addEventListener('hidden.bs.toast', () => {
            document.body.removeChild(toast);
        });
    }

    crearToast(data) {
        const toast = document.createElement('div');
        toast.className = 'toast position-fixed';
        toast.style.cssText = 'top: 20px; right: 20px; z-index: 10001; min-width: 300px;';
        toast.setAttribute('role', 'alert');
        toast.setAttribute('aria-live', 'assertive');
        toast.setAttribute('aria-atomic', 'true');

        toast.innerHTML = `
            <div class="toast-header bg-success text-white">
                <i class="fas fa-bell me-2"></i>
                <strong class="me-auto">Nueva Invitación de Pareja</strong>
                <small>Ahora</small>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body">
                <p class="mb-2">¡Tienes ${data.nuevas_notificaciones} nueva${data.nuevas_notificaciones > 1 ? 's' : ''} invitación${data.nuevas_notificaciones > 1 ? 'es' : ''} de pareja!</p>
                <div class="d-grid gap-2">
                    <button class="btn btn-primary btn-sm" onclick="mostrarModalSolicitudes()">
                        <i class="fas fa-eye me-1"></i> Ver Detalles
                    </button>
                </div>
            </div>
        `;

        return toast;
    }

    reproducirSonidoNotificacion() {
        try {
            const audioContext = new (window.AudioContext || window.webkitAudioContext)();
            const oscillator = audioContext.createOscillator();
            const gainNode = audioContext.createGain();
            
            oscillator.connect(gainNode);
            gainNode.connect(audioContext.destination);
            
            // Sonido de notificación
            oscillator.frequency.value = 800;
            oscillator.type = 'sine';
            
            gainNode.gain.setValueAtTime(0.1, audioContext.currentTime);
            gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.3);
            
            oscillator.start(audioContext.currentTime);
            oscillator.stop(audioContext.currentTime + 0.3);
        } catch (error) {
            console.log('No se pudo reproducir sonido:', error);
        }
    }

    detener() {
        if (this.intervalo) {
            clearInterval(this.intervalo);
        }
    }
}

// Función para mostrar notificación de escritorio (si está permitido)
function solicitarPermisoNotificaciones() {
    if ('Notification' in window) {
        Notification.requestPermission().then(function(permission) {
            if (permission === 'granted') {
                console.log('Permiso de notificaciones concedido');
            }
        });
    }
}

// Función para mostrar notificación de escritorio
function mostrarNotificacionEscritorio(titulo, mensaje) {
    if ('Notification' in window && Notification.permission === 'granted') {
        const notificacion = new Notification(titulo, {
            body: mensaje,
            icon: '/public/imagenes/logo1.gif',
            badge: '/public/imagenes/logo1.gif',
            tag: 'invitacion-pareja'
        });

        notificacion.onclick = function() {
            window.focus();
            this.close();
        };
    }
}

// Función para vibrar el dispositivo (si está disponible)
function vibrarDispositivo() {
    if ('vibrate' in navigator) {
        navigator.vibrate([200, 100, 200]);
    }
}

// Inicializar sistema de notificaciones cuando se carga la página
document.addEventListener('DOMContentLoaded', function() {
    // Solicitar permiso para notificaciones de escritorio
    solicitarPermisoNotificaciones();
    
    // Inicializar sistema de notificaciones en tiempo real
    window.notificacionesTiempoReal = new NotificacionesTiempoReal();
    
    // Agregar listener para cuando la página se vuelve visible
    document.addEventListener('visibilitychange', function() {
        if (!document.hidden) {
            // La página se volvió visible, verificar notificaciones
            if (window.notificacionesTiempoReal) {
                window.notificacionesTiempoReal.verificarNuevasNotificaciones();
            }
        }
    });
});

// Función para mostrar notificación personalizada
function mostrarNotificacionPersonalizada(tipo, mensaje, duracion = 5000) {
    const notificacion = document.createElement('div');
    notificacion.className = `alert alert-${tipo} alert-dismissible fade show position-fixed`;
    notificacion.style.cssText = 'top: 20px; left: 50%; transform: translateX(-50%); z-index: 10002; min-width: 300px;';
    
    notificacion.innerHTML = `
        <i class="fas fa-${tipo === 'success' ? 'check-circle' : tipo === 'warning' ? 'exclamation-triangle' : 'info-circle'} me-2"></i>
        ${mensaje}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(notificacion);
    
    // Auto-ocultar después del tiempo especificado
    setTimeout(() => {
        if (notificacion.parentNode) {
            notificacion.remove();
        }
    }, duracion);
}

// Exportar funciones para uso global
window.mostrarNotificacionPersonalizada = mostrarNotificacionPersonalizada;
window.mostrarNotificacionEscritorio = mostrarNotificacionEscritorio;
window.vibrarDispositivo = vibrarDispositivo;
