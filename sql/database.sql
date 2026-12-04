CREATE DATABASE IF NOT EXISTS residencias_ittla;
USE residencias_ittla;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    rol ENUM('alumno', 'docente', 'administrativo') NOT NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS alumnos (
    id_usuario INT PRIMARY KEY,
    matricula VARCHAR(20) UNIQUE NOT NULL,
    carrera VARCHAR(100) NOT NULL,
    semestre INT NOT NULL,
    turno ENUM('matutino', 'vespertino') NOT NULL,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS docentes (
    id_usuario INT PRIMARY KEY,
    numero_empleado VARCHAR(20) UNIQUE NOT NULL,
    area VARCHAR(100) NOT NULL,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS proyectos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_alumno INT NOT NULL,
    id_asesor INT,
    titulo VARCHAR(200) NOT NULL,
    empresa VARCHAR(150) NOT NULL,
    area_empresa VARCHAR(100),
    estatus ENUM('pendiente', 'en_proceso', 'finalizado', 'rechazado') DEFAULT 'pendiente',
    fecha_registro DATE NOT NULL,
    FOREIGN KEY (id_alumno) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (id_asesor) REFERENCES usuarios(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS seguimiento (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_proyecto INT NOT NULL,
    fase VARCHAR(100) NOT NULL,
    progreso INT DEFAULT 0,
    comentarios TEXT,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_proyecto) REFERENCES proyectos(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS faq (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pregunta VARCHAR(255) NOT NULL,
    respuesta TEXT NOT NULL
);

-- Insertar algunos datos de prueba (idempotente: no falla si ya existen)
-- Credenciales de prueba:
--   Administrativo -> admin@tlalnepantla.tecnm.mx / admin123
--   Alumno         -> juan.perez@tlalnepantla.tecnm.mx / password
--   Docente        -> garcia@tlalnepantla.tecnm.mx / password
INSERT IGNORE INTO usuarios (nombre, email, password, rol) VALUES
('Admin ITTLA', 'admin@tlalnepantla.tecnm.mx', '$2y$10$AZ22bkn6y.U5CwbGyevs0.2/.GQUx777tfigPI6UQPg8ywzgFcGVK', 'administrativo'),
('Juan Perez', 'juan.perez@tlalnepantla.tecnm.mx', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'alumno'),
('Dr. Garcia', 'garcia@tlalnepantla.tecnm.mx', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'docente');

INSERT IGNORE INTO alumnos (id_usuario, matricula, carrera, semestre, turno) VALUES
(2, '21250001', 'Ingeniería en Sistemas Computacionales', 9, 'matutino');

INSERT IGNORE INTO docentes (id_usuario, numero_empleado, area) VALUES
(3, 'EMP001', 'Sistemas y Computación');

INSERT IGNORE INTO faq (id, pregunta, respuesta) VALUES 
(1, '¿Cuáles son los requisitos para iniciar residencias?', 'Haber concluido el servicio social, tener liberadas las actividades complementarias, contar con al menos el 80% de créditos y no tener cursos especiales.'),
(2, '¿Cuánto tiempo duran las residencias?', 'Deben cubrirse 500 horas en un periodo de 4 a 6 meses.'),
(3, '¿Cómo registro mi anteproyecto?', 'A través del módulo de "Control de Proyecto" en este portal una vez que inicies sesión.');
