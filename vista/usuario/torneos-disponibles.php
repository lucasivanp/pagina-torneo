<?php
require_once 'vista/usuario/layout/header.php';
?>

    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">Torneos Disponibles</h1>
            
            <!-- Filtros -->
            <div class="card mb-4">
                <div class="card-body">
                    <form class="row g-3">
                        <div class="col-md-3">
                            <label for="categoria" class="form-label">Categoría</label>
                            <select id="categoria" class="form-select">
                                <option selected>Todas</option>
                                <option>Masculino</option>
                                <option>Femenino</option>
                                <option>Mixto</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="nivel" class="form-label">Nivel</label>
                            <select id="nivel" class="form-select">
                                <option selected>Todos</option>
                                <option>Principiante</option>
                                <option>Intermedio</option>
                                <option>Avanzado</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="fecha" class="form-label">Fecha</label>
                            <input type="date" class="form-control" id="fecha">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">&nbsp;</label>
                            <button type="submit" class="btn btn-primary d-block w-100">Buscar</button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Lista de Torneos -->
            <div class="row">
                <!-- Torneo 1 -->
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Torneo de Verano 2024</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <span class="badge bg-success">Inscripciones Abiertas</span>
                                <span class="badge bg-info">Categoría: Mixto</span>
                            </div>
                            <p><strong>Fecha:</strong> 15 de Diciembre, 2024</p>
                            <p><strong>Horario:</strong> 09:00 AM - 06:00 PM</p>
                            <p><strong>Nivel:</strong> Todos los niveles</p>
                            <p><strong>Premio:</strong> $10,000 + Trofeos</p>
                            <p><strong>Cupos:</strong> 12 de 16 parejas inscritas</p>
                            <div class="progress mb-3">
                                <div class="progress-bar bg-success" role="progressbar" style="width: 75%">75% lleno</div>
                            </div>
                            <a href="index.php?page=inscribir-torneo&id=1" class="btn btn-primary w-100">Inscribirse Ahora</a>
                        </div>
                    </div>
                </div>
                
                <!-- Torneo 2 -->
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="mb-0">Torneo de Invierno 2025</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <span class="badge bg-warning">Próximamente</span>
                                <span class="badge bg-info">Categoría: Dobles Masculino</span>
                            </div>
                            <p><strong>Fecha:</strong> 20 de Enero, 2025</p>
                            <p><strong>Horario:</strong> 10:00 AM - 07:00 PM</p>
                            <p><strong>Nivel:</strong> Intermedio/Avanzado</p>
                            <p><strong>Premio:</strong> $8,000 + Trofeos</p>
                            <p><strong>Cupos:</strong> 0 de 20 parejas inscritas</p>
                            <div class="progress mb-3">
                                <div class="progress-bar bg-secondary" role="progressbar" style="width: 0%">0% lleno</div>
                            </div>
                            <button class="btn btn-secondary w-100" disabled>Inscripciones próximamente</button>
                        </div>
                    </div>
                </div>
                
                <!-- Torneo 3 -->
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0">Torneo de Primavera 2025</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <span class="badge bg-danger">Últimos Cupos</span>
                                <span class="badge bg-info">Categoría: Dobles Femenino</span>
                            </div>
                            <p><strong>Fecha:</strong> 10 de Marzo, 2025</p>
                            <p><strong>Horario:</strong> 08:00 AM - 05:00 PM</p>
                            <p><strong>Nivel:</strong> Todos los niveles</p>
                            <p><strong>Premio:</strong> $12,000 + Trofeos</p>
                            <p><strong>Cupos:</strong> 14 de 16 parejas inscritas</p>
                            <div class="progress mb-3">
                                <div class="progress-bar bg-danger" role="progressbar" style="width: 87%">87% lleno</div>
                            </div>
                            <a href="index.php?page=inscribir-torneo&id=3" class="btn btn-info text-white w-100">Inscribirse Ahora</a>
                        </div>
                    </div>
                </div>
                
                <!-- Torneo 4 -->
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">Copa Aniversario</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <span class="badge bg-success">Inscripciones Abiertas</span>
                                <span class="badge bg-info">Categoría: Mixto</span>
                            </div>
                            <p><strong>Fecha:</strong> 25 de Abril, 2025</p>
                            <p><strong>Horario:</strong> 09:00 AM - 08:00 PM</p>
                            <p><strong>Nivel:</strong> Avanzado</p>
                            <p><strong>Premio:</strong> $20,000 + Trofeos + Premios especiales</p>
                            <p><strong>Cupos:</strong> 8 de 24 parejas inscritas</p>
                            <div class="progress mb-3">
                                <div class="progress-bar bg-success" role="progressbar" style="width: 33%">33% lleno</div>
                            </div>
                            <a href="index.php?page=inscribir-torneo&id=4" class="btn btn-success w-100">Inscribirse Ahora</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php
require_once 'vista/usuario/layout/footer.php';
?>