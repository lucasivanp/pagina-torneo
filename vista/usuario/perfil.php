<?php
require_once 'vista/usuario/layout/header.php';
?>

    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">Mi Perfil</h1>
            
            <div class="row">
                <!-- Información Personal -->
                <div class="col-md-8">
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="fas fa-user"></i> Información Personal</h5>
                        </div>
                        <div class="card-body">
                            <form>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="nombre" class="form-label">Nombre</label>
                                        <input type="text" class="form-control" id="nombre" value="Juan">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="apellido" class="form-label">Apellido</label>
                                        <input type="text" class="form-control" id="apellido" value="Pérez">
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="email" class="form-label">Correo Electrónico</label>
                                        <input type="email" class="form-control" id="email" value="juan.perez@email.com">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="telefono" class="form-label">Teléfono</label>
                                        <input type="tel" class="form-control" id="telefono" value="+54 9 11 1234-5678">
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="fechaNacimiento" class="form-label">Fecha de Nacimiento</label>
                                        <input type="date" class="form-control" id="fechaNacimiento" value="1990-05-15">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="dni" class="form-label">DNI</label>
                                        <input type="text" class="form-control" id="dni" value="35.123.456">
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="direccion" class="form-label">Dirección</label>
                                    <input type="text" class="form-control" id="direccion" value="Av. San Martín 1234, Saenz Peña">
                                </div>
                                
                                <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Información de Juego -->
                    <div class="card mb-4">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0"><i class="fas fa-table-tennis"></i> Información de Juego</h5>
                        </div>
                        <div class="card-body">
                            <form>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="nivel" class="form-label">Nivel de Juego</label>
                                        <select class="form-select" id="nivel">
                                            <option>Principiante</option>
                                            <option selected>Intermedio</option>
                                            <option>Avanzado</option>
                                            <option>Profesional</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="posicion" class="form-label">Posición Preferida</label>
                                        <select class="form-select" id="posicion">
                                            <option>Derecha</option>
                                            <option selected>Revés</option>
                                            <option>Ambas</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="experiencia" class="form-label">Años de Experiencia</label>
                                        <input type="number" class="form-control" id="experiencia" value="5">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="mano" class="form-label">Mano Dominante</label>
                                        <select class="form-select" id="mano">
                                            <option selected>Derecha</option>
                                            <option>Izquierda</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <button type="submit" class="btn btn-success">Actualizar Información</button>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Cambiar Contraseña -->
                    <div class="card">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="mb-0"><i class="fas fa-lock"></i> Cambiar Contraseña</h5>
                        </div>
                        <div class="card-body">
                            <form>
                                <div class="mb-3">
                                    <label for="passwordActual" class="form-label">Contraseña Actual</label>
                                    <input type="password" class="form-control" id="passwordActual">
                                </div>
                                <div class="mb-3">
                                    <label for="passwordNueva" class="form-label">Nueva Contraseña</label>
                                    <input type="password" class="form-control" id="passwordNueva">
                                </div>
                                <div class="mb-3">
                                    <label for="passwordConfirmar" class="form-label">Confirmar Nueva Contraseña</label>
                                    <input type="password" class="form-control" id="passwordConfirmar">
                                </div>
                                <button type="submit" class="btn btn-warning">Cambiar Contraseña</button>
                            </form>
                        </div>
                    </div>
                </div>
                
                <!-- Panel Lateral -->
                <div class="col-md-4">
                    <!-- Foto de Perfil -->
                    <div class="card mb-4">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0"><i class="fas fa-camera"></i> Foto de Perfil</h5>
                        </div>
                        <div class="card-body text-center">
                            <div class="mb-3">
                                <div class="rounded-circle bg-secondary d-inline-flex align-items-center justify-content-center" 
                                     style="width: 150px; height: 150px;">
                                    <i class="fas fa-user fa-5x text-white"></i>
                                </div>
                            </div>
                            <input type="file" class="form-control mb-2" accept="image/*">
                            <button class="btn btn-info btn-sm">Subir Foto</button>
                        </div>
                    </div>
                    
                    <!-- Estadísticas -->
                    <div class="card mb-4">
                        <div class="card-header bg-dark text-white">
                            <h5 class="mb-0"><i class="fas fa-chart-bar"></i> Mis Estadísticas</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <strong>Torneos Jugados:</strong>
                                <span class="float-end badge bg-primary">15</span>
                            </div>
                            <div class="mb-3">
                                <strong>Torneos Ganados:</strong>
                                <span class="float-end badge bg-success">3</span>
                            </div>
                            <div class="mb-3">
                                <strong>Partidos Jugados:</strong>
                                <span class="float-end badge bg-info">67</span>
                            </div>
                            <div class="mb-3">
                                <strong>Partidos Ganados:</strong>
                                <span class="float-end badge bg-success">42</span>
                            </div>
                            <div class="mb-3">
                                <strong>% de Victorias:</strong>
                                <span class="float-end badge bg-warning">62.7%</span>
                            </div>
                            <div class="mb-3">
                                <strong>Ranking Actual:</strong>
                                <span class="float-end badge bg-primary">#27</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Acciones Rápidas -->
                    <div class="card">
                        <div class="card-header bg-secondary text-white">
                            <h5 class="mb-0"><i class="fas fa-cog"></i> Configuración</h5>
                        </div>
                        <div class="card-body">
                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" id="notificaciones" checked>
                                <label class="form-check-label" for="notificaciones">
                                    Recibir notificaciones por email
                                </label>
                            </div>
                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" id="recordatorios" checked>
                                <label class="form-check-label" for="recordatorios">
                                    Recordatorios de torneos
                                </label>
                            </div>
                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" id="newsletter">
                                <label class="form-check-label" for="newsletter">
                                    Newsletter mensual
                                </label>
                            </div>
                            <hr>
                            <button class="btn btn-danger btn-sm w-100">
                                <i class="fas fa-user-times"></i> Desactivar Cuenta
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php
require_once 'vista/usuario/layout/footer.php';
?>