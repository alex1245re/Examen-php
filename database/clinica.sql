CREATE DATABASE ClinicaDB;

USE ClinicaDB;

-- Tabla de Usuarios (Pacientes y Administradores)
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    telefono VARCHAR(15),
    aseguradora VARCHAR(100),
    correo VARCHAR(100) UNIQUE NOT NULL,
    contraseña VARCHAR(255) NOT NULL,
    rol ENUM('admin', 'paciente') DEFAULT 'paciente',
    token_confirmacion VARCHAR(255),
    token_recuperacion VARCHAR(255),
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    confirmado BOOLEAN DEFAULT FALSE
);

-- Tabla de Especialidades
CREATE TABLE especialidades (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL
);

-- Tabla de Doctores
CREATE TABLE doctores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    especialidad_id INT NOT NULL,
    telefono VARCHAR(15),
    FOREIGN KEY (especialidad_id) REFERENCES especialidades(id)
);

-- Tabla de Servicios
CREATE TABLE servicios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    precio DECIMAL(10,2) NOT NULL
);

-- Tabla de Citas
CREATE TABLE citas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    doctor_id INT NOT NULL,
    especialidad_id INT NOT NULL,
    fecha DATETIME NOT NULL,
    confirmado BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
    FOREIGN KEY (doctor_id) REFERENCES doctores(id),
    FOREIGN KEY (especialidad_id) REFERENCES especialidades(id)
);

-- Tabla de Registro de Servicios Prestados
CREATE TABLE servicios_prestados (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cita_id INT NOT NULL,
    servicio_id INT NOT NULL,
    doctor_id INT NOT NULL,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_hora_servicio DATETIME NOT NULL,
    FOREIGN KEY (cita_id) REFERENCES citas(id),
    FOREIGN KEY (servicio_id) REFERENCES servicios(id),
    FOREIGN KEY (doctor_id) REFERENCES doctores(id)
);

-- -----------------------------------------------
-- DATOS DE PRUEBA
-- -----------------------------------------------

-- Especialidades
INSERT INTO especialidades (nombre) VALUES
('Cardiología'),
('Pediatría'),
('Traumatología'),
('Dermatología');

-- Doctores
INSERT INTO doctores (nombre, especialidad_id, telefono) VALUES
('Dr. Rodríguez',  1, '911000001'),
('Dr. Fernández',  1, '911000002'),
('Dra. López',     2, '911000003'),
('Dr. Martínez',   2, '911000004'),
('Dra. Sánchez',   3, '911000005'),
('Dr. Jiménez',    3, '911000006'),
('Dra. García',    4, '911000007'),
('Dr. Navarro',    4, '911000008');

-- Servicios
INSERT INTO servicios (nombre, precio) VALUES
('Consulta general',     30.00),
('Electrocardiograma',   50.00),
('Ecocardiograma',       75.00),
('Radiografía',          40.00),
('Análisis de sangre',   25.00);

-- Usuarios
-- Contraseñas: admin123 y paciente123 (hasheadas con password_hash)
INSERT INTO usuarios (nombre, apellidos, telefono, aseguradora, correo, contraseña, rol, confirmado) VALUES
(
    'Admin',
    'Clínica',
    '900000000',
    NULL,
    'admin@clinica.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'admin',
    TRUE
),
(
    'Carlos',
    'Gómez Ruiz',
    '612345678',
    'SaludPlus',
    'carlos.gomez@email.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'paciente',
    TRUE
),
(
    'Laura',
    'Martínez Gil',
    '623456789',
    NULL,
    'laura.martinez@email.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'paciente',
    TRUE
);

-- Citas 
    INSERT INTO citas (usuario_id, doctor_id, especialidad_id, fecha, confirmado) VALUES
    (2, 1, 1, '2026-06-10 10:00:00', TRUE),
    (2, 3, 2, '2026-06-12 11:00:00', TRUE),
    (3, 5, 3, '2026-06-11 09:00:00', TRUE),
    (3, 7, 4, '2026-06-13 16:00:00', FALSE);

-- Servicios prestados (asociados a citas ya realizadas, fechas pasadas)
INSERT INTO servicios_prestados (cita_id, servicio_id, doctor_id, fecha_hora_servicio) VALUES
(1, 2, 1, '2026-03-10 10:30:00'),
(1, 3, 1, '2026-03-10 11:00:00'),
(3, 4, 5, '2026-03-11 09:30:00');