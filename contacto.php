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
    <link rel="stylesheet" type="text/css" href="public/Css/menu.css">
</head>


<body>
    <?php include 'vista/admin/layout/header.php'; ?>

    
    <section id="seccionPrincipal">
        <div class="contenedor">
            <div class="DivisorContacto">
        <h1>Contacto</h1>
        <p>¿Quieres más información?<br>
            Escríbenos y nos pondremos en contacto contigo cuanto antes.</p>

        <!--formulario de contacto -->
        <form action="enviar_correo.php" method="post">
            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" required><br>
        
            <label for="email">Correo electrónico:</label>
            <input type="email" id="email" name="email" required><br>
        
            <label for="mensaje">Mensaje:</label>
            <textarea id="mensaje" name="mensaje" rows="4" required></textarea><br>
        
            <input type="submit" value="Enviar">
        </form>
        
    </section>
    <?php include 'vista/admin/layout/footer.php'; ?>
</body>
</html>
