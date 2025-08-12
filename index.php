<?php
session_start();

// Sistema de routing para el área del usuario
if (isset($_GET['page'])) {
    $page = $_GET['page'];
    $userPages = [
        'dashboard' => 'vista/usuario/dashboard.php',
        'torneos-disponibles' => 'vista/usuario/torneos-disponibles.php',
        'mis-inscripciones' => 'vista/usuario/mis-inscripciones.php',
        'mis-resultados' => 'vista/usuario/mis-resultados.php',
        'calendario-torneos' => 'vista/usuario/calendario-torneos.php',
        'mi-perfil' => 'vista/usuario/perfil.php',
        'inscribir-torneo' => 'vista/usuario/inscribir-torneo.php'
    ];
    
    // Si es una página del usuario y existe el archivo, incluirla
    if (array_key_exists($page, $userPages)) {
        // Verificar si el usuario está logueado para acceder al área del usuario
        if (!isset($_SESSION['usuario'])) {
            header("Location: login.php");
            exit();
        }
        
        // Incluir la página solicitada si existe
        if (file_exists($userPages[$page])) {
            include $userPages[$page];
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Lucas Ivan Peñalver">
    <meta name="description" content="Complejo deportivo de pádel en Saenz Peña. Canchas de primera calidad, instructores profesionales, torneos y clases para todos los niveles.">
    <meta name="keywords" content="pádel, canchas, torneos, instructores, Saenz Peña, deportes, clases de pádel">
    <meta name="robots" content="index, follow">
    
    <title>Todo Deportes Saenz Peña | Centro de Pádel</title>
    
    <!-- Favicon -->
    <link rel="shortcut icon" href="imagenes/logo1.gif" type="image/x-icon">
    <link rel="apple-touch-icon" href="imagenes/logo1.gif">
    
    <!-- Fuentes -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Agbalumo&display=swap" rel="stylesheet">
    
    <!-- Iconos -->
    <script src="https://kit.fontawesome.com/bca6a46d3b.js" crossorigin="anonymous"></script>
    
    <!-- Estilos -->
    <link rel="stylesheet" href="Css/menu.css">
    <link rel="stylesheet" href="Css/general.css">
    <link rel="stylesheet" href="Css/seccionServicios.css">
</head>
<body>
    <?php include 'vista/admin/layout/header.php'; ?>
    <main>
        <!-- Sección de Servicios -->
        <section id="seccionServicios" aria-label="Nuestros servicios">
            <div class="contenedor">
                <article class="servicio1">
                    <h2>TORNEOS</h2>
                    <p>Nuestro equipo multidisciplinario analiza cada detalle para que los torneos sean del mayor agrado, por eso damos las mejores instalaciones y estamos atentos a cada detalle y sugerencia de los jugadores.</p>
                    <a href="Torneos.php" class="btn-primario">Ver Más</a>
                </article>

                <article class="servicio2">
                    <h2>Horarios</h2>
                    <p>En nuestro club de pádel, nos esforzamos por ofrecer flexibilidad para acomodar las agendas de todos los jugadores.</p>
                    <div class="horarios">
                        <p>Lunes a Viernes: <time>14:00</time> a <time>00:00</time> HS</p>
                        <p>Sábados y Domingos: <time>17:00</time> a <time>22:00</time> HS</p>
                    </div>
                    <a href="horarios.php" class="btn-primario">Ver Más</a>
                </article>

                <article class="servicio3">
                    <h2>Instructores</h2>
                    <p>Contamos con un equipo de instructores altamente calificados que están disponibles para ayudarte a mejorar tus habilidades en el pádel. Nuestros instructores tienen amplia experiencia y ofrecen clases tanto para principiantes como para jugadores más experimentados.</p>
                    <a href="servicios.php" class="btn-primario">Ver Más</a>
                </article>

                <article class="servicio4">
                    <h2>Instalaciones</h2>
                    <p>Nuestras instalaciones de pádel son de primera clase, diseñadas para brindar la mejor experiencia a nuestros jugadores. Contamos con un total de 5 pistas de pádel de última generación, todas ellas equipadas con iluminación LED para jugar de día y de noche.</p>
                    <a href="contacto.php" class="btn-primario">Ver Más</a>
                </article>
            </div>
        </section>
    </main>

    <?php include 'vista/admin/layout/footer.php'; ?>
    <!-- Scripts -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const menuToggle = document.querySelector(".menu-toggle");
            const menu = document.querySelector(".menu");
            
            menuToggle.addEventListener("click", function() {
                const isExpanded = menu.classList.contains("activo");
                menuToggle.setAttribute("aria-expanded", !isExpanded);
                menu.classList.toggle("activo");
                menu.style.display = isExpanded ? "none" : "flex";
            });
        });
    </script>
</body>
</html>