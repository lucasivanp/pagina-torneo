<?php require_once 'vista/admin/layout/header-admin.php'; ?>

<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-12">
            <!-- Título -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1><i class="fas fa-chart-bar"></i> Reportes y Estadísticas</h1>
                <div>
                    <button type="button" class="btn btn-success" onclick="exportarReporte()">
                        <i class="fas fa-download"></i> Exportar Reporte
                    </button>
                </div>
            </div>

            <!-- Estadísticas generales -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card text-center border-primary">
                        <div class="card-body">
                            <h3 class="text-primary">0</h3>
                            <p class="text-muted">Total Usuarios</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center border-success">
                        <div class="card-body">
                            <h3 class="text-success">0</h3>
                            <p class="text-muted">Torneos Activos</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center border-info">
                        <div class="card-body">
                            <h3 class="text-info">0</h3>
                            <p class="text-muted">Total Inscripciones</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center border-warning">
                        <div class="card-body">
                            <h3 class="text-warning">0</h3>
                            <p class="text-muted">Ingresos Mensuales</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Gráficos y reportes -->
            <div class="row">
                <div class="col-md-6">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5><i class="fas fa-chart-pie"></i> Distribución de Torneos por Estado</h5>
                        </div>
                        <div class="card-body">
                            <div class="text-center py-4">
                                <i class="fas fa-chart-pie fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No hay datos para mostrar</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5><i class="fas fa-chart-line"></i> Inscripciones por Mes</h5>
                        </div>
                        <div class="card-body">
                            <div class="text-center py-4">
                                <i class="fas fa-chart-line fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No hay datos para mostrar</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Reportes detallados -->
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-table"></i> Reportes Disponibles</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="card border-info">
                                <div class="card-body text-center">
                                    <i class="fas fa-users fa-2x text-info mb-2"></i>
                                    <h6>Reporte de Usuarios</h6>
                                    <p class="text-muted small">Lista completa de usuarios registrados</p>
                                    <button class="btn btn-outline-info btn-sm">Generar</button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <div class="card border-success">
                                <div class="card-body text-center">
                                    <i class="fas fa-trophy fa-2x text-success mb-2"></i>
                                    <h6>Reporte de Torneos</h6>
                                    <p class="text-muted small">Estadísticas de torneos y participación</p>
                                    <button class="btn btn-outline-success btn-sm">Generar</button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <div class="card border-warning">
                                <div class="card-body text-center">
                                    <i class="fas fa-dollar-sign fa-2x text-warning mb-2"></i>
                                    <h6>Reporte Financiero</h6>
                                    <p class="text-muted small">Ingresos y pagos de inscripciones</p>
                                    <button class="btn btn-outline-warning btn-sm">Generar</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function exportarReporte() {
    // Función para exportar reportes
    alert('Función de exportación en desarrollo');
}
</script>

<?php require_once 'vista/admin/layout/footer-admin.php'; ?>
