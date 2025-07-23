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

    <link rel="stylesheet" type="text/css" href="public/Css/general.css">
    <link rel="stylesheet" type="text/css" href="public/Css/instructores.css">
    <link rel="stylesheet" type="text/css" href="public/Css/menu.css">
</head>


<body>
    <?php include 'vista/admin/layout/header.php'; ?>
    <section id="seccionPrincipal">
        <div class="contenedor">
            <div class="Divisorinstructores">
                <h1>Instructores</h1>
                <p>Aquí puedes presentar información sobre los instructores de tu complejo deportivo.</p>
                <p>Conoce a nuestros instructores y sus habilidades:</p>
                <div class="imagentitulo">
                    <ul class="instructores-lista">
                        <li class="instructor">
                            <img class="imagen-pequena" src="public/imagenes/carlosp.jfif" alt="carlosp">
                            <h2>Carlos Pozzoni</h2>
                            <p>Habilidades:
                                <ul>
                                    <li>Clases para principiantes</li>
                                    <li>Entrenamiento de alto rendimiento</li>
                                    <li>Estrategias avanzadas de pádel</li>
                                </ul>
                            </p>
                        </li>
                        <li class="instructor">
                            <img class="imagen-pequena" src="public/imagenes/gustavo_prato2.jfif" alt="gustavo_prato">
                            <h2>Gustavo Pratto</h2>
                            <p>Habilidades:
                                <ul>
                                    <li>Técnicas de golpeo</li>
                                    <li>Desarrollo de la resistencia física</li>
                                    <li>Coaching personalizado</li>
                                </ul>
                            </p>
                        </li>
                        <!-- Agrega más instructores y sus habilidades aquí -->
                    </ul>
                </div>
            </div>
        </div>
    </section>
    
    <?php include 'vista/admin/layout/footer.php'; ?>
</body>
</html>
