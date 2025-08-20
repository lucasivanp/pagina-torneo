<?php
require_once 'vista/admin/layout/header-admin.php';

echo "<div class='container-fluid'>";
echo "<h2>Prueba de Inscripciones</h2>";

// Probar la conexión a la base de datos
echo "<h3>1. Probando conexión a la base de datos...</h3>";
try {
    require_once 'modelo/conexion.php';
    $conexion = new Conexion();
    $pdo = $conexion->conectar();
    echo "<div class='alert alert-success'>✓ Conexión exitosa a la base de datos</div>";
} catch (Exception $e) {
    echo "<div class='alert alert-danger'>✗ Error de conexión: " . $e->getMessage() . "</div>";
}

// Probar el modelo de inscripciones
echo "<h3>2. Probando modelo de inscripciones...</h3>";
try {
    require_once 'modelo/modeloinscripcion.php';
    $inscripcionModel = new Inscripcion();
    echo "<div class='alert alert-success'>✓ Modelo de inscripciones cargado correctamente</div>";
} catch (Exception $e) {
    echo "<div class='alert alert-danger'>✗ Error al cargar modelo: " . $e->getMessage() . "</div>";
}

// Probar el modelo de torneos
echo "<h3>3. Probando modelo de torneos...</h3>";
try {
    require_once 'modelo/modelotorneo.php';
    $torneoModel = new Torneo();
    echo "<div class='alert alert-success'>✓ Modelo de torneos cargado correctamente</div>";
} catch (Exception $e) {
    echo "<div class='alert alert-danger'>✗ Error al cargar modelo: " . $e->getMessage() . "</div>";
}

// Probar obtener torneos
echo "<h3>4. Probando obtener torneos...</h3>";
try {
    $torneos = $torneoModel->obtenerTodos();
    echo "<div class='alert alert-success'>✓ Torneos obtenidos: " . count($torneos) . " encontrados</div>";
    if (!empty($torneos)) {
        echo "<ul>";
        foreach (array_slice($torneos, 0, 3) as $torneo) {
            echo "<li>" . htmlspecialchars($torneo['nombre']) . "</li>";
        }
        echo "</ul>";
    }
} catch (Exception $e) {
    echo "<div class='alert alert-danger'>✗ Error al obtener torneos: " . $e->getMessage() . "</div>";
}

// Probar obtener inscripciones
echo "<h3>5. Probando obtener inscripciones...</h3>";
try {
    $inscripciones = $inscripcionModel->obtenerInscripcionesAdmin();
    echo "<div class='alert alert-success'>✓ Inscripciones obtenidas: " . count($inscripciones) . " encontradas</div>";
    if (!empty($inscripciones)) {
        echo "<ul>";
        foreach (array_slice($inscripciones, 0, 3) as $inscripcion) {
            echo "<li>Usuario: " . htmlspecialchars($inscripcion['usuario']) . " - Torneo: " . htmlspecialchars($inscripcion['nombre_torneo']) . "</li>";
        }
        echo "</ul>";
    }
} catch (Exception $e) {
    echo "<div class='alert alert-danger'>✗ Error al obtener inscripciones: " . $e->getMessage() . "</div>";
}

echo "<hr>";
echo "<a href='index.php?page=admin-inscripciones' class='btn btn-primary'>Ir a Inscripciones</a>";
echo "<a href='index.php?page=admin' class='btn btn-secondary ms-2'>Volver al Panel</a>";

echo "</div>";

require_once 'vista/admin/layout/footer-admin.php';
?>
