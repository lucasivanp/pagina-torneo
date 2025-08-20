<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar que el usuario sea admin
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header('Location: index.php?page=login');
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - Todo Deportes Saenz Peña</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome para iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Estilos personalizados -->
    <link rel="stylesheet" type="text/css" href="public/Css/general.css">
    
    <style>
        /* Estilos para el sidebar del admin */
        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }
        
        .admin-sidebar {
            width: 250px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            z-index: 1000;
        }
        
        .admin-content {
            flex: 1;
            margin-left: 250px;
            background-color: #f8f9fa;
            min-height: 100vh;
        }
        
        .admin-header {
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
            border-left: 4px solid white;
        }
        
        .sidebar-menu i {
            width: 25px;
            margin-right: 10px;
        }
        
        .admin-user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .admin-user-info img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
        }
        
        @media (max-width: 768px) {
            .admin-sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s;
            }
            
            .admin-sidebar.show {
                transform: translateX(0);
            }
            
            .admin-content {
                margin-left: 0;
            }
            
            .mobile-menu-toggle {
                display: block !important;
            }
        }
        
        .mobile-menu-toggle {
            display: none;
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 1001;
            background: #667eea;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
        }
        
        .badge-menu {
            margin-left: auto;
            background: rgba(255,255,255,0.2);
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 0.75rem;
        }
    </style>
</head>
<body>
    <button class="mobile-menu-toggle" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </button>
    
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <nav class="admin-sidebar" id="adminSidebar">
            <div class="sidebar-header">
                <img src="public/imagenes/logo1.gif" alt="Logo">
                <h5>Panel Admin</h5>
                <small><?php echo htmlspecialchars($_SESSION['usuario'] ?? 'Admin'); ?></small>
            </div>
            
            <ul class="sidebar-menu">
                <li>
                    <a href="index.php?page=admin" class="<?php echo ($_GET['page'] ?? '') == 'admin' ? 'active' : ''; ?>">
                        <i class="fas fa-dashboard"></i> Dashboard
                    </a>
                </li>
                
                <!-- TORNEOS -->
                <li>
                    <a href="index.php?page=admin-torneos" class="<?php echo strpos($_GET['page'] ?? '', 'admin-torneos') === 0 ? 'active' : ''; ?>">
                        <i class="fas fa-trophy"></i> 
                        Torneos
                        <?php
                        // Aquí podrías mostrar contador de torneos activos
                        ?>
                    </a>
                </li>
                
                <!-- USUARIOS -->
                <li>
                    <a href="index.php?page=admin-usuarios" class="<?php echo strpos($_GET['page'] ?? '', 'admin-usuarios') === 0 ? 'active' : ''; ?>">
                        <i class="fas fa-users"></i> Usuarios
                    </a>
                </li>
                
                <!-- INSCRIPCIONES -->
                <li>
                    <a href="index.php?page=admin-inscripciones" class="<?php echo strpos($_GET['page'] ?? '', 'admin-inscripciones') === 0 ? 'active' : ''; ?>">
                        <i class="fas fa-clipboard-list"></i> Inscripciones
                    </a>
                </li>
                

                
                <!-- REPORTES -->
                <li>
                    <a href="index.php?page=admin-reportes" class="<?php echo strpos($_GET['page'] ?? '', 'admin-reportes') === 0 ? 'active' : ''; ?>">
                        <i class="fas fa-chart-bar"></i> Reportes
                    </a>
                </li>
                
                <!-- CONFIGURACIÓN -->
                <li>
                    <a href="index.php?page=admin-configuracion" class="<?php echo strpos($_GET['page'] ?? '', 'admin-configuracion') === 0 ? 'active' : ''; ?>">
                        <i class="fas fa-cog"></i> Configuración
                    </a>
                </li>
                
                <li class="mt-3">
                    <a href="index.php" target="_blank">
                        <i class="fas fa-external-link-alt"></i> Ver Sitio Web
                    </a>
                </li>
                
                <li>
                    <a href="?page=logout" class="text-danger">
                        <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                    </a>
                </li>
            </ul>
        </nav>
        
        <!-- Contenido principal -->
        <div class="admin-content">
            <!-- Header superior -->
            <div class="admin-header">
                <div class="container-fluid">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h4 class="mb-0">
                                <?php
                                // Título dinámico según la página
                                $titulos = [
                                    'admin' => 'Dashboard',
                                    'admin-torneos' => 'Gestión de Torneos',
                                    'admin-torneos-crear' => 'Crear Torneo',
                                    'admin-torneos-editar' => 'Editar Torneo',
                                    'admin-torneos-ver' => 'Detalles del Torneo',
                                    'admin-usuarios' => 'Gestión de Usuarios',
                                    'admin-inscripciones' => 'Gestión de Inscripciones',
                                    'admin-canchas' => 'Gestión de Canchas',
                                    'admin-reportes' => 'Reportes',
                                    'admin-configuracion' => 'Configuración'
                                ];
                                echo $titulos[$_GET['page'] ?? 'admin'] ?? 'Panel de Administración';
                                ?>
                            </h4>
                        </div>
                        <div class="col-md-6 text-end">
                            <div class="admin-user-info justify-content-end">
                                <span>Hola, <strong><?php echo htmlspecialchars($_SESSION['usuario'] ?? 'Admin'); ?></strong></span>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-user-circle"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li><a class="dropdown-item" href="index.php?page=admin-perfil">
                                            <i class="fas fa-user"></i> Mi Perfil
                                        </a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a class="dropdown-item text-danger" href="index.php?page=logout">
                                            <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                                        </a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Contenido de la página -->
            <div class="container-fluid">
                <!-- El contenido específico de cada página se carga aquí -->
