<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// NO verificar sesión aquí para evitar bucles de redirección
// La verificación se hace en cada vista individual
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Usuario - Todo Deportes Saenz Peña</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome para iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Estilos personalizados -->
    <link rel="stylesheet" type="text/css" href="public/Css/general.css">
    
    <!-- Sistema de Notificaciones en Tiempo Real -->
    <script src="public/js/notificaciones-tiempo-real.js" defer></script>
    
    <style>
        /* Estilos para el sidebar del usuario */
        .user-wrapper {
            display: flex;
            min-height: 100vh;
        }
        
        .user-sidebar {
            width: 250px;
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            z-index: 1000;
        }
        
        .user-content {
            flex: 1;
            margin-left: 250px;
            background-color: #f8f9fa;
            min-height: 100vh;
        }
        
        .user-header {
            background: white;
            padding: 1rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        
        .sidebar-header {
            padding: 1.5rem;
            background: rgba(0,0,0,0.1);
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar-header img {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            border: 3px solid white;
            margin-bottom: 10px;
        }
        
        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .sidebar-menu li {
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar-menu a {
            color: rgba(255,255,255,0.9);
            text-decoration: none;
            padding: 15px 20px;
            display: flex;
            align-items: center;
            transition: all 0.3s;
        }
        
        .sidebar-menu a:hover {
            background: rgba(255,255,255,0.1);
            color: white;
            padding-left: 25px;
        }
        
        .sidebar-menu a.active {
            background: rgba(255,255,255,0.2);
            color: white;
        }
        
        /* Estilos para el badge de notificaciones */
        .sidebar-menu .badge {
            animation: pulse-badge 2s infinite;
        }
        
        @keyframes pulse-badge {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        
        .sidebar-menu i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }
        
        .sidebar-toggle {
            display: none;
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 1001;
            background: #28a745;
            border: none;
            color: white;
            padding: 10px;
            border-radius: 5px;
            font-size: 18px;
        }
        
        @media (max-width: 768px) {
            .user-sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            
            .user-sidebar.show {
                transform: translateX(0);
            }
            
            .user-content {
                margin-left: 0;
            }
            
            .sidebar-toggle {
                display: block;
            }
        }
    </style>
</head>
<body>
    <!-- Botón para mostrar/ocultar sidebar en móviles -->
    <button class="sidebar-toggle" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </button>

    <div class="user-wrapper">
        <!-- Sidebar -->
        <nav class="user-sidebar" id="userSidebar">
            <div class="sidebar-header">
                <img src="public/imagenes/logo1.gif" alt="Logo" class="mb-2">
                <h6 class="mb-0">Panel de Usuario</h6>
                <small><?php echo htmlspecialchars($_SESSION['usuario'] ?? 'Usuario'); ?></small>
            </div>
            
            <ul class="sidebar-menu">
                <li>
                    <a href="<?php echo urlsite; ?>?page=usuario-dashboard" class="<?php echo ($_GET['page'] ?? '') == 'usuario-dashboard' ? 'active' : ''; ?>">
                        <i class="fas fa-tachometer-alt"></i>
                        Dashboard
                    </a>
                </li>
                <li>
                    <a href="<?php echo urlsite; ?>?page=torneos-disponibles" class="<?php echo ($_GET['page'] ?? '') == 'torneos-disponibles' ? 'active' : ''; ?>">
                        <i class="fas fa-trophy"></i>
                        Torneos Disponibles
                    </a>
                </li>
                <li>
                    <a href="<?php echo urlsite; ?>?page=mis-inscripciones" class="<?php echo ($_GET['page'] ?? '') == 'mis-inscripciones' ? 'active' : ''; ?>">
                        <i class="fas fa-clipboard-list"></i>
                        Mis Inscripciones
                    </a>
                </li>
                <li>
                    <a href="<?php echo urlsite; ?>?page=mis-parejas" class="<?php echo ($_GET['page'] ?? '') == 'mis-parejas' ? 'active' : ''; ?>">
                        <i class="fas fa-user-friends"></i>
                        Mis Parejas
                        <?php if (isset($total_solicitudes) && $total_solicitudes > 0): ?>
                        <span class="badge bg-danger ms-2" style="font-size: 0.7rem;"><?php echo $total_solicitudes; ?></span>
                        <?php endif; ?>
                    </a>
                </li>
                <li>
                    <a href="<?php echo urlsite; ?>?page=inscribir-torneo" class="<?php echo ($_GET['page'] ?? '') == 'inscribir-torneo' ? 'active' : ''; ?>">
                        <i class="fas fa-user-plus"></i>
                        Inscribirse
                    </a>
                </li>
                <li>
                    <a href="<?php echo urlsite; ?>?page=mis-resultados" class="<?php echo ($_GET['page'] ?? '') == 'mis-resultados' ? 'active' : ''; ?>">
                        <i class="fas fa-medal"></i>
                        Mis Resultados
                    </a>
                </li>
                <li>
                    <a href="<?php echo urlsite; ?>?page=mi-perfil" class="<?php echo ($_GET['page'] ?? '') == 'mi-perfil' ? 'active' : ''; ?>">
                        <i class="fas fa-user-edit"></i>
                        Mi Perfil
                    </a>
                </li>

                <li>
                    <a href="<?php echo urlsite; ?>?page=logout" class="text-warning">
                        <i class="fas fa-sign-out-alt"></i>
                        Cerrar Sesión
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Contenido principal -->
        <div class="user-content">
            <!-- Sistema de Notificaciones Push -->
            <?php include_once 'vista/usuario/layout/notificaciones-push.php'; ?>
            <!-- Sistema de Notificaciones -->
            <?php include_once 'vista/usuario/layout/notificaciones.php'; ?>
            
            <div class="user-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-0">
                            <?php
                            $page = $_GET['page'] ?? 'usuario-dashboard';
                            $titles = [
                                'usuario-dashboard' => 'Dashboard',
                                'torneos-disponibles' => 'Torneos Disponibles',
                                'mis-inscripciones' => 'Mis Inscripciones',
                                'mis-parejas' => 'Mis Parejas',
                                'ver-cuadro-torneo' => 'Cuadro del Torneo',
                                'inscribir-torneo' => 'Inscribirse al Torneo',
                                'mis-resultados' => 'Mis Resultados',
                                'mi-perfil' => 'Mi Perfil'
                            ];
                            echo $titles[$page] ?? 'Panel de Usuario';
                            ?>
                        </h4>
                        <p class="text-muted mb-0">Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario'] ?? 'Usuario'); ?></p>
                    </div>
                    <div class="dropdown">
                        <button class="btn btn-outline-success dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown">
                            <i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['usuario'] ?? 'Usuario'); ?>
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?php echo urlsite; ?>?page=mi-perfil"><i class="fas fa-user-edit"></i> Editar Perfil</a></li>
                            <li><a class="dropdown-item" href="<?php echo urlsite; ?>?page=logout"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- Contenido de la página -->
            <div class="container-fluid">
                <!-- El contenido específico de cada página se carga aquí -->
