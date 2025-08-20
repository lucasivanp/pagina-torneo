<?php
// Verificar sesión ANTES de incluir cualquier header
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar que el usuario esté logueado
if (!isset($_SESSION['usuario']) || !isset($_SESSION['id'])) {
    header('Location: index.php?page=login');
    exit();
}

require_once 'modelo/modeloinscripcion.php';
require_once 'modelo/modelotorneo.php';

$inscripcionModel = new Inscripcion();
$torneoModel = new Torneo();

$usuario_id = $_SESSION['id'];

// Obtener parejas del usuario
$parejas = $inscripcionModel->obtenerParejasUsuario($usuario_id);

// Obtener solicitudes pendientes
$solicitudes_pendientes = $inscripcionModel->obtenerSolicitudesPendientes($usuario_id, null); // null = todos los torneos
$solicitudes_recibidas = $inscripcionModel->obtenerSolicitudesRecibidas($usuario_id, null); // null = todos los torneos

require_once 'vista/usuario/layout/header-usuario.php';
?>

<!-- Mis Parejas -->
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Mis Parejas</h1>
            <a href="<?php echo urlsite; ?>?page=usuario-dashboard" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Volver al Dashboard
            </a>
        </div>
    </div>
</div>

<!-- Resumen de Parejas -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Parejas Activas
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo count($parejas); ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Solicitudes Enviadas
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo count($solicitudes_pendientes); ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-paper-plane fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Solicitudes Recibidas
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo count($solicitudes_recibidas); ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-inbox fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Torneos Activos
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?php 
                            $torneos_activos = 0;
                            foreach ($parejas as $pareja) {
                                if (isset($pareja['torneos']) && !empty($pareja['torneos'])) {
                                    $torneos_activos += count($pareja['torneos']);
                                }
                            }
                            echo $torneos_activos;
                            ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-trophy fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Parejas Activas -->
<?php if (!empty($parejas)): ?>
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-header bg-success text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-users"></i> Mis Parejas Activas
                </h5>
            </div>
            <div class="card-body">
                <?php foreach ($parejas as $pareja): ?>
                <div class="border rounded p-3 mb-3">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h6 class="mb-2">
                                <i class="fas fa-handshake text-success"></i>
                                <?php echo htmlspecialchars($pareja['nombre_equipo'] ?: 'Pareja ' . $pareja['jugador1_nombre'] . ' - ' . $pareja['jugador2_nombre']); ?>
                            </h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <small class="text-muted">
                                        <strong>Jugador 1:</strong> <?php echo htmlspecialchars($pareja['jugador1_nombre']); ?>
                                        <?php if ($pareja['jugador1_id'] == $usuario_id): ?>
                                            <span class="badge bg-primary">Tú</span>
                                        <?php endif; ?>
                                    </small>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted">
                                        <strong>Jugador 2:</strong> <?php echo htmlspecialchars($pareja['jugador2_nombre']); ?>
                                        <?php if ($pareja['jugador2_id'] == $usuario_id): ?>
                                            <span class="badge bg-primary">Tú</span>
                                        <?php endif; ?>
                                    </small>
                                </div>
                            </div>
                            <!-- Fecha de creación no disponible en la tabla parejas -->
                        </div>
                        <div class="col-md-4 text-end">
                            <?php if (isset($pareja['torneos']) && !empty($pareja['torneos'])): ?>
                                <div class="mb-2">
                                    <span class="badge bg-info">Inscritos en <?php echo count($pareja['torneos']); ?> torneo(s)</span>
                                </div>
                            <?php endif; ?>
                            <a href="<?php echo urlsite; ?>?page=ver-cuadro-torneo&pareja_id=<?php echo $pareja['id']; ?>" class="btn btn-info btn-sm">
                                <i class="fas fa-trophy"></i> Ver Cuadro del Torneo
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Solicitudes Pendientes -->
<?php if (!empty($solicitudes_pendientes)): ?>
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-header bg-warning">
                <h5 class="card-title mb-0">
                    <i class="fas fa-clock"></i> Solicitudes Enviadas (Pendientes)
                </h5>
            </div>
            <div class="card-body">
                <?php foreach ($solicitudes_pendientes as $solicitud): ?>
                <div class="border rounded p-3 mb-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <strong><?php echo htmlspecialchars($solicitud['usuario_destino']); ?></strong>
                            <small class="text-muted"> - Torneo: <?php echo htmlspecialchars($solicitud['torneo_nombre']); ?></small>
                            <div class="mt-1">
                                <small class="text-muted">Enviada: <?php echo date('d/m/Y H:i', strtotime($solicitud['fecha_solicitud'])); ?></small>
                                <?php if (!empty($solicitud['mensaje'])): ?>
                                <div class="mt-1">
                                    <small class="text-muted">Mensaje: "<?php echo htmlspecialchars($solicitud['mensaje']); ?>"</small>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div>
                            <span class="badge bg-warning">Pendiente de respuesta</span>
                            <button class="btn btn-danger btn-sm ms-2" onclick="cancelarSolicitud(<?php echo $solicitud['id']; ?>)">
                                <i class="fas fa-times"></i> Cancelar
                            </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Solicitudes Recibidas -->
<?php if (!empty($solicitudes_recibidas)): ?>
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-header bg-info text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-inbox"></i> Solicitudes Recibidas
                </h5>
            </div>
            <div class="card-body">
                <?php foreach ($solicitudes_recibidas as $solicitud): ?>
                <div class="border rounded p-3 mb-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <strong><?php echo htmlspecialchars($solicitud['usuario_origen_nombre'] ?? 'Usuario'); ?></strong>
                            <small class="text-muted"> - Torneo: <?php echo htmlspecialchars($solicitud['torneo_nombre']); ?></small>
                            <div class="mt-1">
                                <small class="text-muted">Recibida: <?php echo date('d/m/Y H:i', strtotime($solicitud['fecha_solicitud'])); ?></small>
                                <?php if (!empty($solicitud['mensaje'])): ?>
                                <div class="mt-1">
                                    <small class="text-muted">Mensaje: "<?php echo htmlspecialchars($solicitud['mensaje']); ?>"</small>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div>
                            <button class="btn btn-success btn-sm me-2" onclick="aceptarSolicitud(<?php echo $solicitud['id']; ?>)">
                                <i class="fas fa-check"></i> Aceptar
                            </button>
                            <button class="btn btn-danger btn-sm" onclick="rechazarSolicitud(<?php echo $solicitud['id']; ?>)">
                                <i class="fas fa-times"></i> Rechazar
                            </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Sin Parejas -->
<?php if (empty($parejas) && empty($solicitudes_pendientes) && empty($solicitudes_recibidas)): ?>
<div class="row">
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-body text-center py-5">
                <i class="fas fa-users fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No tienes parejas ni solicitudes</h5>
                <p class="text-muted">Aún no te has asociado con otros jugadores.</p>
                <a href="<?php echo urlsite; ?>?page=torneos-disponibles" class="btn btn-primary">
                    <i class="fas fa-trophy"></i> Ver Torneos Disponibles
                </a>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
function verTorneosPareja(parejaId) {
    // Mostrar modal con el cuadro del torneo
    mostrarCuadroTorneo(parejaId);
}

function mostrarCuadroTorneo(parejaId) {
    // Obtener información del torneo y generar cuadro dinámico
    fetch('index.php?page=obtener-info-torneo&pareja_id=' + parejaId)
        .then(response => response.json())
        .then(data => {
            mostrarModalCuadro(data);
        })
        .catch(error => {
            console.error('Error:', error);
            // Si hay error, mostrar cuadro básico
            mostrarModalCuadro({
                nombre_torneo: 'Copa Verano',
                total_inscripciones: 8,
                parejas: []
            });
        });
}

function mostrarModalCuadro(data) {
    const totalParejas = data.total_inscripciones || 8;
    const rondas = calcularRondas(totalParejas);
    
    // Crear modal dinámicamente
    const modal = document.createElement('div');
    modal.className = 'modal fade';
    modal.id = 'modalCuadroTorneo';
    modal.setAttribute('tabindex', '-1');
    modal.setAttribute('aria-labelledby', 'modalCuadroTorneoLabel');
    modal.setAttribute('aria-hidden', 'true');
    
    modal.innerHTML = `
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="modalCuadroTorneoLabel">
                        <i class="fas fa-trophy"></i> Cuadro del Torneo - ${data.nombre_torneo || 'Torneo'}
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-3">
                        <h6 class="text-muted">Cuadro del torneo con ${totalParejas} parejas inscritas</h6>
                        <small class="text-muted">Los cuadros se llenarán automáticamente cuando las parejas se confirmen</small>
                        
                        ${data.pareja_usuario ? `
                        <div class="alert alert-info mt-2">
                            <i class="fas fa-map-marker-alt"></i>
                            <strong>Tu pareja está inscrita y confirmada</strong>
                            <br>
                            <small>Verás tu pareja resaltada en azul y los cuadros futuros vacíos esperando más inscripciones</small>
                        </div>
                        ` : ''}
                    </div>
                    
                    <!-- Leyenda -->
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <div class="d-flex align-items-center">
                                <div class="tu-pareja me-2" style="width: 20px; height: 20px; border-radius: 4px;"></div>
                                <small class="text-muted">- Tu pareja</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex align-items-center">
                                <span class="team-name confirmada me-2">Pareja Confirmada</span>
                                <small class="text-muted">- Otra pareja</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex align-items-center">
                                <span class="team-name pendiente me-2">Pendiente</span>
                                <small class="text-muted">- Cupo disponible</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex align-items-center">
                                <div class="partido-futuro me-2" style="width: 20px; height: 20px; border-radius: 4px;"></div>
                                <small class="text-muted">- Partido futuro</small>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Progreso de inscripciones -->
                    <div class="row mb-3">
                        <div class="col-12">
                            <div class="progress" style="height: 25px;">
                                <div class="progress-bar bg-success" role="progressbar" 
                                     style="width: ${((data.parejas_inscritas ? data.parejas_inscritas.length : 0) / totalParejas * 100)}%" 
                                     aria-valuenow="${data.parejas_inscritas ? data.parejas_inscritas.length : 0}" 
                                     aria-valuemin="0" 
                                     aria-valuemax="${totalParejas}">
                                    ${data.parejas_inscritas ? data.parejas_inscritas.length : 0} / ${totalParejas} parejas confirmadas
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Cuadro del torneo -->
                    <div class="tournament-layout">
                        ${generarCuadroHTML(rondas, totalParejas, data.parejas_inscritas || [], data.pareja_usuario || null)}
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    `;
    
    // Agregar modal al body
    document.body.appendChild(modal);
    
    // Mostrar modal
    const modalInstance = new bootstrap.Modal(modal);
    modalInstance.show();
    
    // Limpiar modal cuando se cierre
    modal.addEventListener('hidden.bs.modal', function () {
        document.body.removeChild(modal);
    });
}

function calcularRondas(totalParejas) {
    const rondas = [];
    let parejasEnRonda = totalParejas;
    
    while (parejasEnRonda > 1) {
        rondas.push({
            nombre: obtenerNombreRonda(parejasEnRonda),
            partidos: Math.ceil(parejasEnRonda / 2),
            parejas: parejasEnRonda
        });
        parejasEnRonda = Math.ceil(parejasEnRonda / 2);
    }
    
    return rondas;
}

function obtenerNombreRonda(parejasEnRonda) {
    if (parejasEnRonda === 2) return 'Final';
    if (parejasEnRonda === 4) return 'Semifinal';
    if (parejasEnRonda === 8) return '4º DE FINAL';
    if (parejasEnRonda === 16) return 'Octavos de Final';
    if (parejasEnRonda === 32) return 'Dieciseisavos de Final';
    return `Ronda de ${parejasEnRonda} parejas`;
}

function generarCuadroHTML(rondas, totalParejas, parejasInscritas = [], parejaUsuario = null) {
    let html = '';
    
    // Buscar la posición de la pareja del usuario
    let posicionPareja = 0;
    if (parejaUsuario && parejasInscritas.length > 0) {
        for (let i = 0; i < parejasInscritas.length; i++) {
            if (parejasInscritas[i].id === parejaUsuario.id) {
                posicionPareja = i;
                break;
            }
        }
    }
    
    // Calcular número de partidos en primera ronda
    const partidosPrimeraRonda = Math.ceil(totalParejas / 2);
    
    html += `
        <div class="tournament-layout">
            <!-- Primera Ronda -->
            <div class="round-container primera-ronda">
                <h6 class="round-title">Primera Ronda</h6>
                <div class="matches-container">
    `;
    
    // Generar partidos de primera ronda
    for (let i = 0; i < partidosPrimeraRonda; i++) {
        const pareja1Index = i * 2;
        const pareja2Index = i * 2 + 1;
        
        const pareja1 = parejasInscritas[pareja1Index] || null;
        const pareja2 = parejasInscritas[pareja2Index] || null;
        
        // Verificar si esta es la pareja del usuario
        const esParejaUsuario1 = pareja1 && parejaUsuario && pareja1.id === parejaUsuario.id;
        const esParejaUsuario2 = pareja2 && parejaUsuario && pareja2.id === parejaUsuario.id;
        
        html += `
            <div class="match-box ${esParejaUsuario1 || esParejaUsuario2 ? 'tu-partido' : ''}" data-match="${i}">
                <div class="team-box team-1 ${esParejaUsuario1 ? 'tu-pareja' : ''}">
                    <span class="team-name ${pareja1 ? 'confirmada' : 'pendiente'}">
                        ${pareja1 ? `${pareja1.nombre_equipo || 'Pareja ' + (pareja1Index + 1)}<br><small>${pareja1.jugador1_nombre} & ${pareja1.jugador2_nombre}</small>` : 'Pareja pendiente<br><small>Esperando oponentes</small>'}
                    </span>
                    <span class="score">-</span>
                </div>
                <div class="team-box team-2 ${esParejaUsuario2 ? 'tu-pareja' : ''}">
                    <span class="team-name ${pareja2 ? 'confirmada' : 'pendiente'}">
                        ${pareja2 ? `${pareja2.nombre_equipo || 'Pareja ' + (pareja2Index + 1)}<br><small>${pareja2.jugador1_nombre} & ${pareja2.jugador2_nombre}</small>` : 'Pareja pendiente<br><small>Esperando oponentes</small>'}
                    </span>
                    <span class="score">-</span>
                </div>
                <div class="match-connector"></div>
            </div>
        `;
    }
    
    html += `
                </div>
            </div>
            
            <!-- Líneas de conexión -->
            <div class="connection-lines">
                ${generarLineasConexion(partidosPrimeraRonda)}
            </div>
            
            <!-- Segunda Ronda -->
            <div class="round-container segunda-ronda">
                <h6 class="round-title">Semifinal</h6>
                <div class="matches-container">
    `;
    
    // Generar partidos de semifinal
    const partidosSemifinal = Math.ceil(partidosPrimeraRonda / 2);
    for (let i = 0; i < partidosSemifinal; i++) {
        html += `
            <div class="match-box partido-futuro" data-match="${i}">
                <div class="team-box team-1">
                    <span class="team-name pendiente">Pareja pendiente<br><small>Esperando oponentes</small></span>
                    <span class="score">-</span>
                </div>
                <div class="team-box team-2">
                    <span class="team-name pendiente">Pareja pendiente<br><small>Esperando oponentes</small></span>
                    <span class="score">-</span>
                </div>
                <div class="match-connector"></div>
            </div>
        `;
    }
    
    html += `
                </div>
            </div>
            
            <!-- Líneas de conexión a final -->
            <div class="connection-lines final-connection">
                ${generarLineasConexion(partidosSemifinal)}
            </div>
            
            <!-- Final -->
            <div class="round-container tercera-ronda">
                <h6 class="round-title">Final</h6>
                <div class="matches-container">
                    <div class="match-box partido-futuro">
                        <div class="team-box team-1">
                            <span class="team-name pendiente">Pareja pendiente<br><small>Esperando oponentes</small></span>
                            <span class="score">-</span>
                        </div>
                        <div class="team-box team-2">
                            <span class="team-name pendiente">Pareja pendiente<br><small>Esperando oponentes</small></span>
                            <span class="score">-</span>
                        </div>
                        <div class="match-connector"></div>
                    </div>
                </div>
            </div>
            
            <!-- Campeón -->
            <div class="champion-container">
                <div class="champion-cup">
                    <i class="fas fa-trophy fa-2x text-warning"></i>
                    <h6 class="mt-2 mb-1">¡Campeones!</h6>
                    <p class="champion-name">Pendiente</p>
                </div>
            </div>
        </div>
    `;
    
    return html;
}

function generarLineasConexion(numPartidos) {
    let html = '';
    for (let i = 0; i < numPartidos; i++) {
        html += `<div class="connection-line" data-from="${i}"></div>`;
    }
    return html;
}

function cancelarSolicitud(solicitudId) {
    if (confirm('¿Estás seguro de que quieres cancelar esta solicitud?')) {
        procesarSolicitud(solicitudId, 'cancelar');
    }
}

function aceptarSolicitud(solicitudId) {
    if (confirm('¿Aceptar la solicitud de pareja?')) {
        procesarSolicitud(solicitudId, 'aceptar');
    }
}

function rechazarSolicitud(solicitudId) {
    if (confirm('¿Rechazar la solicitud de pareja?')) {
        procesarSolicitud(solicitudId, 'rechazar');
    }
}

function procesarSolicitud(solicitudId, accion) {
    const formData = new FormData();
    formData.append('action', accion);
    formData.append('solicitud_id', solicitudId);
    
    fetch('index.php?page=solicitud-pareja', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(accion === 'aceptar' ? '¡Pareja formada exitosamente!' : 
                  accion === 'rechazar' ? 'Solicitud rechazada' : 'Solicitud cancelada');
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        alert('Error al procesar la solicitud');
        console.error('Error:', error);
    });
}
</script>



<?php
require_once 'vista/usuario/layout/footer-usuario.php';
?>
