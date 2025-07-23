<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale-1.0">
    <meta name="author" content="Lucas Ivan Peñalver">
    <meta name=" description" content="Pagina web complejo deportivo">
    <meta name="robots" content="index,follow" />
    <title>Todo Deportes Saenz Peña</title>
    <link rel="shortcut icon" href="imagenes/logo1.gif" type="image/x-icon">

  
    <link href="https://fonts.googleapis.com/css2?family=Agbalumo&display=swap" rel="stylesheet">
    <!--iconos-->
    <script src="https://kit.fontawesome.com/bca6a46d3b.js" crossorigin="anonymous"></script>

    <link rel="stylesheet" type="text/css" href="Css/general.css">
    <link rel="stylesheet" type="text/css" href="Css/torneos.css">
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
                    <a href="#" class="btn-torneo">Ver Torneos</a>
                </div>
    
                <div class="info-torneo-card">
                    <i class="fas fa-clipboard"></i>
                    <h2>Creación de Torneos</h2>
                    <p>¿Quieres organizar tu propio torneo de pádel? Aprende cómo crear y gestionar un torneo desde cero.</p>
                    <a href="#" class="btn-torneo">Crear Torneo</a>
                </div>
            </div>
    
            <section class="video-section">
                <video width="100%" autoplay loop preload="auto" controls>
                    <source src="imagenes/sportmadness _ Eventos deportivos que se convierten en experiencias.mp4" type="video/mp4">
                </video>
            </section>
    
            <section class="reglas-section">
                <h2>Reglas y Disputas</h2>
                <p>Conoce las reglas fundamentales del pádel y cómo resolver disputas de manera justa y equitativa durante los torneos.</p>
            </section>
        </div>
    </section>
   


    <?php include 'vista/admin/layout/footer.php'; ?>

</body>

</html>