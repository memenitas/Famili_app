-- 1. Creación de la base de datos con soporte completo UTF-8
CREATE DATABASE IF NOT EXISTS famili_app
DEFAULT CHARACTER SET utf8mb4
DEFAULT COLLATE utf8mb4_unicode_ci;

USE famili_app;

-- Desactivar temporalmente la comprobación de claves foráneas para una regeneración limpia
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS mensajes_contacto;
DROP TABLE IF EXISTS actividades;
DROP TABLE IF EXISTS categorias;
DROP TABLE IF EXISTS usuarios;
DROP TABLE IF EXISTS roles;
SET FOREIGN_KEY_CHECKS = 1;

-- Tabla: roles
CREATE TABLE roles (
    id_rol INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(30) NOT NULL UNIQUE,
    descripcion VARCHAR(150) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: usuarios
CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(60) NOT NULL,
    apellidos VARCHAR(100) NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    telefono VARCHAR(20) NULL,
    id_rol INT NOT NULL,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_usuarios_roles
        FOREIGN KEY (id_rol) REFERENCES roles (id_rol)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: categorias
CREATE TABLE categorias (
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL UNIQUE,
    descripcion TEXT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: actividades
CREATE TABLE actividades (
    id_actividad INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(150) NOT NULL,
    descripcion TEXT NOT NULL,
    edad_min TINYINT UNSIGNED NOT NULL DEFAULT 0,
    edad_max TINYINT UNSIGNED NOT NULL DEFAULT 18,
    fecha_inicio DATE NULL,
    fecha_fin DATE NULL,
    horario VARCHAR(100) NULL,
    municipio VARCHAR(80) NOT NULL DEFAULT 'Vilassar de Mar',
    codigo_postal VARCHAR(10) NULL,
    direccion VARCHAR(150) NULL,
    precio DECIMAL(6,2) NOT NULL DEFAULT 0.00,
    es_inclusiva BOOLEAN NOT NULL DEFAULT FALSE,
    nombre_organizador VARCHAR(120) NOT NULL,
    email_organizador VARCHAR(120) NOT NULL,
    url_fuente VARCHAR(255) NULL,
    id_categoria INT NOT NULL,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_actividades_categorias
        FOREIGN KEY (id_categoria) REFERENCES categorias (id_categoria)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT chk_rango_edad CHECK (edad_min <= edad_max)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: mensajes_contacto
CREATE TABLE mensajes_contacto (
    id_mensaje INT AUTO_INCREMENT PRIMARY KEY,
    id_actividad INT NOT NULL,
    id_usuario INT NULL,
    nombre_remitente VARCHAR(80) NOT NULL,
    email_remitente VARCHAR(120) NOT NULL,
    telefono_remitente VARCHAR(20) NULL,
    mensaje TEXT NOT NULL,
    enviado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_mensajes_actividades
        FOREIGN KEY (id_actividad) REFERENCES actividades (id_actividad)
        ON UPDATE CASCADE
        ON DELETE CASCADE,
    CONSTRAINT fk_mensajes_usuarios
        FOREIGN KEY (id_usuario) REFERENCES usuarios (id_usuario)
        ON UPDATE CASCADE
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Roles del sistema
INSERT INTO roles (nombre, descripcion) VALUES
('Administrador', 'Control total del catálogo, usuarios y moderación'),
('Familia', 'Usuario registrado que puede guardar favoritos y contactar');

-- Usuarios de ejemplo (password hasheada con bcrypt para 'Admin1234')
INSERT INTO usuarios (nombre, apellidos, email, password, telefono, id_rol) VALUES
('Romina', 'Rusconi', 'admin@famili.app', '$2y$10$w0X3MfZjB6aD58Y01KjauuXo06wY58W50cNu2aZphY6XzD7e13q8y', '600123456', 1),
('Laura', 'Gómez', 'laura.familia@gmail.com', '$2y$10$w0X3MfZjB6aD58Y01KjauuXo06wY58W50cNu2aZphY6XzD7e13q8y', '611987654', 2);

-- Categorías temáticas iniciales
INSERT INTO categorias (nombre, descripcion) VALUES
('Deportes', 'Actividades de psicomotricidad, natación, fútbol, básquet y disciplinas motrices'),
('Artes plásticas y Talleres', 'Pintura, cerámica, manualidades, costura y creatividad infantil'),
('Música y Danza', 'Iniciación musical, instrumentos, expresión corporal y danza'),
('Tecnología y Robótica', 'Programación para niños, robótica educativa y videojuegos formativos'),
('Idiomas y Refuerzo', 'Inglés vivencial, catalán, técnicas de estudio y refuerzo escolar');

-- Actividades de prueba en Vilassar de Mar
INSERT INTO actividades (
    titulo, descripcion, edad_min, edad_max, fecha_inicio, fecha_fin,
    horario, municipio, codigo_postal, direccion, precio, es_inclusiva,
    nombre_organizador, email_organizador, url_fuente, id_categoria
) VALUES
(
    'Taller de Cerámica Creativa Infantil',
    'Taller experimental de modelado en barro y pintura de piezas para despertar la motricidad fina.',
    5, 10, '2026-11-05', '2027-05-30',
    'Jueves de 17:30 a 19:00', 'Vilassar de Mar', '08340', 'Carrer de Sant Joan, 12',
    45.00, 1,
    'Espai d''Art Vilassar', 'info@artvilassar.cat',
    'https://artvilassar.cat/tallers', 2
),
(
    'Iniciación al Voleibol y Juego de Pista',
    'Entrenamiento formativo enfocado en valores de equipo, técnica de base y coordinación motriz.',
    8, 14, '2026-11-02', '2027-06-15',
    'Lunes y Miércoles de 17:00 a 18:30', 'Vilassar de Mar', '08340', 'Pavelló Municipal Paco Martín',
    35.00, 0,
    'Club Vòlei Vilassar', 'contacto@voleivilassar.cat',
    'https://voleivilassar.cat/extraescolars', 1
),
(
    'Robótica y Programación con Scratch',
    'Aprende a programar videojuegos y construir robots sencillos mediante dinámicas colaborativas por proyectos.',
    7, 12, '2026-11-07', '2027-05-25',
    'Sábados de 10:30 a 12:30', 'Vilassar de Mar', '08340', 'Carrer Narcís Monturiol, 5',
    55.00, 1,
    'TechKids Maresme', 'hola@techkidsmaresme.es',
    'https://techkidsmaresme.es/cursos', 4
);

-- Mensaje de contacto de prueba
INSERT INTO mensajes_contacto (
    id_actividad, id_usuario, nombre_remitente, email_remitente, telefono_remitente,
    mensaje
) VALUES
(
    1, 2, 'Laura Gómez', 'laura.familia@gmail.com', '611987654',
    'Hola, me gustaría saber si el taller incluye los materiales de pintura y cocción del barro en el precio mensual.'
);