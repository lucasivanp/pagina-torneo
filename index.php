<?php

require"config.php";
$page = "index";
if(isset($_GET['page'])){
    $page = $_GET['page'];
}
switch($page) {
    case "login":
        include_once "controlador/logincontroller.php";
        $loginController = new LoginController();
        $loginController->index();
        break;
    case "loginauth":
        // Autenticar usuario
        // 
        // Si el usuario existe en la base de datos y la contraseña es correcta, 
        // se crea una sesión con el usuario logueado y se redirige a la página 
        // principal de la aplicación.
        // 
        // Si el usuario no existe o la contraseña es incorrecta, se muestra un 
        // mensaje de error.
        include_once "controlador/logincontroller.php";
        $loginController ::login();
        break;    
        
    case "logout":
        include_once "controlador/logincontroller.php";
        $loginController = new LoginController();
        $loginController->logout();
        break;
    case 'admin': echo "logueado";break;
    default : echo "<a href='".urlsite."?page=login'>Iniciar sesión</a>";
        break;
}

?>
 
