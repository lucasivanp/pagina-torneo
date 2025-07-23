
-- Crear la base de datos
CREATE DATABASE IF NOT EXISTS torneos_padel;
USE torneos_padel;

-- Tabla de usuarios (jugadores o admins)
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    rol ENUM('jugador', 'admin') DEFAULT 'jugador',
    foto_perfil VARCHAR(255) DEFAULT 'default.jpg',
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de parejas
CREATE TABLE parejas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    jugador1_id INT NOT NULL,
    jugador2_id INT NOT NULL,
    nombre_equipo VARCHAR(100),
    FOREIGN KEY (jugador1_id) REFERENCES usuarios(id),
    FOREIGN KEY (jugador2_id) REFERENCES usuarios(id),
    UNIQUE(jugador1_id, jugador2_id)
);

-- Tabla de torneos
CREATE TABLE torneos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    fecha_inicio DATE,
    fecha_fin DATE,
    estado ENUM('pendiente', 'en_curso', 'finalizado') DEFAULT 'pendiente'
);

-- Tabla de fases o eliminatorias del torneo
CREATE TABLE fases (
    id INT AUTO_INCREMENT PRIMARY KEY,
    torneo_id INT NOT NULL,
    nombre VARCHAR(50),
    orden INT NOT NULL,
    FOREIGN KEY (torneo_id) REFERENCES torneos(id)
);

-- Tabla de inscripciones
CREATE TABLE inscripciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    torneo_id INT NOT NULL,
    pareja_id INT NOT NULL,
    fecha_inscripcion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (torneo_id) REFERENCES torneos(id),
    FOREIGN KEY (pareja_id) REFERENCES parejas(id),
    UNIQUE(torneo_id, pareja_id)
);

-- Tabla de partidos
CREATE TABLE partidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    torneo_id INT NOT NULL,
    fase_id INT NOT NULL,
    pareja1_id INT NOT NULL,
    pareja2_id INT NOT NULL,
    fecha DATETIME,
    resultado_p1 INT DEFAULT 0,
    resultado_p2 INT DEFAULT 0,
    FOREIGN KEY (torneo_id) REFERENCES torneos(id),
    FOREIGN KEY (fase_id) REFERENCES fases(id),
    FOREIGN KEY (pareja1_id) REFERENCES parejas(id),
    FOREIGN KEY (pareja2_id) REFERENCES parejas(id)
);

-- Tabla de sets por partido
CREATE TABLE sets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    partido_id INT NOT NULL,
    numero_set INT NOT NULL,
    puntos_p1 INT NOT NULL,
    puntos_p2 INT NOT NULL,
    FOREIGN KEY (partido_id) REFERENCES partidos(id),
    UNIQUE(partido_id, numero_set)
);
