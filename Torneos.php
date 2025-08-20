<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0">
    <meta name="author" content="Lucas Ivan Peñalver">
    <meta name=" description" content="Pagina web complejo deportivo">
    <meta name="robots" content="index,follow" />
    <title>Todo Deportes Saenz Peña</title>
    <link rel="shortcut icon" href="public/imagenes/logo1.gif" type="image/x-icon">

    <link href="https://fonts.googleapis.com/css2?family=Agbalumo&display=swap" rel="stylesheet">
    <!--iconos-->
    <script src="https://kit.fontawesome.com/bca6a46d3b.js" crossorigin="anonymous"></script>

    <link rel="stylesheet" type="text/css" href="public/Css/general.css">
    <link rel="stylesheet" type="text/css" href="public/Css/torneos.css">
    
    <style>
        /* Estilos para el modal de autenticación */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 10000;
            backdrop-filter: blur(5px);
        }

        .modal-content {
            background: white;
            padding: 40px;
            border-radius: 20px;
            text-align: center;
            max-width: 500px;
            width: 90%;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: modalSlideIn 0.3s ease-out;
        }

        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(-50px) scale(0.9);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .modal-icon {
            font-size: 4rem;
            color: #1e3c72;
            margin-bottom: 20px;
        }

        .modal-title {
            color: #1e3c72;
            font-size: 1.8rem;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .modal-message {
            color: #455a84;
            font-size: 1.1rem;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        .modal-actions {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .modal-btn {
            padding: 12px 30px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .modal-btn-primary {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
        }

        .modal-btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(30, 60, 114, 0.4);
            color: white;
            text-decoration: none;
        }

        .modal-btn-secondary {
            background: rgba(30, 60, 114, 0.1);
            color: #1e3c72;
            border: 2px solid #1e3c72;
        }

        .modal-btn-secondary:hover {
            background: #1e3c72;
            color: white;
            text-decoration: none;
        }

        .modal-close {
            position: absolute;
            top: 15px;
            right: 20px;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: #6c757d;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .modal-close:hover {
            color: #1e3c72;
        }

        @media (max-width: 768px) {
            .modal-content {
                padding: 30px 20px;
                margin: 20px;
            }
            
            .modal-actions {
                flex-direction: column;
            }
            
            .modal-btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>

<body>
    <?php include 'vista/admin/layout/header.php'; ?>

    <section id="seccionPrincipal">
        <div class="contenedor">
            <h1>Torneos de Pádel</h1>
            <p class="descripcion">Explora y participa en emocionantes torneos de pádel.</p>
    
            <div class="info-torneo">
                <div class="info-torneo-card">
                    <i class="fas fa-trophy"></i>
                    <h2>Próximos Torneos</h2>
                    <p>Aquí encontrarás información sobre los próximos torneos de pádel, fechas, reglas y cómo inscribirte.</p>
                    <a href="#torneos-disponibles" class="btn-torneo">Ver Torneos</a>
                </div>
    
                <div class="info-torneo-card">
                    <i class="fas fa-clipboard"></i>
                    <h2>Creación de Torneos</h2>
                    <p>¿Quieres organizar tu propio torneo de pádel? Aprende cómo crear y gestionar un torneo desde cero.</p>
                    <a href="#" class="btn-torneo" onclick="mostrarModalAutenticacion('Crear Torneo')">Crear Torneo</a>
                </div>
            </div>

            <!-- Sección de Torneos Disponibles -->
            <div class="torneos-disponibles" id="torneos-disponibles">
                <h2>Torneos Disponibles</h2>
                
                <div class="torneos-grid">
                    <!-- Torneo 1 -->
                    <div class="torneo-card">
                        <div class="torneo-header">
                            <i class="fas fa-trophy"></i>
                            <h3>Torneo de Verano 2024</h3>
                        </div>
                        
                        <span class="torneo-estado estado-activo">Inscripciones Abiertas</span>
                        
                        <div class="torneo-info">
                            <p><i class="fas fa-calendar"></i> <strong>Fecha:</strong> 15 de Diciembre, 2024</p>
                            <p><i class="fas fa-clock"></i> <strong>Hora:</strong> 18:00 HS</p>
                            <p><i class="fas fa-users"></i> <strong>Categoría:</strong> Mixto - Todos los niveles</p>
                            <p><i class="fas fa-map-marker-alt"></i> <strong>Lugar:</strong> Canchas Centrales</p>
                            <p><i class="fas fa-coins"></i> <strong>Premio:</strong> $50,000</p>
                        </div>
                        
                        <div class="torneo-actions">
                            <a href="#" class="btn-inscribirse" onclick="mostrarModalAutenticacion('Torneo de Verano 2024')">
                                <i class="fas fa-user-plus"></i> Inscribirse
                            </a>
                            <a href="#" class="btn-ver-detalles" onclick="mostrarModalAutenticacion('Ver Detalles del Torneo')">
                                <i class="fas fa-info-circle"></i> Ver Detalles
                            </a>
                        </div>
                    </div>

                    <!-- Torneo 2 -->
                    <div class="torneo-card">
                        <div class="torneo-header">
                            <i class="fas fa-medal"></i>
                            <h3>Liga de Invierno</h3>
                        </div>
                        
                        <span class="torneo-estado estado-proximo">Próximamente</span>
                        
                        <div class="torneo-info">
                            <p><i class="fas fa-calendar"></i> <strong>Fecha:</strong> 20 de Enero, 2025</p>
                            <p><i class="fas fa-clock"></i> <strong>Hora:</strong> 19:00 HS</p>
                            <p><i class="fas fa-users"></i> <strong>Categoría:</strong> Masculino - Intermedio</p>
                            <p><i class="fas fa-map-marker-alt"></i> <strong>Lugar:</strong> Canchas Premium</p>
                            <p><i class="fas fa-coins"></i> <strong>Premio:</strong> $35,000</p>
                        </div>
                        
                        <div class="torneo-actions">
                            <a href="#" class="btn-inscribirse" onclick="mostrarModalAutenticacion('Liga de Invierno')">
                                <i class="fas fa-user-plus"></i> Inscribirse
                            </a>
                            <a href="#" class="btn-ver-detalles" onclick="mostrarModalAutenticacion('Ver Detalles de la Liga')">
                                <i class="fas fa-info-circle"></i> Ver Detalles
                            </a>
                        </div>
                    </div>

                    <!-- Torneo 3 -->
                    <div class="torneo-card">
                        <div class="torneo-header">
                            <i class="fas fa-star"></i>
                            <h3>Championship Profesional</h3>
                        </div>
                        
                        <span class="torneo-estado estado-activo">Inscripciones Abiertas</span>
                        
                        <div class="torneo-info">
                            <p><i class="fas fa-calendar"></i> <strong>Fecha:</strong> 10 de Febrero, 2025</p>
                            <p><i class="fas fa-clock"></i> <strong>Hora:</strong> 20:00 HS</p>
                            <p><i class="fas fa-users"></i> <strong>Categoría:</strong> Profesional - Elite</p>
                            <p><i class="fas fa-map-marker-alt"></i> <strong>Lugar:</strong> Estadio Principal</p>
                            <p><i class="fas fa-coins"></i> <strong>Premio:</strong> $100,000</p>
                        </div>
                        
                        <div class="torneo-actions">
                            <a href="#" class="btn-inscribirse" onclick="mostrarModalAutenticacion('Championship Profesional')">
                                <i class="fas fa-user-plus"></i> Inscribirse
                            </a>
                            <a href="#" class="btn-ver-detalles" onclick="mostrarModalAutenticacion('Ver Detalles del Championship')">
                                <i class="fas fa-info-circle"></i> Ver Detalles
                            </a>
                        </div>
                    </div>
                </div>
            </div>
    
            <section class="video-section">
                <video width="100%" autoplay loop preload="auto" controls>
                    <source src="public/imagenes/sportmadness _ Eventos deportivos que se convierten en experiencias.mp4" type="video/mp4">
                </video>
            </section>
    
            <section class="reglas-section">
                <h2>Reglas y Disputas</h2>
                <p>Conoce las reglas fundamentales del pádel y cómo resolver disputas de manera justa y equitativa durante los torneos.</p>
            </section>
        </div>
    </section>

    <!-- Modal de Autenticación -->
    <div class="modal-overlay" id="modalAutenticacion">
        <div class="modal-content">
            <button class="modal-close" onclick="cerrarModal()">&times;</button>
            
            <div class="modal-icon">
                <i class="fas fa-lock"></i>
            </div>
            
            <h3 class="modal-title">Acceso Requerido</h3>
            
            <p class="modal-message" id="modalMensaje">
                Para acceder a esta funcionalidad necesitas tener una cuenta en nuestro sistema.
            </p>
            
            <div class="modal-actions">
                <a href="index.php?page=login" class="modal-btn modal-btn-primary">
                    <i class="fas fa-sign-in-alt"></i>
                    Iniciar Sesión
                </a>
                
                <a href="index.php?page=registro" class="modal-btn modal-btn-secondary">
                    <i class="fas fa-user-plus"></i>
                    Crear Cuenta
                </a>
            </div>
        </div>
    </div>

    <?php include 'vista/admin/layout/footer.php'; ?>

    <!-- Script para manejar el modal de autenticación -->
    <script>
        function mostrarModalAutenticacion(accion) {
            const modal = document.getElementById('modalAutenticacion');
            const mensaje = document.getElementById('modalMensaje');
            
            // Personalizar el mensaje según la acción
            if (accion.includes('Inscribirse')) {
                mensaje.innerHTML = `Para inscribirte en <strong>"${accion}"</strong> necesitas tener una cuenta en nuestro sistema.`;
            } else if (accion.includes('Crear Torneo')) {
                mensaje.innerHTML = `Para <strong>${accion}</strong> necesitas tener una cuenta de administrador en nuestro sistema.`;
            } else if (accion.includes('Ver Detalles')) {
                mensaje.innerHTML = `Para <strong>${accion}</strong> necesitas tener una cuenta en nuestro sistema.`;
            } else {
                mensaje.innerHTML = `Para acceder a <strong>"${accion}"</strong> necesitas tener una cuenta en nuestro sistema.`;
            }
            
            modal.style.display = 'flex';
            
            // Prevenir scroll del body
            document.body.style.overflow = 'hidden';
        }

        function cerrarModal() {
            const modal = document.getElementById('modalAutenticacion');
            modal.style.display = 'none';
            
            // Restaurar scroll del body
            document.body.style.overflow = 'auto';
        }

        // Cerrar modal al hacer clic fuera de él
        document.getElementById('modalAutenticacion').addEventListener('click', function(e) {
            if (e.target === this) {
                cerrarModal();
            }
        });

        // Cerrar modal con la tecla Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                cerrarModal();
            }
        });

        // Verificar si el usuario está logueado (para futuras implementaciones)
        <?php if (isset($_SESSION['login']) && $_SESSION['login']): ?>
            // Usuario logueado - aquí podrías implementar lógica diferente
            console.log('Usuario logueado como: <?php echo $_SESSION['usuario']; ?>');
        <?php else: ?>
            // Usuario no logueado - mostrar modal para todas las acciones
            console.log('Usuario no logueado');
        <?php endif; ?>
    </script>
</body>

</html>