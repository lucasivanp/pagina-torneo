<?php
// Corregir la ruta relativa - desde vista/admin/welcome.php necesitamos subir 2 niveles
require_once('../../vista/admin/layout/header.php');
// O usar ruta absoluta desde la raíz del proyecto:
// require_once($_SERVER['DOCUMENT_ROOT'] . '/pagina-torneo-master/vista/admin/layout/header.php');
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenido - Panel de Administración</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="../../Css/general.css">
</head>
<body>
    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h1 class="text-center">Bienvenido al Panel de Administración</h1>
                    </div>
                    <div class="card-body">
                        <p class="text-center">Has iniciado sesión correctamente.</p>
                        
                        <div class="row mt-4">
                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <h5>Gestionar Torneos</h5>
                                        <a href="../../Torneos.php" class="btn btn-primary">Ver Torneos</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <h5>Gestionar Turnos</h5>
                                        <a href="../../turnos.php" class="btn btn-primary">Ver Turnos</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <h5>Ver Horarios</h5>
                                        <a href="../../horarios.php" class="btn btn-primary">Ver Horarios</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="text-center mt-4">
                            <a href="../../index.php" class="btn btn-secondary">Volver al Inicio</a>
                            <form method="post" style="display: inline;">
                                <button type="submit" name="logout" class="btn btn-danger">Cerrar Sesión</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php
    // Incluir footer con ruta corregida
    require_once('../../vista/admin/layout/footer.php');
    ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>