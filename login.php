<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <meta name="author" content="Lucas Ivan Peñalver">
    <meta name="description" content="Pagina web crear torneos de padel">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="Css/login.css">
    <link rel="stylesheet" type="text/css" href="Css/general.css">
    <link rel="stylesheet" type="text/css" href="Css/menu.css">
</head>   
<body >
    <?php include 'vista/admin/layout/header.php'; ?>
    
    <?php if(isset($_GET['logout']) && $_GET['logout'] == 'success'): ?>
    <div class="container mt-3">
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> Has cerrado sesión exitosamente.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
    <?php endif; ?>
    
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="form-container">
                    <div class="card">
                        <div class="card-header">
                            <h2 class="text-center" id="login-title">Iniciar sesión</h2>
                        </div>
                        <div class="card-body" id="login-form">
                            <form action="login.php" method="post">
                                <div class="form-group">
                                    <label for="username">Usuario:</label>
                                    <input type="text" class="form-control" id="username" name="username" required>
                                </div>
                                <div class="form-group">
                                    <label for="password">Contraseña:</label>
                                    <div class="input-group">
                                    <input type="password" class="form-control" id="password" name="password" required>
                                    <button class="btn btn-outline-secondary" type="button" id="toggle-password-view" tabindex="-1">
                                        <span id="toggle-password-view-icon">&#128065;</span>
                                    </button>
                                    </div>
                                    <script>
                                        document.addEventListener('DOMContentLoaded', function() {
                                            const passwordInput = document.getElementById('password');
                                            const toggleBtn = document.getElementById('toggle-password-view');
                                            toggleBtn.addEventListener('click', function() {
                                                if (passwordInput.type === 'password') {
                                                    passwordInput.type = 'text';
                                                } else {
                                                    passwordInput.type = 'password';
                                                }
                                            });
                                        });
                                    </script>
                                </div>
                                <button type="submit" class="btn btn-primary btn-block">Iniciar sesión</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-container">
                    <div class="card">
                        <div class="card-header">
                            <h2 class="text-center" id="register-title">Registrarse</h2>
                        </div>
                        <div class="card-body" id="register-form" style="display: none;">
                            <form action="register.php" method="post">
                                <div class="form-group">
                                    <label for="username-register">Usuario:</label>
                                    <input type="text" class="form-control" id="username-register" name="username" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="fecha-nacimiento">Fecha de Nacimiento:</label>
                                    <input type="date" class="form-control" id="fecha-nacimiento" name="fecha_nacimiento" required>
                                    <small class="form-text text-muted">Formato: AAAA-MM-DD</small>
                                </div>
                                <div class="form-group">
                                    <label for="dni">DNI:</label>
                                    <input type="number" class="form-control" id="dni" name="dni" required>
                                </div>
                                <div class="form-group">
                                    <label for="email-register">Correo electrónico:</label>
                                    <input type="email" class="form-control" id="email-register" name="email" required>
                                </div>
                                <div class="form-group">
                                    <label for="password-register">Contraseña:</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" id="password-register" name="password" required>
                                        <button class="btn btn-outline-secondary" type="button" id="toggle-password-register" tabindex="-1">
                                            <span id="toggle-password-register-icon">&#128065;</span>
                                        </button>
                                    </div>
                                </div>
                                <script>
                                    document.addEventListener('DOMContentLoaded', function() {
                                        const passwordInput = document.getElementById('password-register');
                                        const toggleBtn = document.getElementById('toggle-password-register');
                                        toggleBtn.addEventListener('click', function() {
                                            if (passwordInput.type === 'password') {
                                                passwordInput.type = 'text';
                                            } else {
                                                passwordInput.type = 'password';
                                            }
                                        });
                                    });
                                </script>
                                <button type="submit" class="btn btn-primary btn-block" name="btnregistrar">Registrarse</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="script.js"></script>
    <?php include 'vista/admin/layout/footer.php'; ?>
</body>
</html>