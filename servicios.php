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
    <link rel="stylesheet" type="text/css" href="public/Css/servicios.css">
    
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
            <h1>Nuestros Servicios</h1>
            <p>En nuestro complejo deportivo, ofrecemos una variedad de servicios para satisfacer las necesidades de nuestros clientes. Desde canchas de pádel hasta clases con instructores profesionales, estamos aquí para brindarte la mejor experiencia deportiva.</p>
            
            <!-- Servicios Destacados -->
            <div class="servicios-destacados">
                <div class="servicio-card servicio-destacado">
                    <i class="fas fa-table-tennis"></i>
                    <h3>Canchas de Pádel</h3>
                    <p>Canchas de primera calidad con superficie profesional y equipamiento completo para disfrutar del pádel al máximo.</p>
                    <div class="servicio-precio">$3600 por hora</div>
                    <a href="#" class="btn-servicio" onclick="mostrarModalAutenticacion('Reservar Cancha de Pádel')">Reservar Cancha</a>
                </div>

                <div class="servicio-card">
                    <i class="fas fa-chalkboard-teacher"></i>
                    <h3>Clases con Instructores</h3>
                    <p>Aprende pádel con instructores certificados y profesionales. Clases individuales y grupales para todos los niveles.</p>
                    <div class="servicio-precio">$4000 por sesión</div>
                    <a href="#" class="btn-servicio" onclick="mostrarModalAutenticacion('Agendar Clase con Instructor')">Agendar Clase</a>
                </div>

                <div class="servicio-card">
                    <i class="fas fa-trophy"></i>
                    <h3>Organización de Torneos</h3>
                    <p>Organizamos torneos regulares para todos los niveles. Participa en competencias emocionantes y gana premios.</p>
                    <div class="servicio-precio">Consultar</div>
                    <a href="#" class="btn-servicio" onclick="mostrarModalAutenticacion('Ver Torneos Disponibles')">Ver Torneos</a>
                </div>
            </div>

            <!-- Tabla de Precios -->
            <div class="Divisorservicios">
                <h1>Tarifas y Precios</h1>
                <p>Explora nuestros servicios y descubre todo lo que tenemos para ofrecerte:</p>
                
                <table>
                    <tr>
                        <th>Servicio</th>
                        <th>Precio</th>
                        <th>Duración</th>
                    </tr>
                    <tr>
                        <td><i class="fas fa-table-tennis"></i> Cancha de pádel</td>
                        <td>$3600</td>
                        <td>Por hora</td>
                    </tr>
                    <tr>
                        <td><i class="fas fa-chalkboard-teacher"></i> Clases con instructores</td>
                        <td>$4000</td>
                        <td>Por sesión</td>
                    </tr>
                    <tr>
                        <td><i class="fas fa-users"></i> Clases grupales</td>
                        <td>$3000</td>
                        <td>Por persona/sesión</td>
                    </tr>
                    <tr>
                        <td><i class="fas fa-trophy"></i> Participación en torneos</td>
                        <td>$2000</td>
                        <td>Por torneo</td>
                    </tr>
                    <tr>
                        <td><i class="fas fa-shopping-bag"></i> Alquiler de equipamiento</td>
                        <td>$800</td>
                        <td>Por sesión</td>
                    </tr>
                </table>
            </div>

            <!-- Horarios de Atención -->
            <div class="horarios-servicios">
                <h3><i class="fas fa-clock"></i> Horarios de Atención</h3>
                <ul>
                    <li>
                        <span class="dia">Lunes a Viernes</span>
                        <span class="hora">14:00 - 00:00 HS</span>
                    </li>
                    <li>
                        <span class="dia">Sábados</span>
                        <span class="hora">17:00 - 22:00 HS</span>
                    </li>
                    <li>
                        <span class="dia">Domingos</span>
                        <span class="hora">17:00 - 22:00 HS</span>
                    </li>
                    <li>
                        <span class="dia">Feriados</span>
                        <span class="hora">17:00 - 22:00 HS</span>
                    </li>
                </ul>
            </div>

            <!-- Información Adicional -->
            <div class="info-adicional">
                <h2><i class="fas fa-star"></i> ¿Por qué elegirnos?</h2>
                <p>Contamos con más de 10 años de experiencia en el mundo del pádel, ofreciendo servicios de calidad y atención personalizada a todos nuestros clientes.</p>
                <p>Nuestras instalaciones están diseñadas para brindar la mejor experiencia deportiva, con canchas profesionales, equipamiento de primera calidad y un ambiente familiar y acogedor.</p>
            </div>

            <!-- Servicios Adicionales -->
            <div class="Divisorservicios">
                <h1>Servicios Adicionales</h1>
                <p>Además de nuestras canchas y clases, ofrecemos servicios complementarios para completar tu experiencia:</p>
                
                <div class="servicios-destacados">
                    <div class="servicio-card">
                        <i class="fas fa-tshirt"></i>
                        <h3>Tienda Deportiva</h3>
                        <p>Equipamiento, ropa deportiva y accesorios de pádel de las mejores marcas.</p>
                        <a href="#" class="btn-servicio" onclick="mostrarModalAutenticacion('Ver Productos de la Tienda')">Ver Productos</a>
                    </div>

                    <div class="servicio-card">
                        <i class="fas fa-coffee"></i>
                        <h3>Bar y Cafetería</h3>
                        <p>Refrigerios y bebidas para recuperar energías después de tu partido.</p>
                        <a href="#" class="btn-servicio" onclick="mostrarModalAutenticacion('Ver Menú del Bar')">Ver Menú</a>
                    </div>

                    <div class="servicio-card">
                        <i class="fas fa-car"></i>
                        <h3>Estacionamiento</h3>
                        <p>Estacionamiento gratuito y seguro para todos nuestros clientes.</p>
                        <a href="#" class="btn-servicio" onclick="mostrarModalAutenticacion('Información de Estacionamiento')">Información</a>
                    </div>
                </div>
            </div>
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
            if (accion.includes('Reservar')) {
                mensaje.innerHTML = `Para <strong>${accion}</strong> necesitas tener una cuenta en nuestro sistema.`;
            } else if (accion.includes('Agendar')) {
                mensaje.innerHTML = `Para <strong>${accion}</strong> necesitas tener una cuenta en nuestro sistema.`;
            } else if (accion.includes('Ver Torneos')) {
                mensaje.innerHTML = `Para <strong>${accion}</strong> necesitas tener una cuenta en nuestro sistema.`;
            } else if (accion.includes('Ver Productos')) {
                mensaje.innerHTML = `Para <strong>${accion}</strong> necesitas tener una cuenta en nuestro sistema.`;
            } else if (accion.includes('Ver Menú')) {
                mensaje.innerHTML = `Para <strong>${accion}</strong> necesitas tener una cuenta en nuestro sistema.`;
            } else if (accion.includes('Información')) {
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
