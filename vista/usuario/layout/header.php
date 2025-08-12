<?php
session_start();

// Verificar si el usuario está logueado
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

// Obtener el nombre del usuario
$nombreUsuario = $_SESSION['usuario'] ?? 'Usuario';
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
    
    <style>
        /* Estilos personalizados para el header del usuario */
        .navbar-usuario {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .navbar-usuario .navbar-brand {
            color: white !important;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .navbar-usuario .navbar-brand img {
            border-radius: 50%;
            border: 2px solid white;
        }
        
        .navbar-usuario .nav-link {
            color: rgba(255,255,255,0.9) !important;
            transition: all 0.3s ease;
            padding: 8px 15px !important;
            margin: 0 5px;
            border-radius: 5px;
        }
        
        .navbar-usuario .nav-link:hover {
            background-color: rgba(255,255,255,0.2);
            color: white !important;
            transform: translateY(-2px);
        }
        
        .navbar-usuario .nav-link.active {
            background-color: rgba(255,255,255,0.25);
            color: white !important;
        }
        
        .navbar-usuario .nav-link i {
            margin-right: 5px;
        }
        
        .usuario-info {
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
            padding: 5px 15px;
            background-color: rgba(255,255,255,0.1);
            border-radius: 20px;
        }
        
        .usuario-avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background-color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #667eea;
            font-weight: bold;
        }
        
        .btn-logout {
            background-color: rgba(255,255,255,0.2);
            color: white !important;
            border: 1px solid rgba(255,255,255,0.3);
            transition: all 0.3s ease;
        }
        
        .btn-logout:hover {
            background-color: #dc3545;
            border-color: #dc3545;
            transform: translateY(-2px);
        }
        
        @media (max-width: 991px) {
            .usuario-info {
                margin: 10px 0;
            }
            
            .navbar-usuario .nav-link {
                margin: 2px 0;
            }
        }
    </style>
</head>
<body>
    <!-- Header de navegación para el usuario -->
    <nav class="navbar navbar-expand-lg navbar-usuario sticky-top">
        <div class="container-fluid">
            <!-- Logo y nombre del sitio -->
            <a class="navbar-brand" href="index.php?page=dashboard">
                <img src="public/imagenes/logo1.gif" alt="Logo" width="40" height="40">
                <span>Panel de Usuario</span>
            </a>
            
            <!-- Botón para móviles -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarUsuario" 
                    aria-controls="navbarUsuario" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <!-- Menú de navegación -->
            <div class="collapse navbar-collapse" id="navbarUsuario">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($_GET['page'] ?? '') == 'dashboard' ? 'active' : ''; ?>" 
                           href="index.php?page=dashboard">
                            <i class="fas fa-home"></i> Inicio
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($_GET['page'] ?? '') == 'torneos-disponibles' ? 'active' : ''; ?>" 
                           href="index.php?page=torneos-disponibles">
                            <i class="fas fa-trophy"></i> Torneos Disponibles
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($_GET['page'] ?? '') == 'mis-inscripciones' ? 'active' : ''; ?>" 
                           href="index.php?page=mis-inscripciones">
                            <i class="fas fa-clipboard-list"></i> Mis Inscripciones
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($_GET['page'] ?? '') == 'mis-resultados' ? 'active' : ''; ?>" 
                           href="index.php?page=mis-resultados">
                            <i class="fas fa-medal"></i> Mis Resultados
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($_GET['page'] ?? '') == 'calendario-torneos' ? 'active' : ''; ?>" 
                           href="index.php?page=calendario-torneos">
                            <i class="fas fa-calendar-alt"></i> Calendario
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($_GET['page'] ?? '') == 'mi-perfil' ? 'active' : ''; ?>" 
                           href="index.php?page=mi-perfil">
                            <i class="fas fa-user-cog"></i> Mi Perfil
                        </a>
                    </li>
                </ul>
                
                <!-- Información del usuario y logout -->
                <div class="d-flex align-items-center">
                    <div class="usuario-info me-3">
                        <div class="usuario-avatar">
                            <?php echo strtoupper(substr($nombreUsuario, 0, 1)); ?>
                        </div>
                        <span class="fw-bold"><?php echo htmlspecialchars($nombreUsuario); ?></span>
                    </div>
                    <form method="post" action="controlador/logout.php" class="m-0">
                        <button type="submit" class="btn btn-logout btn-sm">
                            <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>
    
    <!-- Contenedor principal -->
    <main class="py-4">
        <div class="container-fluid">