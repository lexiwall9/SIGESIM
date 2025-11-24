CREATE DATABASE sigecim_pc;
use sigecim_pc;

-- Tabla de usuarios
CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  apellido VARCHAR(100) NOT NULL,
  email VARCHAR(100) UNIQUE NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  rol ENUM('paciente', 'medico', 'admin') NOT NULL,
  fecha_registro DATE NOT NULL,
  estado ENUM('activo', 'inactivo') DEFAULT 'activo'
);

-- Tabla de pacientes
CREATE TABLE pacientes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NOT NULL,
  fecha_nacimiento DATE,
  genero VARCHAR(20),
  direccion VARCHAR(255),
  telefono VARCHAR(20),
  seguro_medico VARCHAR(100),
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

-- Tabla de médicos
CREATE TABLE medicos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NOT NULL,
  especialidad VARCHAR(100),
  numero_colegiatura VARCHAR(50),
  telefono VARCHAR(20),
  horario_atencion VARCHAR(255),
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

-- Tabla de citas
CREATE TABLE citas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  paciente_id INT NOT NULL,
  medico_id INT,
  fecha DATE NOT NULL,
  hora TIME NOT NULL,
  especialidad VARCHAR(100),
  sintomas TEXT,
  nivel_urgencia ENUM('leve', 'moderado', 'grave') NOT NULL,
  estado ENUM('pendiente', 'confirmada', 'cancelada', 'completada') DEFAULT 'pendiente',
  fecha_solicitud TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  fecha_confirmacion TIMESTAMP NULL,
  FOREIGN KEY (paciente_id) REFERENCES pacientes(id),
  FOREIGN KEY (medico_id) REFERENCES medicos(id)
);

-- Tabla de agendas
CREATE TABLE agendas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  medico_id INT NOT NULL,
  fecha DATE NOT NULL,
  hora_inicio TIME NOT NULL,
  hora_fin TIME NOT NULL,
  disponible BOOLEAN DEFAULT TRUE,
  FOREIGN KEY (medico_id) REFERENCES medicos(id)
);

-- Tabla de notificaciones
CREATE TABLE notificaciones (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NOT NULL,
  cita_id INT,
  tipo ENUM('recordatorio', 'alerta', 'seguimiento') NOT NULL,
  mensaje TEXT NOT NULL,
  fecha_envio TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  leido BOOLEAN DEFAULT FALSE,
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
  FOREIGN KEY (cita_id) REFERENCES citas(id)
);

-- Tabla de síntomas
CREATE TABLE sintomas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  cita_id INT NOT NULL,
  descripcion TEXT NOT NULL,
  validado BOOLEAN DEFAULT FALSE,
  fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (cita_id) REFERENCES citas(id)
);

-- Tabla de seguimientos
CREATE TABLE seguimientos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  cita_id INT NOT NULL,
  paciente_id INT NOT NULL,
  notas TEXT,
  fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (cita_id) REFERENCES citas(id),
  FOREIGN KEY (paciente_id) REFERENCES pacientes(id)
);