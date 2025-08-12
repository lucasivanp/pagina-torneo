<?php
require_once 'vista/usuario/layout/header.php';
?>

    <div class="row">
        <div class="col-md-12">
            <h1 class="text-center mb-4">Bienvenido, <?php echo $_SESSION['usuario'] ?? 'Jugador'; ?></h1>
        </div>
    </div>

    <div class="row">
        <!-- Torneos Disponibles -->
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-trophy"></i> Torneos Disponibles
                    </h5>
                </div>
                <div class="card-body">
                    <p class="card-text">Explora todos los torneos de pádel disponibles y regístrate para participar.</p>
                    <a href="index.php?page=torneos-disponibles" class="btn btn-primary">Ver Torneos</a>
                </div>
            </div>
        </div>

        <!-- Mis Inscripciones -->
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-success text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-clipboard-list"></i> Mis Inscripciones
                    </h5>
                </div>
                <div class="card-body">
                    <p class="card-text">Revisa los torneos en los que estás inscrito y tu historial de participación.</p>
                    <a href="index.php?page=mis-inscripciones" class="btn btn-success">Ver Inscripciones</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Mi Perfil -->
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-header bg-info text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-user"></i> Mi Perfil
                    </h5>
                </div>
                <div class="card-body">
                    <p class="card-text">Gestiona tu información personal y datos para los torneos.</p>
                    <a href="index.php?page=mi-perfil" class="btn btn-info">Editar Perfil</a>
                </div>
            </div>
        </div>

        <!-- Mis Resultados -->
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-header bg-warning text-dark">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-medal"></i> Mis Resultados
                    </h5>
                </div>
                <div class="card-body">
                    <p class="card-text">Consulta tus resultados en torneos anteriores y estadísticas.</p>
                    <a href="index.php?page=mis-resultados" class="btn btn-warning">Ver Resultados</a>
                </div>
            </div>
        </div>

        <!-- Calendario de Torneos -->
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-header bg-secondary text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-calendar-alt"></i> Calendario
                    </h5>
                </div>
                <div class="card-body">
                    <p class="card-text">Visualiza el calendario de torneos y fechas importantes.</p>
                    <a href="index.php?page=calendario-torneos" class="btn btn-secondary">Ver Calendario</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Sección de Próximos Torneos -->
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-trophy"></i> Próximos Torneos
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="card border-primary">
                                <div class="card-body">
                                    <h6 class="card-title text-primary">Torneo de Verano</h6>
                                    <p class="text-muted mb-2">15 de Diciembre, 2024</p>
                                    <p class="small mb-2">Categoría: Mixto</p>
                                    <p class="small mb-2">Premio: $10,000</p>
                                    <span class="badge bg-success">Inscripciones Abiertas</span>
                                    <a href="index.php?page=inscribir-torneo&id=1" class="btn btn-sm btn-primary mt-2">Inscribirse</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-warning">
                                <div class="card-body">
                                    <h6 class="card-title text-warning">Torneo de Invierno</h6>
                                    <p class="text-muted mb-2">20 de Enero, 2025</p>
                                    <p class="small mb-2">Categoría: Dobles Masculino</p>
                                    <p class="small mb-2">Premio: $8,000</p>
                                    <span class="badge bg-warning">Próximamente</span>
                                    <button class="btn btn-sm btn-secondary mt-2" disabled>Próximamente</button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-info">
                                <div class="card-body">
                                    <h6 class="card-title text-info">Torneo de Primavera</h6>
                                    <p class="text-muted mb-2">10 de Marzo, 2025</p>
                                    <p class="small mb-2">Categoría: Dobles Femenino</p>
                                    <p class="small mb-2">Premio: $12,000</p>
                                    <span class="badge bg-info">Plazas Limitadas</span>
                                    <a href="index.php?page=inscribir-torneo&id=3" class="btn btn-sm btn-info mt-2">Inscribirse</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas Rápidas -->
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card text-center border-primary">
                <div class="card-body">
                    <h3 class="text-primary">5</h3>
                    <p class="text-muted">Torneos Jugados</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center border-success">
                <div class="card-body">
                    <h3 class="text-success">2</h3>
                    <p class="text-muted">Torneos Ganados</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center border-warning">
                <div class="card-body">
                    <h3 class="text-warning">3</h3>
                    <p class="text-muted">Inscripciones Activas</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center border-info">
                <div class="card-body">
                    <h3 class="text-info">15</h3>
                    <p class="text-muted">Partidos Jugados</p>
                </div>
            </div>
        </div>
    </div>

<?php
require_once 'vista/usuario/layout/footer.php';
?>