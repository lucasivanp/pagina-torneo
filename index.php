<?php

require_once "config.php";
require_once "middleware/auth.php";

$page = "index";
if(isset($_GET['page']))
    $page = $_GET['page'];

switch($page) {
    case "login":
        include_once "controlador/logincontroller.php";
        $loginController = new LoginController();
        $loginController->index();
        break;
    case "loginauth":
        include_once "controlador/logincontroller.php";
        $loginController = new LoginController();
        $loginController->login();
        break;    
        
    case "logout":
        include_once "controlador/logincontroller.php";
        $loginController = new LoginController();
        $loginController->logout();
        break;
    case "inicio":
        include_once "inicio.php";
        break;
    case "horarios":
        include_once "horarios.php";
        break;
    case "servicios":
        include_once "servicios.php";
        break;
    case "turnos":
        include_once "turnos.php";
        break;
    case "instructores":
        include_once "instructores.php";
        break;
    case "torneos":
        include_once "Torneos.php";
        break;
    case "contacto":
        include_once "contacto.php";
        break;
    case 'admin':
        Auth::requireAdmin();
        // Redirigir directamente al panel de torneos
        header('Location: ' . urlsite . '?page=admin-torneos');
        exit;
        break;
    case 'usuario':
        Auth::requireUser();
        include_once "vista/usuario/dashboard.php";
        break;
    case 'usuario-dashboard':
        Auth::requireUser();
        include_once "vista/usuario/dashboard.php";
        break;
    case 'mi-perfil':
        Auth::requireUser();
        include_once "vista/usuario/perfil.php";
        break;
    case 'torneos-disponibles':
        Auth::requireUser();
        include_once "vista/usuario/torneos-disponibles.php";
        break;
    case 'mis-inscripciones':
        Auth::requireUser();
        include_once "vista/usuario/mis-inscripciones.php";
        break;
    case 'mis-resultados':
        Auth::requireUser();
        include_once "vista/usuario/mis-resultados.php";
        break;
    case 'calendario-torneos':
        Auth::requireUser();
        include_once "vista/usuario/calendario-torneos.php";
        break;
    case 'inscribir-torneo':
        Auth::requireUser();
        include_once "vista/usuario/inscribir-torneo.php";
        break;
    case 'ver-torneo':
        Auth::requireUser();
        include_once "vista/usuario/ver-torneo.php";
        break;
    case 'ver-llaves':
        Auth::requireUser();
        include_once "vista/usuario/ver-llaves.php";
        break;
    case 'procesar-inscripcion':
        include_once "controlador/inscripcioncontroller.php";
        $inscripcionController = new InscripcionController();
        $inscripcionController->procesarInscripcion();
        break;
    case 'buscar-pareja':
        Auth::requireUser();
        include_once "vista/usuario/buscar-pareja.php";
        break;
            case 'mis-parejas':
            Auth::requireUser();
            include_once "vista/usuario/mis-parejas.php";
            break;
        case 'ver-cuadro-torneo':
            Auth::requireUser();
            include_once "vista/usuario/ver-cuadro-torneo.php";
            break;
        case 'obtener-info-torneo':
            Auth::requireUser();
            include_once "controlador/torneocontroller.php";
            $torneoController = new TorneoController();
            $torneoController->obtenerInfoTorneo();
            break;
    case 'solicitud-pareja':
        Auth::requireUser();
        include_once "controlador/solicitudparejacontroller.php";
        // El controlador se ejecuta automáticamente al incluirlo
        break;
        
    case 'verificar-notificaciones':
        Auth::requireUser();
        include_once "controlador/notificacionescontroller.php";
        $controller = new NotificacionesController();
        $controller->verificarNotificaciones();
        break;
    case 'cancelar-inscripcion':
        include_once "controlador/inscripcioncontroller.php";
        $inscripcionController = new InscripcionController();
        $inscripcionController->cancelarInscripcion();
        break;
    case 'actualizar-perfil':
        include_once "controlador/usuariocontroller.php";
        $usuarioController = new UsuarioController();
        $usuarioController->actualizarPerfil();
        break;
    case 'cambiar-password':
        include_once "controlador/usuariocontroller.php";
        $usuarioController = new UsuarioController();
        $usuarioController->cambiarPassword();
        break;
    case 'registro':
        include_once "controlador/registrocontroller.php";
        $registroController = new RegistroController();
        $registroController->registrarUsuario();
        break;
    case 'admin-usuarios':
        include_once "vista/admin/usuarios.php";
        break;
    case 'admin-inscripciones':
        include_once "vista/admin/inscripciones.php";
        break;
    
    // CRUD de Torneos para Admin
    case 'admin-torneos':
        require_once "controlador/torneocontroller.php";
        $torneoController = new TorneoController();
        $torneoController->index();
        break;
    case 'admin-torneos-crear':
        require_once "controlador/torneocontroller.php";
        $torneoController = new TorneoController();
        $torneoController->crear();
        break;
    case 'admin-torneos-guardar':
        require_once "controlador/torneocontroller.php";
        $torneoController = new TorneoController();
        $torneoController->guardar();
        break;
    case 'admin-torneos-editar':
        require_once "controlador/torneocontroller.php";
        $torneoController = new TorneoController();
        $torneoController->editar();
        break;
    case 'admin-torneos-actualizar':
        require_once "controlador/torneocontroller.php";
        $torneoController = new TorneoController();
        $torneoController->actualizar();
        break;
    case 'admin-torneos-eliminar':
        require_once "controlador/torneocontroller.php";
        $torneoController = new TorneoController();
        $torneoController->eliminar();
        break;
    case 'admin-torneos-ver':
        require_once "controlador/torneocontroller.php";
        $torneoController = new TorneoController();
        $torneoController->ver();
        break;
    case 'admin-torneos-exportar':
        require_once "controlador/torneocontroller.php";
        $torneoController = new TorneoController();
        $torneoController->exportarInscripciones();
        break;
    
    case 'admin-canchas':
        include_once "vista/admin/canchas.php";
        break;
    case 'admin-reportes':
        include_once "vista/admin/reportes.php";
        break;
    case 'admin-configuracion':
        include_once "vista/admin/configuracion.php";
        break;
    default : echo "<a href='".urlsite."?page=login'>Iniciar sesion</a>";
}

?>
 
