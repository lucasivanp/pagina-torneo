<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0">
    <meta name="author" content="Lucas Ivan Peñalver">
    <meta name="description" content="Pagina web complejo deportivo">
    <meta name="robots" content="index,follow" />
    <title>Todo Deportes Saenz Peña</title>
    <link rel="shortcut icon" href="imagenes/logo1.gif" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Agbalumo&display=swap" rel="stylesheet">
    <!--iconos-->
    <script src="https://kit.fontawesome.com/bca6a46d3b.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" type="text/css" href="public/Css/general.css">
    <link rel="stylesheet" type="text/css" href="public/Css/formularios.css">
    <link rel="stylesheet" type="text/css" href="public/Css/menu.css">

</head>
<body>
    <?php include 'vista/admin/layout/header.php'; ?>

    <!-- Contenido Principal -->
    <main>
        <section id="seccionPrincipal">
            <div class="formularios">
                <div class="horarios-container">
                    <h1>Horarios</h1>
                    <p>Las horas de las pistas de pádel son:</p>
                    
                    <!-- Tabla con clase personalizada -->
                    <div class="tabla-contenedor">
                        <table class="tabla-custom">
                            <thead>
                                <tr>
                                    <th>Día</th>
                                    <th>Horarios</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td rowspan="10">Lunes a Viernes</td>
                                    <td>14:00 HS - 15:00 HS</td>
                                </tr>
                                <tr>
                                    <td>15:00 HS - 16:00 HS</td>
                                </tr>
                                <tr>
                                    <td>16:00 HS - 17:00 HS</td>
                                </tr>
                                <tr>
                                    <td>17:00 HS - 18:00 HS</td>
                                </tr>
                                <tr>
                                    <td>18:00 HS - 19:00 HS</td>
                                </tr>
                                <tr>
                                    <td>19:00 HS - 20:00 HS</td>
                                </tr>
                                <tr>
                                    <td>20:00 HS - 21:00 HS</td>
                                </tr>
                                <tr>
                                    <td>21:00 HS - 22:00 HS</td>
                                </tr>
                                <tr>
                                    <td>22:00 HS - 23:00 HS</td>
                                </tr>
                                <tr>
                                    <td>23:00 HS - 00:00 HS</td>
                                </tr>
                                <tr>
                                    <td rowspan="5">Sábados y Domingos</td>
                                    <td>17:00 HS - 18:00 HS</td>
                                </tr>
                                <tr>
                                    <td>18:00 HS - 19:00 HS</td>
                                </tr>
                                <tr>
                                    <td>19:00 HS - 20:00 HS</td>
                                </tr>
                                <tr>
                                    <td>20:00 HS - 21:00 HS</td>
                                </tr>
                                <tr>
                                    <td>21:00 HS - 22:00 HS</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <?php include 'vista/admin/layout/footer.php'; ?>
</body>
</html>