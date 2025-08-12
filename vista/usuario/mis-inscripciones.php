<?php
require_once 'vista/usuario/layout/header.php';
?>

    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">Mis Inscripciones</h1>
            
            <!-- Tabs para filtrar inscripciones -->
            <ul class="nav nav-tabs mb-4" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="activas-tab" data-bs-toggle="tab" data-bs-target="#activas" type="button" role="tab">
                        Inscripciones Activas <span class="badge bg-primary">3</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pasadas-tab" data-bs-toggle="tab" data-bs-target="#pasadas" type="button" role="tab">
                        Torneos Pasados <span class="badge bg-secondary">5</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="canceladas-tab" data-bs-toggle="tab" data-bs-target="#canceladas" type="button" role="tab">
                        Canceladas <span class="badge bg-danger">1</span>
                    </button>
                </li>
            </ul>
            
            <!-- Contenido de los tabs -->
            <div class="tab-content" id="myTabContent">
                <!-- Inscripciones Activas -->
                <div class="tab-pane fade show active" id="activas" role="tabpanel">
                    <div class="row">
                        <!-- Inscripción 1 -->
                        <div class="col-md-6 mb-4">
                            <div class="card border-success">
                                <div class="card-header bg-success text-white">
                                    <h5 class="mb-0">Torneo de Verano 2024</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <strong>Estado:</strong> <span class="badge bg-success">Confirmada</span>
                                        </div>
                                        <div class="col-6">
                                            <strong>Fecha Inscripción:</strong> 01/12/2024
                                        </div>
                                    </div>
                                    <p><strong>Fecha del Torneo:</strong> 15 de Diciembre, 2024</p>
                                    <p><strong>Categoría:</strong> Mixto</p>
                                    <p><strong>Pareja:</strong> María González</p>
                                    <p><strong>Grupo:</strong> Grupo B</p>
                                    <p><strong>Primer Partido:</strong> 15/12/2024 - 10:30 AM</p>
                                    <div class="d-grid gap-2">
                                        <button class="btn btn-info btn-sm">Ver Detalles del Torneo</button>
                                        <button class="btn btn-danger btn-sm">Cancelar Inscripción</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Inscripción 2 -->
                        <div class="col-md-6 mb-4">
                            <div class="card border-warning">
                                <div class="card-header bg-warning text-dark">
                                    <h5 class="mb-0">Torneo de Primavera 2025</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <strong>Estado:</strong> <span class="badge bg-warning">Pendiente de pago</span>
                                        </div>
                                        <div class="col-6">
                                            <strong>Fecha Inscripción:</strong> 05/12/2024
                                        </div>
                                    </div>
                                    <p><strong>Fecha del Torneo:</strong> 10 de Marzo, 2025</p>
                                    <p><strong>Categoría:</strong> Dobles Femenino</p>
                                    <p><strong>Pareja:</strong> Ana Rodríguez</p>
                                    <p><strong>Monto a Pagar:</strong> $2,500</p>
                                    <p class="text-danger"><strong>Fecha límite de pago:</strong> 10/12/2024</p>
                                    <div class="d-grid gap-2">
                                        <button class="btn btn-success btn-sm">Realizar Pago</button>
                                        <button class="btn btn-danger btn-sm">Cancelar Inscripción</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Inscripción 3 -->
                        <div class="col-md-6 mb-4">
                            <div class="card border-info">
                                <div class="card-header bg-info text-white">
                                    <h5 class="mb-0">Copa Aniversario</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <strong>Estado:</strong> <span class="badge bg-info">En lista de espera</span>
                                        </div>
                                        <div class="col-6">
                                            <strong>Fecha Inscripción:</strong> 08/12/2024
                                        </div>
                                    </div>
                                    <p><strong>Fecha del Torneo:</strong> 25 de Abril, 2025</p>
                                    <p><strong>Categoría:</strong> Mixto</p>
                                    <p><strong>Pareja:</strong> Carlos Martínez</p>
                                    <p><strong>Posición en lista:</strong> 3° lugar</p>
                                    <p class="text-info"><small>Se te notificará si se libera un cupo</small></p>
                                    <div class="d-grid">
                                        <button class="btn btn-danger btn-sm">Cancelar Inscripción</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Torneos Pasados -->
                <div class="tab-pane fade" id="pasadas" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Torneo</th>
                                    <th>Fecha</th>
                                    <th>Categoría</th>
                                    <th>Pareja</th>
                                    <th>Posición Final</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Torneo de Otoño 2024</td>
                                    <td>15/10/2024</td>
                                    <td>Mixto</td>
                                    <td>María González</td>
                                    <td><span class="badge bg-warning">3° Lugar 🥉</span></td>
                                    <td><button class="btn btn-sm btn-info">Ver Resultados</button></td>
                                </tr>
                                <tr>
                                    <td>Copa de Invierno 2024</td>
                                    <td>20/08/2024</td>
                                    <td>Dobles Masculino</td>
                                    <td>Pedro Sánchez</td>
                                    <td><span class="badge bg-success">1° Lugar 🥇</span></td>
                                    <td><button class="btn btn-sm btn-info">Ver Resultados</button></td>
                                </tr>
                                <tr>
                                    <td>Torneo Relámpago</td>
                                    <td>05/07/2024</td>
                                    <td>Mixto</td>
                                    <td>Laura Díaz</td>
                                    <td><span class="badge bg-secondary">Cuartos de Final</span></td>
                                    <td><button class="btn btn-sm btn-info">Ver Resultados</button></td>
                                </tr>
                                <tr>
                                    <td>Copa Apertura 2024</td>
                                    <td>10/04/2024</td>
                                    <td>Dobles Femenino</td>
                                    <td>Sofía López</td>
                                    <td><span class="badge bg-silver">2° Lugar 🥈</span></td>
                                    <td><button class="btn btn-sm btn-info">Ver Resultados</button></td>
                                </tr>
                                <tr>
                                    <td>Torneo de Verano 2024</td>
                                    <td>15/02/2024</td>
                                    <td>Mixto</td>
                                    <td>Juan Pérez</td>
                                    <td><span class="badge bg-secondary">Octavos de Final</span></td>
                                    <td><button class="btn btn-sm btn-info">Ver Resultados</button></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- Inscripciones Canceladas -->
                <div class="tab-pane fade" id="canceladas" role="tabpanel">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card border-danger">
                                <div class="card-header bg-danger text-white">
                                    <h5 class="mb-0">Torneo Express</h5>
                                </div>
                                <div class="card-body">
                                    <p><strong>Fecha del Torneo:</strong> 30 de Noviembre, 2024</p>
                                    <p><strong>Categoría:</strong> Dobles Masculino</p>
                                    <p><strong>Fecha de Cancelación:</strong> 25/11/2024</p>
                                    <p><strong>Motivo:</strong> Lesión</p>
                                    <p><strong>Estado del Reembolso:</strong> <span class="badge bg-success">Procesado</span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php
require_once 'vista/usuario/layout/footer.php';
?>